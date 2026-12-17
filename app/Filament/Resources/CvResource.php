<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CvResource\Pages;
use App\Models\Country;
use App\Models\Cv;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CvResource extends Resource
{
    protected static ?string $model = Cv::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'إدارة الاستقدام';
    protected static ?string $navigationLabel = 'السير الذاتية';
    protected static ?string $modelLabel = 'سيرة ذاتية';
    protected static ?string $pluralModelLabel = 'السير الذاتية';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('البيانات الأساسية')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('ref_code')
                            ->label('الرقم المرجعي')
                            ->placeholder('مثال: CV-110')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50),
                        Forms\Components\TextInput::make('name')
                            ->label('الاسم')
                            ->required()
                            ->maxLength(120),
                        Forms\Components\Select::make('country_id')
                            ->label('الجنسية / الدولة')
                            ->options(Country::ordered()->pluck('name', 'id'))
                            ->required()
                            ->searchable(),
                        Forms\Components\TextInput::make('role')
                            ->label('المهنة')
                            ->default('عاملة منزلية')
                            ->required()
                            ->maxLength(100),
                        Forms\Components\TextInput::make('age')
                            ->label('العمر')
                            ->numeric()
                            ->minValue(18)
                            ->maxValue(65),
                        Forms\Components\Select::make('religion')
                            ->label('الديانة')
                            ->options([
                                'مسلمة' => 'مسلمة',
                                'مسلم' => 'مسلم',
                                'مسيحية' => 'مسيحية',
                                'مسيحي' => 'مسيحي',
                                'أخرى' => 'أخرى',
                            ]),
                        Forms\Components\Select::make('marital_status')
                            ->label('الحالة الاجتماعية')
                            ->options([
                                'عزباء' => 'عزباء',
                                'أعزب' => 'أعزب',
                                'متزوجة' => 'متزوجة',
                                'متزوج' => 'متزوج',
                                'مطلقة' => 'مطلقة',
                                'أرملة' => 'أرملة',
                            ]),
                        Forms\Components\TextInput::make('experience')
                            ->label('الخبرة')
                            ->placeholder('مثال: 3 سنوات (السعودية)')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('languages')
                            ->label('اللغات')
                            ->placeholder('مثال: إنجليزية · عربية بسيطة')
                            ->maxLength(150)
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('skills')
                            ->label('المهارات')
                            ->placeholder('أضف مهارة واضغط Enter')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('المرفقات والحالة')
                    ->columns(2)
                    ->schema([
                        Forms\Components\FileUpload::make('photo_path')
                            ->label('صورة شخصية (اختياري)')
                            ->image()
                            ->directory('cvs/photos')
                            ->disk('public'),
                        Forms\Components\FileUpload::make('pdf_path')
                            ->label('ملف السيرة الذاتية PDF (اختياري)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('cvs/pdfs')
                            ->disk('public'),
                        Forms\Components\Select::make('status')
                            ->label('حالة السيرة')
                            ->options(Cv::statusLabels())
                            ->default(Cv::STATUS_AVAILABLE)
                            ->required(),
                        Forms\Components\Toggle::make('is_active')
                            ->label('معروضة في الموقع')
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
                Tables\Columns\TextColumn::make('ref_code')
                    ->label('المرجع')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('country.name')
                    ->label('الدولة')
                    ->sortable(),
                Tables\Columns\TextColumn::make('role')
                    ->label('المهنة')
                    ->searchable(),
                Tables\Columns\TextColumn::make('age')
                    ->label('العمر')
                    ->suffix(' سنة'),
                Tables\Columns\SelectColumn::make('status')
                    ->label('الحالة')
                    ->options(Cv::statusLabels()),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('مفعّلة'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country_id')
                    ->label('الدولة')
                    ->relationship('country', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options(Cv::statusLabels()),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCvs::route('/'),
            'create' => Pages\CreateCv::route('/create'),
            'edit' => Pages\EditCv::route('/{record}/edit'),
        ];
    }
}
