<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class WhyUsItem extends Model
{
    protected $fillable = [
        'title',
        'short_description',
        'full_description',
        'icon_class',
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
            'icon-diamond' => 'معيّن ذهبي',
            'icon-circle' => 'دائرة',
            'icon-square' => 'مربع',
            'icon-dots' => 'نقاط',
            'icon-diamond-r' => 'معيّن مفرّغ',
            'icon-diamond-o' => 'معيّن بإطار',
        ];
    }
}
