<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecruitmentOrderResource\Pages;
use App\Models\Country;
use App\Models\Cv;
use App\Models\RecruitmentOrder;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecruitmentOrderResource extends Resource
{
    protected static ?string $model = RecruitmentOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';
    protected static ?string $navigationGroup = 'إدارة الاستقدام';
    protected static ?string $navigationLabel = 'طلبات الاستقدام';
    protected static ?string $modelLabel = 'طلب استقدام';
    protected static ?string $pluralModelLabel = 'طلبات الاستقدام';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', RecruitmentOrder::STATUS_NEW)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات العميل والطلب')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->label('اسم العميل')
                            ->required()
                            ->maxLength(120),
                        Forms\Components\TextInput::make('phone')
                            ->label('رقم الجوال')
                            ->tel()
                            ->required()
                            ->maxLength(30),
                        Forms\Components\Select::make('service_id')
                            ->label('الخدمة')
                            ->options(Service::ordered()->pluck('title', 'id'))
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('service_name', Service::find($state)?->title)),
                        Forms\Components\TextInput::make('service_name')
                            ->label('اسم الخدمة (نص)')
                            ->maxLength(120),
                        Forms\Components\Select::make('country_id')
                            ->label('الدولة')
                            ->options(Country::ordered()->pluck('name', 'id'))
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('country_name', Country::find($state)?->name)),
                        Forms\Components\TextInput::make('country_name')
                            ->label('اسم الدولة (نص)')
                            ->maxLength(120),
                        Forms\Components\Select::make('cv_id')
                            ->label('السيرة الذاتية المرتبطة (اختياري)')
                            ->options(Cv::ordered()->pluck('ref_code', 'id'))
                            ->searchable(),
                        Forms\Components\Select::make('source')
                            ->label('مصدر الطلب')
                            ->options(RecruitmentOrder::sourceLabels())
                            ->default('home')
                            ->required(),
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات العميل')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('المتابعة الداخلية')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('حالة الطلب')
                            ->options(RecruitmentOrder::statusLabels())
                            ->default(RecruitmentOrder::STATUS_NEW)
                            ->required(),
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('ملاحظات الموظف الداخلية')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('العميل')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('الجوال')
                    ->searchable()
                    ->copyable()
                    ->extraAttributes(['dir' => 'ltr']),
                Tables\Columns\TextColumn::make('service_name')
                    ->label('الخدمة')
                    ->placeholder('—')
                    ->searchable(),
                Tables\Columns\TextColumn::make('country_name')
                    ->label('الدولة')
                    ->placeholder('—')
                    ->searchable(),
                Tables\Columns\SelectColumn::make('status')
                    ->label('الحالة')
                    ->options(RecruitmentOrder::statusLabels()),
                Tables\Columns\TextColumn::make('source')
                    ->label('المصدر')
                    ->formatStateUsing(fn ($state) => RecruitmentOrder::sourceLabels()[$state] ?? $state)
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الطلب')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options(RecruitmentOrder::statusLabels()),
                Tables\Filters\SelectFilter::make('country_id')
                    ->label('الدولة')
                    ->relationship('country', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('whatsapp')
                    ->label('واتساب')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (RecruitmentOrder $record) => $record->whatsapp_url)
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->visible(fn () => auth()->user()?->isAdmin()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->isAdmin()),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecruitmentOrders::route('/'),
            'create' => Pages\CreateRecruitmentOrder::route('/create'),
            'edit' => Pages\EditRecruitmentOrder::route('/{record}/edit'),
        ];
    }
}
