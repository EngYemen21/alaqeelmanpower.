<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'إدارة المحتوى';
    protected static ?string $navigationLabel = 'الخدمات';
    protected static ?string $modelLabel = 'خدمة';
    protected static ?string $pluralModelLabel = 'الخدمات';
    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('تفاصيل الخدمة')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('اسم الخدمة')
                            ->required()
                            ->maxLength(120),
                        Forms\Components\Select::make('icon_key')
                            ->label('الأيقونة')
                            ->options(Service::iconOptions())
                            ->default('home')
                            ->required(),
                        Forms\Components\Textarea::make('short_description')
                            ->label('وصف مختصر (للصفحة الرئيسية)')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('full_description')
                            ->label('وصف تفصيلي (لصفحة خدماتنا)')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('show_on_home')
                            ->label('عرض في الصفحة الرئيسية')
                            ->default(true),
                        Forms\Components\Toggle::make('is_active')
                            ->label('مفعّلة')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('الخدمة')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('short_description')
                    ->label('الوصف المختصر')
                    ->limit(50),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
