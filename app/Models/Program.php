<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_UPCOMING = 'upcoming';
    public const STATUS_DRAFT = 'draft';

    protected $fillable = [
        'slug',
        'name',
        'short_name',
        'code',
        'status',
        'summary',
        'description',
        'objectives',
        'workshop_equipment',
        'admission_requirements',
        'career_prospects',
        'image_path',
        'seo_title',
        'seo_description',
        'sort_order',
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_UPCOMING])
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function isUpcoming(): bool
    {
        return $this->status === self::STATUS_UPCOMING;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
