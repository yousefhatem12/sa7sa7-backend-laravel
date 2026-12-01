<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers\SectionsRelationManager;
use App\Filament\Support\ResourceSchema;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'إدارة المحتوى';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'صفحة';

    protected static ?string $pluralModelLabel = 'الصفحات';

    protected static ?string $navigationLabel = 'الصفحات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('البيانات الأساسية')
                    ->schema([
                        ResourceSchema::titleField('title', 'عنوان الصفحة'),
                        ResourceSchema::slugField(),
                        Forms\Components\TextInput::make('subtitle')
                            ->label('العنوان الفرعي')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('قسم البداية (Hero)')
                    ->schema([
                        Forms\Components\TextInput::make('hero_title')
                            ->label('عنوان البداية')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('cta_text')
                            ->label('نص زر الإجراء (CTA)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('hero_subtitle')
                            ->label('وصف البداية')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('cta_url')
                            ->label('رابط زر الإجراء')
                            ->maxLength(255),
                        ResourceSchema::imageUpload('hero_image', 'صورة البداية', 'pages'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('تحسين محركات البحث (SEO)')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->label('عنوان الميتا')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('meta_description')
                            ->label('وصف الميتا')
                            ->rows(3),
                    ])
                    ->collapsed(),

                ResourceSchema::publishingSection(
                    sortOrderDefault: fn (): int => (int) Page::max('sort_order') + 1,
                    sortOrderHelperText: 'القيمة الأقل تظهر أولاً. يمكنك أيضاً ترتيب الصفحات بالسحب من الجدول.',
                ),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('hero_image')
                    ->label('الصورة')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('الرابط')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('sections_count')
                    ->label('الأقسام')
                    ->counts('sections')
                    ->sortable(),
                ...ResourceSchema::publishingColumns(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->authorizeReorder(fn (): bool => auth()->user()?->can('reorder_page') ?? true)
            ->reorderRecordsTriggerAction(fn (Tables\Actions\Action $action, bool $isReordering) => $action
                ->label($isReordering ? 'إنهاء الترتيب' : 'ترتيب بالسحب')
                ->color($isReordering ? 'success' : 'warning'))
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
        return [
            SectionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
