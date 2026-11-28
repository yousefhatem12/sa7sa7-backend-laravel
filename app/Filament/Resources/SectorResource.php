<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SectorResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\Sector;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SectorResource extends Resource
{
    protected static ?string $model = Sector::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'منظومة صحصح';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'قطاع';

    protected static ?string $pluralModelLabel = 'القطاعات';

    protected static ?string $navigationLabel = 'القطاعات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات القطاع')
                    ->schema([
                        ResourceSchema::titleField('name', 'اسم القطاع'),
                        ResourceSchema::slugField(),
                        Forms\Components\TextInput::make('icon')
                            ->label('الأيقونة')
                            ->maxLength(100),
                        ResourceSchema::imageUpload('image', 'صورة القطاع', 'sectors'),
                        Forms\Components\Textarea::make('short_description')
                            ->label('الوصف المختصر')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('description')
                            ->label('الوصف التفصيلي')
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('highlights')
                            ->label('أبرز المميزات للقطاع')
                            ->placeholder('أضف ميزة واضغط Enter')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                ResourceSchema::publishingSection(),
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
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم القطاع')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('الرابط')
                    ->toggleable(),
                ...ResourceSchema::publishingColumns(),
            ])
            ->defaultSort('sort_order')
            ->filters([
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
            'index' => Pages\ListSectors::route('/'),
            'create' => Pages\CreateSector::route('/create'),
            'edit' => Pages\EditSector::route('/{record}/edit'),
        ];
    }
}
