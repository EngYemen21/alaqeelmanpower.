<?php

namespace App\Filament\Resources\RecruitmentOrderResource\Pages;

use App\Filament\Resources\RecruitmentOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecruitmentOrder extends EditRecord
{
    protected static string $resource = RecruitmentOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('حذف')
                ->visible(fn () => auth()->user()?->isAdmin()),
        ];
    }
}
