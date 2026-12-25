<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A card on the skills page. */
class SkillGroup extends Model
{
    protected $fillable = ['name', 'picture', 'contact', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function items(): HasMany
    {
        return $this->hasMany(SkillItem::class)->orderBy('sort_order')->orderBy('id');
    }

    /** The visible cards with their visible skills. */
    public static function shown(): Collection
    {
        return self::where('is_active', true)->with(['items' => fn ($items) => $items->where('is_active', true)])
            ->orderBy('sort_order')->orderBy('id')->get()->filter(fn ($group) => $group->items->isNotEmpty())->values();
    }

    public function getPictureUrlAttribute(): string
    {
        return asset('images/'.(config("skills.pictures.{$this->picture}.0") ?? 'about/code').'.webp');
    }

    /** The small icon in the admin area. */
    public function getSignAttribute(): string
    {
        return config("skills.pictures.{$this->picture}.2") ?? 'api';
    }

    /** The name on two lines, as on the card. */
    public function getLinesAttribute(): array
    {
        $words = explode(' ', $this->name);

        for ($i = 1; $i < count($words); $i++) {
            $rest = implode(' ', array_slice($words, $i));
            if (mb_strlen($rest) <= 12 || $i === count($words) - 1) {
                return [implode(' ', array_slice($words, 0, $i)), $rest];
            }
        }

        return [$this->name];
    }
}
