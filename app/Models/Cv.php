<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cv extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_RESERVED = 'reserved';
    public const STATUS_HIRED = 'hired';

    protected $fillable = [
        'ref_code',
        'name',
        'country_id',
        'role',
        'age',
        'religion',
        'marital_status',
        'experience',
        'languages',
        'skills',
        'photo_path',
        'pdf_path',
        'status',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'skills' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(RecruitmentOrder::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getInitialAttribute(): string
    {
        return mb_substr(trim($this->name), 0, 1);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return str_starts_with($this->photo_path, 'images/')
            ? asset($this->photo_path)
            : asset('storage/' . ltrim($this->photo_path, '/'));
    }

    public function getPdfUrlAttribute(): ?string
    {
        if (! $this->pdf_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->pdf_path, '/'));
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_AVAILABLE => 'متاحة',
            self::STATUS_RESERVED => 'محجوزة',
            self::STATUS_HIRED => 'تم الاستقدام',
        ];
    }
}
