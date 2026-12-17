<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecruitmentStepResource\Pages;
use App\Models\RecruitmentStep;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecruitmentStepResource extends Resource
{
    protected static ?string $model = RecruitmentStep::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';
    protected static ?string $navigationGroup = 'إدارة المحتوى';
    protected static ?string $navigationLabel = 'خطوات الاستقدام';
    protected static ?string $modelLabel = 'خطوة';
    protected static ?string $pluralModelLabel = 'خطوات الاستقدام';
    protected static ?int $navigationSort = 6;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('عنوان الخطوة')
                ->required()
                ->maxLength(150),
            Forms\Components\TextInput::make('duration_badge')
                ->label('شارة المدة (تظهر في صفحة الخطوات)')
                ->placeholder('مثال: المدة: 1–3 أيام')
                ->maxLength(100),
            Forms\Components\Textarea::make('description')
                ->label('شرح الخطوة')
                ->required()
                ->rows(3)
                ->columnSpanFull(),
            Forms\Components\Toggle::make('show_on_home')
                ->label('عرض في الصفحة الرئيسية')
                ->default(true),
            Forms\Components\Toggle::make('is_active')
                ->label('مفعّلة')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('الخطوة')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('duration_badge')
                    ->label('المدة')
                    ->badge()
                    ->placeholder('—'),
                Tables\Columns\ToggleColumn::make('show_on_home')
                    ->label('في الرئيسية'),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('مفعّلة'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageRecruitmentSteps::route('/'),
        ];
    }
}
