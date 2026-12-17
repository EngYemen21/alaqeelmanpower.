<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSlideResource\Pages;
use App\Models\HeroSlide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSlideResource extends Resource
{
    protected static ?string $model = HeroSlide::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'إدارة المحتوى';
    protected static ?string $navigationLabel = 'سلايدر الهيرو';
    protected static ?string $modelLabel = 'شريحة';
    protected static ?string $pluralModelLabel = 'شرائح الهيرو';
    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('image_path')
                ->label('صورة الشريحة')
                ->image()
                ->directory('slides')
                ->disk('public')
                ->required()
                ->columnSpanFull(),
            Forms\Components\TextInput::make('alt_text')
                ->label('النص البديل / العنوان')
                ->maxLength(200),
            Forms\Components\TextInput::make('link_url')
                ->label('رابط عند النقر (اختياري)')
                ->url()
                ->maxLength(255),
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
                Tables\Columns\TextColumn::make('alt_text')
                    ->label('العنوان')
                    ->searchable()
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('image_path')
                    ->label('المسار')
                    ->limit(35),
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
            'index' => Pages\ManageHeroSlides::route('/'),
        ];
    }
}
