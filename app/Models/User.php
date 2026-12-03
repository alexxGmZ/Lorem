<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
     * The password is never logged.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user')
            ->logOnly(['name', 'email', 'role_id', 'blocked'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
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
