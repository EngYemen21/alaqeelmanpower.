<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'flag_path',
        'badge_text',
        'price',
        'is_tax_inclusive',
        'short_note',
        'arrival_duration',
        'features',
        'is_summer_offer',
        'offer_price',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'offer_price' => 'integer',
            'is_tax_inclusive' => 'boolean',
            'is_summer_offer' => 'boolean',
            'is_active' => 'boolean',
            'features' => 'array',
        ];
    }

    public function cvs(): HasMany
    {
        return $this->hasMany(Cv::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(RecruitmentOrder::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getFlagUrlAttribute(): string
    {
        if (! $this->flag_path) {
            return asset('images/logo.png');
        }

        if (str_starts_with($this->flag_path, 'images/') || str_starts_with($this->flag_path, 'http')) {
            return str_starts_with($this->flag_path, 'http') ? $this->flag_path : asset($this->flag_path);
        }

        return asset('storage/' . ltrim($this->flag_path, '/'));
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price);
    }

    public function getFormattedOfferPriceAttribute(): string
    {
        return number_format($this->offer_price ?: $this->price);
    }
}
