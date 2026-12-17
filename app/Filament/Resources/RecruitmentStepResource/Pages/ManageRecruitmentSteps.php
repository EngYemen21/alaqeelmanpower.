<?php

namespace App\Filament\Resources\RecruitmentStepResource\Pages;

use App\Filament\Resources\RecruitmentStepResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageRecruitmentSteps extends ManageRecords
{
    protected static string $resource = RecruitmentStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة خطوة'),
        ];
    }
}
