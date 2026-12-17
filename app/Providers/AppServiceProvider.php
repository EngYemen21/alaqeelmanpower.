<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
        View::composer(['layouts.*', 'pages.*', 'partials.*'], function ($view) {
            $settings = [];
            if (Schema::hasTable('site_settings')) {
                $settings = SiteSetting::allMap();
            }

            $view->with('site', [
                'name' => $settings['site_name'] ?? 'مكتب حمد عبدالله العقيل للاستقدام',
                'short_name' => $settings['site_short_name'] ?? 'مكتب حمد العقيل للاستقدام',
                'logo_url' => Schema::hasTable('site_settings') ? SiteSetting::resolveLogoUrl() : asset('images/logo.png'),
                'topbar_badge' => $settings['topbar_badge'] ?? 'مكتب معتمد لدى منصة مساند',
                'footer_about' => $settings['footer_about'] ?? 'مكتب حمد عبدالله العقيل للاستقدام — حلول منظمة لاستقدام العمالة المنزلية بخطوات واضحة ومتابعة مستمرة، خدمتكم أولويتنا.',
                'hero_title_line1' => $settings['hero_title_line1'] ?? 'استقدام أسهل…',
                'hero_title_line2' => $settings['hero_title_line2'] ?? 'وراحة أكثر لبيتك',
                'hero_subtitle' => $settings['hero_subtitle'] ?? 'حلول منظمة لاستقدام العمالة المنزلية بخطوات واضحة، متابعة مستمرة، وتجربة أكثر راحة — من أول تواصل حتى وصول العاملة إلى منزلك.',
                'phone' => $settings['unified_phone'] ?? '920015350',
                'whatsapp' => preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '966920015350'),
                'email' => $settings['email'] ?? 'alaqeel.manpower@gmail.com',
                'address' => $settings['address'] ?? 'الرياض - الياسمين - طريق أنس بن مالك',
                'working_hours' => $settings['working_hours'] ?? 'السبت–الخميس 9ص – 9م',
                'social_x' => $settings['social_x'] ?? 'https://x.com',
                'social_instagram' => $settings['social_instagram'] ?? 'https://instagram.com',
                'social_snapchat' => $settings['social_snapchat'] ?? 'https://snapchat.com',
                'social_tiktok' => $settings['social_tiktok'] ?? 'https://tiktok.com',
                'show_offers' => ($settings['show_offers_section'] ?? '0') === '1',
            ]);
        });
    }
}
