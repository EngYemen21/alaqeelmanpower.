<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'name',
        'logo_path',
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

    public function getLogoUrlAttribute(): string
    {
        if (str_starts_with($this->logo_path, 'images/') || str_starts_with($this->logo_path, 'http')) {
            return str_starts_with($this->logo_path, 'http') ? $this->logo_path : asset($this->logo_path);
        }

        return asset('storage/' . ltrim($this->logo_path, '/'));
    }
}
