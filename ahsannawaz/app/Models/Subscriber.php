<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Someone who asked for the emails of the blog. */
class Subscriber extends Model
{
    protected $fillable = ['email', 'name', 'source', 'left_at', 'seen_at'];

    protected $casts = ['left_at' => 'datetime', 'seen_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn (self $subscriber) => $subscriber->token = Str::random(48));
    }

    public function scopeActive($query)
    {
        return $query->whereNull('left_at');
    }

    /** "there" when nobody told us the name: "Hi there". */
    public function getFirstNameAttribute(): string
    {
        return Str::of((string) $this->name)->trim()->before(' ')->toString() ?: 'there';
    }
}
