<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/** One skill on a card, and maybe in the logo strip. */
class SkillItem extends Model
{
    protected $fillable = ['skill_group_id', 'name', 'icon', 'logo', 'level', 'years', 'description', 'is_featured', 'is_active', 'sort_order', 'strip_order'];

    protected $casts = ['years' => 'integer', 'is_featured' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer', 'strip_order' => 'integer'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(SkillGroup::class, 'skill_group_id');
    }

    /** The visible skills: they and their card are switched on. */
    public function scopeShown(Builder $query): void
    {
        $query->where('is_active', true)->whereHas('group', fn ($group) => $group->where('is_active', true));
    }

    /** The logo strip in rows, at most ten in one. */
    public static function strip(): Collection
    {
        $all = self::shown()->whereNotNull('strip_order')->orderBy('strip_order')->orderBy('id')->take(config('skills.strip_max'))->get();
        $count = $all->count();

        return $count <= 10 ? collect([$all])->filter->isNotEmpty() : $all->toBase()->chunk(max((int) ceil($count / 2), min(10, $count - 8)))->map->values()->values();
    }

    /** The main skills for the other pages: with a star first, then in the order of the strip. */
    public static function top(int $count = 8): Collection
    {
        return self::shown()->get()->sortBy(fn ($skill) => [$skill->is_featured ? 0 : 1, $skill->strip_order ?? 999, $skill->id])->unique('name')->take($count)->values()->toBase();
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }

    public function getColourAttribute(): ?string
    {
        return config("skills.icons.{$this->icon}.1");
    }

    /** The big picture for the strip: the uploaded logo or the 3D one. Null means: draw the icon. */
    public function getArtUrlAttribute(): ?string
    {
        $art = config("skills.icons.{$this->icon}.2");

        return $this->logo_url ?? ($art ? asset("images/{$art}.webp") : null);
    }

    /** "Advanced, 4 years", only what is filled in. */
    public function getFactsAttribute(): string
    {
        return implode(', ', array_filter([config("skills.levels.{$this->level}"), $this->years ? $this->years.' '.($this->years === 1 ? 'year' : 'years') : null]));
    }

    protected static function booted(): void
    {
        static::deleted(fn (SkillItem $skill) => $skill->logo && Storage::disk('public')->delete($skill->logo));
    }
}
