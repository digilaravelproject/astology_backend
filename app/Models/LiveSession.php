<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasLocalTimezoneSerialization;

class LiveSession extends Model
{
    use HasLocalTimezoneSerialization;

    protected $fillable = [
        'astrologer_id',
        'title',
        'description',
        'scheduled_at',
        'room_uuid',
        'session_type',
        'status',
        'is_broadcasting',
        'is_camera_on',
        'is_audio_on',
        'duration_minutes',
        'max_participants',
        'current_participants',
        'viewer_count',
        'is_scheduled_notified',
        'is_reminder_notified',
        'is_live_notified',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'max_participants' => 'integer',
        'current_participants' => 'integer',
        'viewer_count' => 'integer',
        'duration_minutes' => 'integer',
        'is_broadcasting' => 'boolean',
        'is_camera_on' => 'boolean',
        'is_audio_on' => 'boolean',
        'is_scheduled_notified' => 'boolean',
        'is_reminder_notified' => 'boolean',
        'is_live_notified' => 'boolean',
    ];

    /**
     * Always serialize timestamps in explicit UTC ISO-8601 format with 'Z' suffix
     * to prevent client-side IST/UTC offset negative timer bugs.
     */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return \Carbon\Carbon::instance($date)->utc()->toIso8601String();
    }

    public function participants(): HasMany
    {
        return $this->hasMany(LiveSessionParticipant::class);
    }

    public function astrologer(): BelongsTo
    {
        return $this->belongsTo(Astrologer::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(LiveComment::class);
    }

    public function superChats(): HasMany
    {
        return $this->hasMany(SuperChat::class);
    }

    /**
     * Scope: Get upcoming live sessions
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
                     ->where('scheduled_at', '>=', now())
                     ->orderBy('scheduled_at', 'asc');
    }

    /**
     * Scope: Get completed live sessions
     */
    public function scopeCompleted($query)
    {
        return $query->whereIn('status', ['completed', 'cancelled'])
                     ->orderBy('scheduled_at', 'desc');
    }

    /**
     * Scope: Get by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

}
