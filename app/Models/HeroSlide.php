<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'image_path',
        'alt_text',
        'link_url',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'images/') || str_starts_with($this->image_path, 'http')) {
            return str_starts_with($this->image_path, 'http') ? $this->image_path : asset($this->image_path);
        }

        return asset('storage/' . ltrim($this->image_path, '/'));
    }
}
