<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'إدارة المحتوى';
    protected static ?string $navigationLabel = 'آراء العملاء';
    protected static ?string $modelLabel = 'رأي عميل';
    protected static ?string $pluralModelLabel = 'آراء العملاء';
    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('client_name')
                ->label('اسم العميل')
                ->required()
                ->maxLength(120),
            Forms\Components\TextInput::make('city')
                ->label('المدينة')
                ->maxLength(80),
            Forms\Components\Select::make('rating')
                ->label('التقييم')
                ->options([5 => '5 نجوم', 4 => '4 نجوم', 3 => '3 نجوم', 2 => 'نجمتان', 1 => 'نجمة'])
                ->default(5)
                ->required(),
            Forms\Components\Textarea::make('content')
                ->label('نص التقييم')
                ->required()
                ->rows(3)
                ->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')
                ->label('مفعّل')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('client_name')
                    ->label('العميل')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('city')
                    ->label('المدينة'),
                Tables\Columns\TextColumn::make('rating')
                    ->label('التقييم')
                    ->formatStateUsing(fn ($state) => str_repeat('★', (int) $state)),
                Tables\Columns\TextColumn::make('content')
                    ->label('الرأي')
                    ->limit(50),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('مفعّل'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTestimonials::route('/'),
        ];
    }
}
