<?php

namespace App\Filament\Widgets;

use App\Models\RecruitmentOrder;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'أحدث طلبات الاستقدام';

    public function table(Table $table): Table
    {
        return $table
            ->query(RecruitmentOrder::query()->latest()->limit(5))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#'),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('العميل')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('الجوال')
                    ->extraAttributes(['dir' => 'ltr']),
                Tables\Columns\TextColumn::make('country_name')
                    ->label('الدولة')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('service_name')
                    ->label('الخدمة')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn ($state) => RecruitmentOrder::statusLabels()[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        RecruitmentOrder::STATUS_NEW => 'danger',
                        RecruitmentOrder::STATUS_CONTACTED => 'warning',
                        RecruitmentOrder::STATUS_IN_PROGRESS => 'info',
                        RecruitmentOrder::STATUS_COMPLETED => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('التاريخ')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('whatsapp')
                    ->label('واتساب')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (RecruitmentOrder $record) => $record->whatsapp_url)
                    ->openUrlInNewTab(),
            ]);
    }
}
