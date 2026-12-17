<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'النظام والإعدادات';
    protected static ?string $navigationLabel = 'إعدادات الموقع';
    protected static ?string $title = 'إعدادات الموقع العامة';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.site-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $map = SiteSetting::allMap();

        $this->form->fill([
            'site_name' => $map['site_name'] ?? 'مكتب حمد عبدالله العقيل للاستقدام',
            'site_short_name' => $map['site_short_name'] ?? 'مكتب حمد العقيل للاستقدام',
            'topbar_badge' => $map['topbar_badge'] ?? 'مكتب معتمد لدى منصة مساند',
            'footer_about' => $map['footer_about'] ?? '',
            'show_offers_section' => ($map['show_offers_section'] ?? '0') === '1',
            'unified_phone' => $map['unified_phone'] ?? '920015350',
            'whatsapp_number' => $map['whatsapp_number'] ?? '966920015350',
            'email' => $map['email'] ?? 'alaqeel.manpower@gmail.com',
            'address' => $map['address'] ?? '',
            'working_hours' => $map['working_hours'] ?? '',
            'social_x' => $map['social_x'] ?? '',
            'social_instagram' => $map['social_instagram'] ?? '',
            'social_snapchat' => $map['social_snapchat'] ?? '',
            'social_tiktok' => $map['social_tiktok'] ?? '',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('الهوية العامة')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->label('الاسم الكامل للمكتب')
                            ->required(),
                        Forms\Components\TextInput::make('site_short_name')
                            ->label('الاسم المختصر (لعناوين الصفحات)')
                            ->required(),
                        Forms\Components\TextInput::make('topbar_badge')
                            ->label('نص الشريط العلوي')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('footer_about')
                            ->label('نبذة الفوتر')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('show_offers_section')
                            ->label('إظهار قسم "عروض الصيف" في الصفحة الرئيسية')
                            ->helperText('فعّل هذا الخيار لإظهار باقات العروض الموسمية تلقائياً في الصفحة الرئيسية.'),
                    ]),

                Forms\Components\Section::make('بيانات التواصل')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('unified_phone')
                            ->label('الرقم الموحد للاتصال')
                            ->required(),
                        Forms\Components\TextInput::make('whatsapp_number')
                            ->label('رقم الواتساب (بصيغة دولية بدون + مثل 966920015350)')
                            ->required(),
                        Forms\Components\TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email(),
                        Forms\Components\TextInput::make('working_hours')
                            ->label('أوقات العمل'),
                        Forms\Components\TextInput::make('address')
                            ->label('العنوان')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('روابط وسائل التواصل الاجتماعي')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('social_x')
                            ->label('منصة إكس (X)')
                            ->url(),
                        Forms\Components\TextInput::make('social_instagram')
                            ->label('إنستغرام (Instagram)')
                            ->url(),
                        Forms\Components\TextInput::make('social_snapchat')
                            ->label('سناب شات (Snapchat)')
                            ->url(),
                        Forms\Components\TextInput::make('social_tiktok')
                            ->label('تيك توك (TikTok)')
                            ->url(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $groups = [
            'site_name' => 'general',
            'site_short_name' => 'general',
            'topbar_badge' => 'general',
            'footer_about' => 'general',
            'show_offers_section' => 'general',
            'unified_phone' => 'contact',
            'whatsapp_number' => 'contact',
            'email' => 'contact',
            'address' => 'contact',
            'working_hours' => 'contact',
            'social_x' => 'social',
            'social_instagram' => 'social',
            'social_snapchat' => 'social',
            'social_tiktok' => 'social',
        ];

        foreach ($groups as $key => $group) {
            SiteSetting::setValue($key, $state[$key] ?? '', $group);
        }

        Notification::make()
            ->title('تم حفظ إعدادات الموقع بنجاح')
            ->success()
            ->send();
    }
}
