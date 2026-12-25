<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Someone who asked for the emails of the blog. */
class Subscriber extends Model
{
    protected $fillable = ['email', 'left_at'];

    protected $casts = ['left_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn (self $subscriber) => $subscriber->token = Str::random(48));
    }
}
