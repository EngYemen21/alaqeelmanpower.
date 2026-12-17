<?php

namespace App\Filament\Resources\WhyUsItemResource\Pages;

use App\Filament\Resources\WhyUsItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWhyUsItems extends ManageRecords
{
    protected static string $resource = WhyUsItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة ميزة'),
        ];
    }
}
