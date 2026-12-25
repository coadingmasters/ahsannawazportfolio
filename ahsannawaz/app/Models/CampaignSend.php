<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** One email to one reader. */
class CampaignSend extends Model
{
    protected $guarded = [];

    protected $casts = ['sent_at' => 'datetime', 'opened_at' => 'datetime', 'clicked_at' => 'datetime', 'failed' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(fn (self $send) => $send->token ??= Str::random(40));
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }
}
