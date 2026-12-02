<?php

namespace App\Filament\Resources\PageResource\RelationManagers;

use App\Filament\Support\ResourceSchema;
use App\Models\PageSection;
use App\Support\CmsCache;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $title = 'أقسام الصفحة وترتيبها';

    protected static ?string $modelLabel = 'قسم';

    protected static ?string $pluralModelLabel = 'الأقسام';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('section_key')
                    ->label('مفتاح القسم')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('title')
                    ->label('عنوان القسم')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('subtitle')
                    ->label('العنوان الفرعي')
                    ->maxLength(255),
                ResourceSchema::imageUpload('image', 'صورة القسم', 'page-sections'),
                ResourceSchema::publishingSection(
                    sortOrderDefault: fn (): int => (int) PageSection::max('sort_order') + 1,
                    sortOrderHelperText: 'القيمة الأقل تظهر أولاً داخل هذه الصفحة. يمكنك أيضاً السحب في الجدول.',
                ),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('section_key')
                    ->label('المفتاح')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label('الصورة')
                    ->disk('public')
                    ->square()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->authorizeReorder(fn (): bool => auth()->user()?->can('reorder_page::section') ?? true)
            ->reorderRecordsTriggerAction(fn (Tables\Actions\Action $action, bool $isReordering) => $action
                ->label($isReordering ? 'إنهاء الترتيب' : 'ترتيب بالسحب')
                ->color($isReordering ? 'success' : 'warning'))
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

    /**
     * Filament reorders with a query-builder update, which skips model events.
     * Invalidate the public API cache explicitly so the new order is visible.
     *
     * @param  array<int | string>  $order
     */
    public function reorderTable(array $order): void
    {
        parent::reorderTable($order);

        CmsCache::invalidate();
    }
}
