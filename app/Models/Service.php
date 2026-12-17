<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'title',
        'short_description',
        'full_description',
        'icon_key',
        'show_on_home',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
            'is_active' => 'boolean',
        ];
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

    public static function iconOptions(): array
    {
        return [
            'home' => 'عاملة منزلية (منزل)',
            'driver' => 'سائق خاص (مقود)',
            'cook' => 'طباخ / طباخة (قبعة طهي)',
            'elderly' => 'رعاية كبار السن (قلب)',
            'childcare' => 'رعاية أطفال (وجه مبتسم)',
            'support' => 'عمالة مساندة (مجموعة)',
        ];
    }
}
