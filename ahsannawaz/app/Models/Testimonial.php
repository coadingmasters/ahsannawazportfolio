<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'rating' => 'integer'];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    /** What the homepage shows. */
    public static function front(int $count = 12): Collection
    {
        return self::active()->ordered()->take($count)->get()->toBase();
    }

    /** Shown only to the owner while there is no review yet, never saved. */
    public static function sample(): self
    {
        return new self([
            'name' => 'Client Name', 'role' => 'Client Role or Company', 'quote' => 'Your client review goes here.',
            'rating' => 5, 'source' => 'facebook', 'project' => 'CRM and SaaS', 'link' => '#',
        ]);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/'.$this->avatar) : null;
    }

    /** First letters of the name, for when there is no photo. */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }

    /** "Owner, Acme Ltd" */
    public function getByAttribute(): string
    {
        return implode(', ', array_filter([$this->role, $this->company]));
    }

    /** @return array{0: string, 1: string, 2: string} name, icon and how it was shared */
    public function getFromAttribute(): array
    {
        return config('testimonials.sources')[Str::lower((string) $this->source)] ?? config('testimonials.sources.direct');
    }

    /** Longer words get smaller letters: 0 (short) to 4. */
    public function getSizeAttribute(): int
    {
        $length = mb_strlen($this->quote);

        return match (true) {
            $length <= 60 => 0, $length <= 130 => 1, $length <= 240 => 2, $length <= 420 => 3, default => 4,
        };
    }
}
