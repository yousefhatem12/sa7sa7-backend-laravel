<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeatureResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\Feature;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FeatureResource extends Resource
{
    protected static ?string $model = Feature::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'منظومة صحصح';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'ميزة';

    protected static ?string $pluralModelLabel = 'المميزات';

    protected static ?string $navigationLabel = 'المميزات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الميزة')
                    ->schema([
                        Forms\Components\Select::make('module_id')
                            ->label('الوحدة المرتبطة')
                            ->relationship('module', 'name')
                            ->searchable()
                            ->preload(),
                        ResourceSchema::titleField('title', 'عنوان الميزة'),
                        ResourceSchema::slugField(),
                        Forms\Components\TextInput::make('icon')
                            ->label('الأيقونة')
                            ->maxLength(100),
                        Forms\Components\Textarea::make('short_description')
                            ->label('الوصف المختصر')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('description')
                            ->label('الوصف التفصيلي')
                            ->columnSpanFull(),
                        ResourceSchema::imageUpload('image', 'صورة الميزة', 'features')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                ResourceSchema::publishingSection(withFeatured: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('الصورة')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('module.name')
                    ->label('الوحدة')
                    ->badge()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('الرابط')
                    ->toggleable(),
                ...ResourceSchema::publishingColumns(withFeatured: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('module_id')
                    ->label('الوحدة')
                    ->relationship('module', 'name'),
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
            'index' => Pages\ListFeatures::route('/'),
            'create' => Pages\CreateFeature::route('/create'),
            'edit' => Pages\EditFeature::route('/{record}/edit'),
        ];
    }
}
