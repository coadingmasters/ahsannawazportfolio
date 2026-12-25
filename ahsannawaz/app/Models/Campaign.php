<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One email to the list, or the text of an automatic one. */
class Campaign extends Model
{
    protected $guarded = [];

    protected $casts = ['send_at' => 'datetime', 'sent_at' => 'datetime'];

    public function sends()
    {
        return $this->hasMany(CampaignSend::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /** Only these can still be changed. */
    public function getOpenAttribute(): bool
    {
        return in_array($this->status, ['draft', 'scheduled', 'auto'], true);
    }

    /** With the numbers: sent_count, open_count, click_count, wait_count, fail_count. */
    public function scopeWithNumbers($query)
    {
        return $query->withCount([
            'sends as sent_count' => fn ($q) => $q->whereNotNull('sent_at'),
            'sends as open_count' => fn ($q) => $q->whereNotNull('opened_at'),
            'sends as click_count' => fn ($q) => $q->whereNotNull('clicked_at'),
            'sends as wait_count' => fn ($q) => $q->whereNull('sent_at')->where('failed', false),
            'sends as fail_count' => fn ($q) => $q->where('failed', true),
        ]);
    }

    public function share(string $what): ?float
    {
        return $this->sent_count ? round($this->{$what.'_count'} / $this->sent_count * 100, 1) : null;
    }
}
