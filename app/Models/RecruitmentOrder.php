<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecruitmentOrder extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'customer_name',
        'phone',
        'service_id',
        'service_name',
        'country_id',
        'country_name',
        'cv_id',
        'notes',
        'source',
        'status',
        'admin_notes',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Cv::class);
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_NEW => 'طلب جديد',
            self::STATUS_CONTACTED => 'تم التواصل',
            self::STATUS_IN_PROGRESS => 'قيد الإجراء',
            self::STATUS_COMPLETED => 'مكتمل',
            self::STATUS_CANCELLED => 'ملغي',
        ];
    }

    public static function sourceLabels(): array
    {
        return [
            'home' => 'الصفحة الرئيسية',
            'contact' => 'صفحة تواصل معنا',
            'cv' => 'طلب سيرة ذاتية',
            'offer' => 'عرض موسمي',
        ];
    }

    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->phone);
        if (str_starts_with($digits, '05')) {
            $digits = '966' . substr($digits, 1);
        }

        $msg = "السلام عليكم أستاذ {$this->customer_name}، نتواصل معك من مكتب حمد العقيل للاستقدام بخصوص طلبك";
        if ($this->country_name) {
            $msg .= " ({$this->country_name})";
        }
        $msg .= '.';

        return 'https://api.whatsapp.com/send?phone=' . $digits . '&text=' . rawurlencode($msg);
    }
}
