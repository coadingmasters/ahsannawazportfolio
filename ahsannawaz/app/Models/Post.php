<?php

namespace App\Models;

use App\Support\PostHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'tags' => 'array',
        ];
    }

    /** The slug is the public URL, so it is derived rather than typed. */
    public function setTitleAttribute($value): void
    {
        $this->attributes['title'] = $value;

        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    /**
     * Links to pages of this site always lead straight there. Articles written before the move name the
     * old address, and some name a project with the number it was saved with. The saved text stays as it is.
     */
    public function getBodyAttribute(?string $body): ?string
    {
        if (! $body || ! str_contains($body, 'ahsannawaz.purrquery.com') && ! str_contains($body, '/projects/')) {
            return $body;
        }
        $body = preg_replace('~https?://ahsannawaz\.purrquery\.com(?=[/"\'<\s?#]|$)~i', rtrim(url('/'), '/'), $body);

        foreach (Project::showcase() as $project) {
            if (($old = $project->getOriginal('slug')) && $old !== $project->slug) {
                $body = preg_replace('~/projects/'.preg_quote($old, '~').'(?=[/"\'<\s?#]|$)~', "/projects/{$project->slug}", $body);
            }
        }

        return $body;
    }

    /**
     * Articles may name each other before all of them are published. Until then the words stand there without
     * a link, so nobody lands on a missing page. On the day the other article goes live, the link appears.
     */
    public static function withoutDrafts(string $html): string
    {
        $link = '~<a\b[^>]*\shref="(?:'.preg_quote(rtrim(url('/'), '/'), '~').')?/blog/([a-z0-9-]+)/?(?:[?#][^"]*)?"[^>]*>(.*?)</a>~is';
        if (! preg_match_all($link, $html, $found)) {
            return $html;
        }
        $live = self::published()->whereIn('slug', array_unique($found[1]))->pluck('slug')->all();

        return preg_replace_callback($link, fn ($m) => in_array($m[1], $live, true) ? $m[0] : $m[2], $html);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /** published, scheduled or draft. */
    public function getStateAttribute(): string
    {
        return ! $this->is_published ? 'draft' : ($this->published_at?->isFuture() ? 'scheduled' : 'published');
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderByRaw('COALESCE(published_at, created_at) DESC');
    }

    public function getImageUrlAttribute(): ?string
    {
        // A cover that is gone must not leave an empty card: then the page draws the topic.
        return $this->image && Storage::disk('public')->exists($this->image) ? asset('storage/'.$this->image) : null;
    }

    /** The cover and the pictures in the text, as full addresses of this site, for the sitemap. */
    public function getPicturesAttribute(): array
    {
        preg_match_all('~<img\b[^>]*\bsrc="([^"]+)"~i', (string) $this->body, $found);

        return collect([$this->image_url])->filter()
            ->concat(array_map(fn ($src) => str_starts_with($src, '/') ? url(html_entity_decode($src)) : html_entity_decode($src), $found[1]))
            ->filter(fn ($src) => str_starts_with($src, url('/').'/'))->unique()->values()->all();
    }

    /**
     * The topics this article belongs to, the main one first. A clear choice in
     * the admin area wins; "Laravel" and "PHP" are wide, so there the title may
     * say it better ("REST API in Laravel" is about APIs).
     */
    public function getTopicsAttribute(): array
    {
        $title = Str::lower($this->title);
        $found = collect(config('blog.topics'))
            ->filter(fn ($topic) => collect($topic['words'])->contains(fn ($word) => preg_match('/(^|[^a-z])'.preg_quote($word, '/').'/', $title)))
            ->keys();
        $wide = in_array($this->category, ['laravel', 'php'], true);
        $main = $wide ? ($found->diff(['laravel', 'php'])->first() ?? $this->category) : $this->category;

        return collect([$main, $this->category])->concat($found)->unique()
            ->filter(fn ($key) => config("blog.topics.{$key}"))->values()->all() ?: ['laravel'];
    }

    public function getTopicAttribute(): array
    {
        return config('blog.topics.'.$this->topics[0]);
    }

    /** The cover, or the 3D picture of the topic. */
    public function getPictureAttribute(): string
    {
        return $this->image_url ?? asset("images/{$this->topic['art'][0]}.webp");
    }

    public function getSummaryAttribute(): string
    {
        return $this->excerpt ?: PostHtml::toText($this->body, 180);
    }

    /** The title in three parts; the middle one is written by hand on the page. */
    public function getTitlePartsAttribute(): array
    {
        $plain = ['building', 'fixing', 'making', 'using', 'without', 'actually', 'production', 'disabled', 'practical', 'complete', 'explained'];
        preg_match_all('/(?<![\w\-+(])[A-Za-z]{5,}(?![\w\-+(:])/', $this->title, $found, PREG_OFFSET_CAPTURE);
        $word = collect($found[0])->reject(fn ($w) => in_array(strtolower($w[0]), $plain, true))
            ->sortByDesc(fn ($w) => strlen($w[0]))->first();

        if (! $word) {
            return [$this->title, '', ''];
        }
        // A question mark or comma stays with its word, or it would begin the next line.
        preg_match('/^[A-Za-z]+(?:[?!,.;](?=\s|$))?/', $rest = substr($this->title, $word[1]), $whole);

        return [substr($this->title, 0, $word[1]), $whole[0], substr($rest, strlen($whole[0]))];
    }

    public function getDateLabelAttribute(): string
    {
        return ($this->published_at ?? $this->created_at)->format('M j, Y');
    }

    /** The summary for search results: at most 155 characters, ending with a whole sentence or thought. */
    public function getSearchTextAttribute(): string
    {
        $text = Str::squish($this->summary);

        if (mb_strlen($text) <= 155) {
            return $text;
        }

        $cut = Str::limit($text, 155, '', true);

        if (preg_match('/^.{70,}[.!?](?=\s)/u', $cut, $whole)) {
            return $whole[0];
        }

        return rtrim(preg_replace('/(\s+(a|an|the|and|or|of|to|for|with|in|on|at|by|that|how|here|contact))+$/iu', '', rtrim($cut, ' ,;:—–-')), ' ,;:—–-').'.';
    }
}
