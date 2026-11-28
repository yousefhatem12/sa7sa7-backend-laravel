<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PricingPlanResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\PricingPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PricingPlanResource extends Resource
{
    protected static ?string $model = PricingPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationGroup = 'الأسعار والتدريب';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'باقة سعر';

    protected static ?string $pluralModelLabel = 'باقات الأسعار';

    protected static ?string $navigationLabel = 'باقات الأسعار';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الباقة')
                    ->schema([
                        ResourceSchema::titleField('name', 'اسم الباقة'),
                        ResourceSchema::slugField(),
                        Forms\Components\TextInput::make('badge')
                            ->label('الشارة (Badge)')
                            ->maxLength(100)
                            ->helperText('مثال: الأكثر طلباً'),
                        Forms\Components\TextInput::make('currency')
                            ->label('العملة')
                            ->default('EGP')
                            ->maxLength(10)
                            ->required(),
                        Forms\Components\TextInput::make('monthly_price')
                            ->label('السعر الشهري')
                            ->numeric()
                            ->minValue(0)
                            ->step('0.01'),
                        Forms\Components\TextInput::make('yearly_price')
                            ->label('السعر السنوي')
                            ->numeric()
                            ->minValue(0)
                            ->step('0.01'),
                        Forms\Components\Textarea::make('description')
                            ->label('الوصف')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('المزايا وزر الاشتراك')
                    ->schema([
                        Forms\Components\TagsInput::make('features_list')
                            ->label('قائمة المميزات')
                            ->placeholder('أضف ميزة واضغط Enter')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('cta_text')
                            ->label('نص زر الاشتراك')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('cta_url')
                            ->label('رابط زر الاشتراك')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                ResourceSchema::publishingSection(withFeatured: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('الباقة')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('badge')
                    ->label('الشارة')
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('monthly_price')
                    ->label('السعر الشهري')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('yearly_price')
                    ->label('السعر السنوي')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency')
                    ->label('العملة'),
                ...ResourceSchema::publishingColumns(withFeatured: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('مميز'),
                ResourceSchema::activeFilter(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPricingPlans::route('/'),
            'create' => Pages\CreatePricingPlan::route('/create'),
            'edit' => Pages\EditPricingPlan::route('/{record}/edit'),
        ];
    }
}
