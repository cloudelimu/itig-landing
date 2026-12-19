<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HeroSlide extends Model
{
    public const MAX_ACTIVE_SLIDES = 5;

    public const CACHE_KEY = 'itig_hero_slides_active_v1';

    protected $fillable = [
        'position',
        'is_active',
        'kicker',
        'title',
        'description',
        'image_desktop',
        'image_mobile',
        'image_desktop_variants',
        'image_mobile_variants',
        'image_alt',
        'dominant_color',
        'focal_x',
        'focal_y',
        'overlay_opacity',
        'cta1_label',
        'cta1_url',
        'cta2_label',
        'cta2_url',
        'forge_title',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_active' => 'boolean',
            'image_desktop_variants' => 'array',
            'image_mobile_variants' => 'array',
            'focal_x' => 'integer',
            'focal_y' => 'integer',
            'overlay_opacity' => 'integer',
            'forge_title' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::clearHeroCache());
        static::deleted(fn () => static::clearHeroCache());
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id')
            ->limit(self::MAX_ACTIVE_SLIDES);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    /**
     * @return Collection<int, self>
     */
    public static function getCachedActive(): Collection
    {
        $rows = Cache::rememberForever(self::CACHE_KEY, function (): array {
            return static::query()
                ->active()
                ->get()
                ->map(fn (self $slide): array => $slide->getAttributes())
                ->all();
        });

        if (! is_array($rows)) {
            Cache::forget(self::CACHE_KEY);

            return static::query()->active()->get();
        }

        return static::hydrate($rows);
    }

    public static function clearHeroCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Escape all HTML first, then convert {{word}} markers into <em>word</em>.
     */
    public function formattedTitleHtml(): string
    {
        $escaped = e((string) $this->title);

        return (string) preg_replace('/\{\{(.+?)\}\}/u', '<em class="hero-em">$1</em>', $escaped);
    }

    public function plainTitle(): string
    {
        return (string) preg_replace('/\{\{(.+?)\}\}/u', '$1', (string) $this->title);
    }

    /**
     * Build a srcset string for a given format ('webp' or 'avif') and device ('desktop' or 'mobile').
     */
    public function srcsetFor(string $device = 'desktop', string $format = 'webp'): string
    {
        $variants = $device === 'mobile'
            ? ($this->image_mobile_variants ?? [])
            : ($this->image_desktop_variants ?? []);

        if (! is_array($variants) || $variants === []) {
            return '';
        }

        $entries = [];
        ksort($variants, SORT_NUMERIC);

        foreach ($variants as $width => $formats) {
            if (! empty($formats[$format])) {
                $entries[] = asset('storage/'.ltrim((string) $formats[$format], '/')).' '.(int) $width.'w';
            }
        }

        return implode(', ', $entries);
    }
}
