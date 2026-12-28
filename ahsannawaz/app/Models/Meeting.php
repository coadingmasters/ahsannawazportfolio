<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** A booked call. The visitor reaches it with the secret token in the address. */
class Meeting extends Model
{
    protected $fillable = ['topic', 'name', 'email', 'note', 'starts_at', 'minutes', 'zone', 'cancelled_by', 'moves', 'admin_note', 'is_seen', 'reminded_at'];

    protected $casts = ['starts_at' => 'datetime', 'reminded_at' => 'datetime', 'is_seen' => 'boolean', 'minutes' => 'integer', 'moves' => 'integer'];

    protected static function booted(): void
    {
        static::creating(fn (Meeting $m) => $m->token ??= Str::random(40));
        static::saving(fn (Meeting $m) => $m->slot = $m->cancelled_by ? null : $m->starts_at->format('Y-m-d H:i'));
    }

    public function scopeBooked(Builder $query): void
    {
        $query->whereNull('cancelled_by');
    }

    /** Not finished yet. */
    public function scopeComing(Builder $query): void
    {
        $query->whereNull('cancelled_by')->where('starts_at', '>', now()->subHour());
    }

    public function getEndsAtAttribute(): CarbonInterface
    {
        return $this->starts_at->copy()->addMinutes($this->minutes);
    }

    public function getTopicNameAttribute(): string
    {
        return config("booking.topics.{$this->topic}.0", 'A Call');
    }

    public function getFirstNameAttribute(): string
    {
        return Str::before(trim($this->name), ' ');
    }

    /** The visitor can still move or cancel it. */
    public function getIsOpenAttribute(): bool
    {
        return ! $this->cancelled_by && $this->starts_at->isFuture();
    }

    /** The start in the time zone of the visitor or of the owner. */
    public function at(?string $zone = null): CarbonInterface
    {
        return $this->starts_at->copy()->setTimezone($zone ?? $this->zone);
    }

    /** "New York time" from America/New_York. */
    public static function place(string $zone): string
    {
        return str_replace('_', ' ', Str::afterLast($zone, '/')).' time';
    }
}
