<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ModuleResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\Module;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ModuleResource extends Resource
{
    protected static ?string $model = Module::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'منظومة صحصح';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'وحدة نظام';

    protected static ?string $pluralModelLabel = 'وحدات النظام';

    protected static ?string $navigationLabel = 'وحدات النظام';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الوحدة')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('كود الوحدة')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->helperText('مثال: ACC, INV, POS'),
                        ResourceSchema::titleField('name', 'اسم الوحدة'),
                        ResourceSchema::slugField(),
                        Forms\Components\TextInput::make('icon')
                            ->label('الأيقونة')
                            ->maxLength(100)
                            ->helperText('اسم أيقونة Heroicon أو رمز تعبيري'),
                        Forms\Components\Textarea::make('short_description')
                            ->label('الوصف المختصر')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('description')
                            ->label('الوصف التفصيلي')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('التكامل والوسائط')
                    ->schema([
                        Forms\Components\Select::make('connected_modules')
                            ->label('الوحدات المترابطة')
                            ->multiple()
                            ->options(fn (?Module $record): array => Module::query()
                                ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                                ->orderBy('sort_order')
                                ->pluck('name', 'code')
                                ->all())
                            ->searchable()
                            ->preload(),
                        ResourceSchema::imageUpload('image', 'صورة الوحدة', 'modules'),
                    ])
                    ->columns(2),

                ResourceSchema::publishingSection(withFeatured: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('الكود')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label('الصورة')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الوحدة')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('الرابط')
                    ->searchable()
                    ->toggleable(),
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
            'index' => Pages\ListModules::route('/'),
            'create' => Pages\CreateModule::route('/create'),
            'edit' => Pages\EditModule::route('/{record}/edit'),
        ];
    }
}
