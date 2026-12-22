<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\GeneratesSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use GeneratesSlug;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'year',
        'accent',
        'summary',
        'description',
        'challenge',
        'solution',
        'tags',
        'cover_image',
        'gallery',
        'client_name',
        'project_url',
        'is_featured',
        'is_example',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'gallery' => 'array',
            'year' => 'integer',
            'is_featured' => 'boolean',
            'is_example' => 'boolean',
            'status' => PublishStatus::class,
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PublishStatus::Published);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }
}
