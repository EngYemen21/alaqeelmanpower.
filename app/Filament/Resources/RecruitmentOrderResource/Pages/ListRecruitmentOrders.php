<?php

namespace App\Filament\Resources\RecruitmentOrderResource\Pages;

use App\Filament\Resources\RecruitmentOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecruitmentOrders extends ListRecords
{
    protected static string $resource = RecruitmentOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة طلب جديد'),
        ];
    }
}
