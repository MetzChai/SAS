<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    public const CATEGORIES = ['Events', 'News', 'Reminders'];

    protected $fillable = [
        'title',
        'content',
        'category',
        'image',
        'publish_date',
    ];

    protected function casts(): array
    {
        return [
            'publish_date' => 'date',
        ];
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term || trim($term) === '') {
            return $query;
        }

        $term = '%'.trim($term).'%';

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', $term)
                ->orWhere('content', 'like', $term);
        });
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (! $category || ! in_array($category, self::CATEGORIES, true)) {
            return $query;
        }

        return $query->where('category', $category);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('publish_date')->orderByDesc('created_at');
    }
}
