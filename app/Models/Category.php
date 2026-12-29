<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (empty($category->slug)) {
                $baseSlug = Str::slug($category->name);
                $slug = $baseSlug;
                $suffix = 2;

                while (static::query()
                    ->where('slug', $slug)
                    ->when($category->exists, fn ($query) => $query->whereKeyNot($category->getKey()))
                    ->exists()) {
                    $slug = $baseSlug.'-'.$suffix++;
                }

                $category->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeCatRelated(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(name) LIKE ?', ['%kucing%']);
    }

    public function isCatRelated(): bool
    {
        return str_contains(mb_strtolower($this->name), 'kucing');
    }
}
