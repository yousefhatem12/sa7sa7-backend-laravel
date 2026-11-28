<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageSectionResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\PageSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageSectionResource extends Resource
{
    protected static ?string $model = PageSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'إدارة المحتوى';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'قسم صفحة';

    protected static ?string $pluralModelLabel = 'أقسام الصفحات';

    protected static ?string $navigationLabel = 'أقسام الصفحات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات القسم')
                    ->schema([
                        Forms\Components\Select::make('page_id')
                            ->label('الصفحة')
                            ->relationship('page', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('section_key')
                            ->label('مفتاح القسم')
                            ->maxLength(100)
                            ->helperText('مثال: why_sa7sa7, security_tech, cta'),
                        Forms\Components\TextInput::make('title')
                            ->label('عنوان القسم')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('subtitle')
                            ->label('العنوان الفرعي')
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('content')
                            ->label('المحتوى')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('العناصر والصورة والإجراء')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->label('عناصر القسم')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('العنوان')
                                    ->required(),
                                Forms\Components\Textarea::make('description')
                                    ->label('الوصف')
                                    ->rows(2),
                                Forms\Components\TextInput::make('icon')
                                    ->label('الأيقونة')
                                    ->maxLength(100),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->columnSpanFull(),
                        ResourceSchema::imageUpload('image', 'صورة القسم', 'page-sections'),
                        Forms\Components\TextInput::make('cta_text')
                            ->label('نص زر الإجراء')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('cta_url')
                            ->label('رابط زر الإجراء')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                ResourceSchema::publishingSection(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page.title')
                    ->label('الصفحة')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('section_key')
                    ->label('المفتاح')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),
                ...ResourceSchema::publishingColumns(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('page_id')
                    ->label('الصفحة')
                    ->relationship('page', 'title'),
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
            'index' => Pages\ListPageSections::route('/'),
            'create' => Pages\CreatePageSection::route('/create'),
            'edit' => Pages\EditPageSection::route('/{record}/edit'),
        ];
    }
}
