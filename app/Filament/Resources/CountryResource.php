<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CountryResource\Pages;
use App\Models\Country;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $navigationGroup = 'إدارة المحتوى';
    protected static ?string $navigationLabel = 'الدول والأسعار';
    protected static ?string $modelLabel = 'دولة';
    protected static ?string $pluralModelLabel = 'الدول والأسعار';
    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الدولة والسعر')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم الدولة')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set, $context) => $context === 'create' ? $set('slug', Str::slug($state)) : null),
                        Forms\Components\TextInput::make('slug')
                            ->label('المعرّف (Slug)')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('price')
                            ->label('سعر الاستقدام (ريال)')
                            ->numeric()
                            ->required()
                            ->suffix('ريال'),
                        Forms\Components\Toggle::make('is_tax_inclusive')
                            ->label('شامل الضريبة')
                            ->default(true),
                        Forms\Components\TextInput::make('badge_text')
                            ->label('الشارة (مثال: متاح الآن / الأكثر طلباً)')
                            ->default('متاح الآن'),
                        Forms\Components\TextInput::make('arrival_duration')
                            ->label('مدة الوصول التقريبية')
                            ->placeholder('مثال: 30–50 يوماً'),
                        Forms\Components\TextInput::make('short_note')
                            ->label('وصف مختصر')
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('features')
                            ->label('المميزات المعروضة في صفحة الدول')
                            ->placeholder('أضف ميزة واضغط Enter')
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('flag_path')
                            ->label('صورة العلم')
                            ->image()
                            ->directory('flags')
                            ->disk('public'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('مفعّلة في الموقع')
                            ->default(true),
                    ]),

                Forms\Components\Section::make('العرض الموسمي (عرض الصيف)')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Toggle::make('is_summer_offer')
                            ->label('تضمين في عروض الصيف')
                            ->default(false),
                        Forms\Components\TextInput::make('offer_price')
                            ->label('سعر العرض (ريال)')
                            ->numeric()
                            ->suffix('ريال'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('الدولة')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('price')
                    ->label('السعر')
                    ->formatStateUsing(fn ($state) => number_format((int) $state) . ' ريال')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_tax_inclusive')
                    ->label('شامل الضريبة')
                    ->boolean(),
                Tables\Columns\TextColumn::make('badge_text')
                    ->label('الشارة')
                    ->badge(),
                Tables\Columns\ToggleColumn::make('is_summer_offer')
                    ->label('عرض صيف'),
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
            'index' => Pages\ListCountries::route('/'),
            'create' => Pages\CreateCountry::route('/create'),
            'edit' => Pages\EditCountry::route('/{record}/edit'),
        ];
    }
}
