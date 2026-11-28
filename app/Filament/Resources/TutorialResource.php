<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TutorialResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\Tutorial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TutorialResource extends Resource
{
    protected static ?string $model = Tutorial::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'الأسعار والتدريب';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'شرح تعليمي';

    protected static ?string $pluralModelLabel = 'مركز الشروحات';

    protected static ?string $navigationLabel = 'مركز الشروحات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الشرح')
                    ->schema([
                        Forms\Components\Select::make('module_id')
                            ->label('الوحدة المرتبطة')
                            ->relationship('module', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('type')
                            ->label('نوع المحتوى')
                            ->options([
                                'video' => 'فيديو',
                                'article' => 'مقال',
                                'guide' => 'دليل إرشادي',
                            ])
                            ->default('article')
                            ->required(),
                        ResourceSchema::titleField('title', 'عنوان الشرح'),
                        ResourceSchema::slugField(),
                        Forms\Components\TextInput::make('duration')
                            ->label('المدة / وقت القراءة')
                            ->maxLength(100)
                            ->helperText('مثال: 5 دقائق'),
                        Forms\Components\TextInput::make('video_url')
                            ->label('رابط الفيديو')
                            ->url()
                            ->maxLength(500),
                        Forms\Components\Textarea::make('summary')
                            ->label('الملخص')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('content')
                            ->label('المحتوى')
                            ->columnSpanFull(),
                        ResourceSchema::imageUpload('thumbnail', 'الصورة المصغرة', 'tutorials')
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
                Tables\Columns\ImageColumn::make('thumbnail')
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
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'video' => 'فيديو',
                        'article' => 'مقال',
                        'guide' => 'دليل إرشادي',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'video' => 'danger',
                        'article' => 'info',
                        'guide' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('duration')
                    ->label('المدة'),
                ...ResourceSchema::publishingColumns(withFeatured: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('module_id')
                    ->label('الوحدة')
                    ->relationship('module', 'name'),
                Tables\Filters\SelectFilter::make('type')
                    ->label('النوع')
                    ->options([
                        'video' => 'فيديو',
                        'article' => 'مقال',
                        'guide' => 'دليل إرشادي',
                    ]),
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
            'index' => Pages\ListTutorials::route('/'),
            'create' => Pages\CreateTutorial::route('/create'),
            'edit' => Pages\EditTutorial::route('/{record}/edit'),
        ];
    }
}
