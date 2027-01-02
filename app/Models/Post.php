<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mews\Purifier\Facades\Purifier;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'poster_id',
        'image',
        'caption',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'poster_id' => 'integer',
        ];
    }

    /**
     * Configure the activity log entries recorded for post changes.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('post')
            ->logOnly(['poster_id', 'image', 'caption'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Sanitize captions when reading so legacy plain text and older HTML stay safe.
     */
    protected function caption(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => Purifier::clean($value ?? '', 'posts'),
        );
    }

    /**
     * Return the visible text of the caption without HTML markup.
     */
    protected function captionText(): Attribute
    {
        return Attribute::make(
            get: function () {
                $text = html_entity_decode(strip_tags($this->caption), ENT_QUOTES | ENT_HTML5, 'UTF-8');

                return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
            },
        );
    }

    /**
     * Get the user who created the post.
     */
    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'poster_id');
    }

    /**
     * Get the votes cast on the post.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(PostVote::class);
    }
}
