<?php

namespace App\Filament\Widgets;

use App\Models\Country;
use App\Models\Cv;
use App\Models\RecruitmentOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $newOrders = RecruitmentOrder::where('status', RecruitmentOrder::STATUS_NEW)->count();
        $totalOrders = RecruitmentOrder::count();
        $availableCvs = Cv::active()->available()->count();
        $activeCountries = Country::active()->count();

        return [
            Stat::make('الطلبات الجديدة', $newOrders)
                ->description('بانتظار التواصل')
                ->descriptionIcon('heroicon-m-bell-alert')
                ->color($newOrders > 0 ? 'danger' : 'success'),

            Stat::make('إجمالي الطلبات', $totalOrders)
                ->description('جميع طلبات الاستقدام المسجلة')
                ->descriptionIcon('heroicon-m-inbox-stack')
                ->color('primary'),

            Stat::make('السير الذاتية المتاحة', $availableCvs)
                ->description('جاهزة للعرض على العملاء')
                ->descriptionIcon('heroicon-m-identification')
                ->color('success'),

            Stat::make('الدول المفعّلة', $activeCountries)
                ->description('الدول المعروضة في الموقع')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('info'),
        ];
    }
}
