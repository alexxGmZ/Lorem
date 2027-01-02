<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, LogsActivity, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'blocked',
        'profile_pic',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role_id' => 'integer',
            'blocked' => 'boolean',
        ];
    }

    /**
     * Configure the activity log entries recorded for user account changes.
     *
     * Password changes are recorded, but the hash itself is stripped from the
     * properties in redactPasswordFromActivity().
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user')
            ->logOnly(['name', 'email', 'role_id', 'blocked', 'profile_pic', 'password'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Package hook invoked before an activity is saved.
     *
     * The method name is fixed by spatie/laravel-activitylog; the actual
     * redaction lives in redactPasswordFromActivity().
     */
    public function tapActivity(Activity $activity, string $eventName): void
    {
        $this->redactPasswordFromActivity($activity);
    }

    /**
     * Remove password hashes from the activity properties before saving.
     *
     * The password stays in the logged changes so a password-only update still
     * produces an entry, then its values are dropped so no hash is persisted.
     */
    protected function redactPasswordFromActivity(Activity $activity): void
    {
        $properties = $activity->properties->toArray();

        if (! array_key_exists('password', $properties['attributes'] ?? [])) {
            return;
        }

        unset($properties['attributes']['password']);

        if (isset($properties['old'])) {
            unset($properties['old']['password']);
        }

        $activity->properties = collect($properties);
    }

    /**
     * Get the role belonging to the user.
     *
     * Access via `$user->role_id` for the ID and `$user->userRole->role` for the name.
     */
    public function userRole(): BelongsTo
    {
        return $this->belongsTo(UserRole::class, 'role_id');
    }

    /**
     * Get the posts created by the user.
     *
     * Archived (soft-deleted) posts are excluded by default.
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'poster_id');
    }

    /**
     * Get the post votes cast by the user.
     */
    public function postVotes(): HasMany
    {
        return $this->hasMany(PostVote::class);
    }

    /**
     * Get the most recent successful login recorded for the user.
     *
     * `latestOfMany()` cannot be combined with these constraints: its aggregate
     * subquery ignores the relation's where clauses and would pick the user's
     * latest activity of any type instead of the latest login.
     */
    public function latestLogin(): HasOne
    {
        return $this->hasOne(Activity::class, 'causer_id')
            ->where('activity_log.causer_type', $this->getMorphClass())
            ->where('activity_log.log_name', 'auth')
            ->where('activity_log.event', 'login')
            ->where('activity_log.id', function (Builder $query): void {
                $query->selectRaw('max(latest_activity.id)')
                    ->from('activity_log as latest_activity')
                    ->whereColumn('latest_activity.causer_id', 'activity_log.causer_id')
                    ->whereColumn('latest_activity.causer_type', 'activity_log.causer_type')
                    ->where('latest_activity.log_name', 'auth')
                    ->where('latest_activity.event', 'login');
            });
    }
}
