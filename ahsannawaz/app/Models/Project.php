<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'tech_stack',
        'live_url', 'github_url', 'category',
        'is_featured', 'sort_order', 'is_active',
        'slug', 'tagline', 'role', 'platform', 'focus',
        'logo', 'features', 'story', 'gallery',
    ];

    /** The parts of a case study: plain texts, and lists of ['title', 'text']. */
    public const STORY_TEXTS = ['headline', 'intro', 'also_url', 'also_name', 'client', 'overview', 'problem_title', 'problem_text', 'solution_title', 'solution_text', 'parts_title', 'parts_text', 'gallery_text', 'for', 'seo_title', 'seo_text'];

    public const STORY_LISTS = ['chips', 'points', 'problems', 'steps', 'parts'];

    protected $casts = [
        'tech_stack'  => 'array',
        'features'    => 'array',
        'story'       => 'array',
        'gallery'     => 'array',
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
        'sort_order'  => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            $project->slug = $project->slug ?: self::freeSlug($project->title, $project->id);
        });
    }

    private static function slugOf(string $title): string
    {
        return Str::slug(str_replace('.', ' ', $title)) ?: 'project';
    }

    /** The part of the address after /projects/, never used twice. */
    public static function freeSlug(string $title, ?int $except = null): string
    {
        $base = self::slugOf($title);
        $slug = $base;

        for ($n = 2; self::where('slug', $slug)->when($except, fn ($q) => $q->where('id', '!=', $except))->exists(); $n++) {
            $slug = "{$base}-{$n}";
        }

        return $slug;
    }

    /** The projects of config/projects.php, not saved. */
    public static function starters(): Collection
    {
        return collect(config('projects.starters'))->values()->map(fn (array $data, int $i) => new self($data + [
            'slug' => self::slugOf($data['title']),
            'is_active' => true,
            'sort_order' => $i + 1,
        ]));
    }

    /** Puts the starters into the database so they can be edited in the admin area. */
    public static function saveStarters(): int
    {
        if (self::query()->exists()) {
            return 0;
        }

        return DB::transaction(fn () => self::starters()->each->save()->count());
    }

    /** What visitors see: the active projects, or the starters while there are none at all. */
    public static function showcase(): Collection
    {
        $projects = self::active()->orderBy('sort_order')->latest()->latest('id')->get();

        return $projects->isEmpty() && ! self::query()->exists() ? self::starters() : self::cleanSlugs($projects->toBase());
    }

    /**
     * "harboify-2" is shown as "harboify" while no other visible project has that address.
     * Only for this request, nothing is saved: getOriginal('slug') is still the saved one.
     */
    private static function cleanSlugs(Collection $projects): Collection
    {
        $taken = $projects->pluck('slug', 'slug');

        return $projects->each(function (self $project) use ($taken) {
            $base = self::slugOf($project->title);
            if (! $taken->has($base) && preg_match('/^'.preg_quote($base, '/').'-\d+$/', $project->slug)) {
                $taken[$base] = $project->slug = $base;
            }
        });
    }

    /** The ones for the other pages: with the star first, then in the order of the admin area. */
    public static function front(int $count = 4): Collection
    {
        return self::showcase()->sortBy(fn ($project) => $project->is_featured ? 0 : 1)->take($count)->values();
    }

    public function getUrlAttribute(): string
    {
        return route('project', $this->slug);
    }

    /** "harboify" for "Harboify": known products have pictures of their own on some pages. */
    public function getKeyNameAttribute(): string
    {
        return Str::before(Str::lower($this->title), '.');
    }

    /** The line under the name. */
    public function getLineAttribute(): string
    {
        return $this->tagline ?: $this->type['name'];
    }

    /** What the main picture shows, for people who cannot see it and for the picture search. */
    public function getPictureTextAttribute(): string
    {
        return "{$this->title}: ".rtrim($this->line, '. ').', built by Ahsan Nawaz';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('is_featured');
    }

    /** The uploaded cover, or null: the pages then draw an example screen. */
    public function getImageUrlAttribute(): ?string
    {
        // asset() resolves against the current host, so images load on any port.
        return $this->has_real_image ? asset('storage/' . $this->image) : null;
    }

    public function getHasRealImageAttribute(): bool
    {
        return (bool) ($this->image && Storage::disk('public')->exists($this->image));
    }

    /** @return array{name: string, icon: string, screen: string} */
    public function getTypeAttribute(): array
    {
        return config("projects.types.{$this->category}") ?? config('projects.types.web');
    }

    /** The uploaded logo, else the known one of this product, else null (the page draws a letter). */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return asset('storage/' . $this->logo);
        }

        $known = config('projects.logos')[$this->key_name] ?? null;

        return $known ? asset($known) : null;
    }

    /** One part of the case study; empty when it was not filled in. */
    public function tell(string $key, mixed $default = null): mixed
    {
        return ($this->story[$key] ?? null) ?: $default;
    }

    /** Uploaded screenshots that still exist, as [address, title]. Without any, the real screens of config/screens.php that belong to this project. */
    public function getShotsAttribute(): Collection
    {
        $own = collect($this->gallery ?? [])
            ->filter(fn ($shot) => Storage::disk('public')->exists($shot['image'] ?? ''))
            ->map(fn ($shot) => [asset('storage/' . $shot['image']), $shot['title'] ?: 'Screenshot'])
            ->values();

        return $own->isNotEmpty() ? $own : collect(config('screens'))
            ->filter(fn ($screen) => $screen[2] === $this->key_name)
            ->map(fn ($screen, $key) => [asset("images/screens/{$key}-1200.webp"), $screen[1]])
            ->values();
    }

    /** Every file this project keeps on the disk. */
    public function files(): array
    {
        return array_values(array_filter([$this->image, $this->logo, ...array_column($this->gallery ?? [], 'image')]));
    }
}
