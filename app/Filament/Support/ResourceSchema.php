<?php

namespace App\Filament\Support;

use Closure;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables;
use Illuminate\Support\Str;

/**
 * Shared Filament form and table building blocks for sa7sa7 CMS resources.
 */
final class ResourceSchema
{
    public static function titleField(string $name, string $label, bool $autoSlug = true): Forms\Components\TextInput
    {
        $field = Forms\Components\TextInput::make($name)
            ->label($label)
            ->required()
            ->maxLength(255);

        if ($autoSlug) {
            $field
                ->live(onBlur: true)
                ->afterStateUpdated(function (Set $set, Get $get, ?string $state, string $operation): void {
                    if ($operation === 'create' && blank($get('slug')) && filled($state)) {
                        $set('slug', Str::slug($state, '-', 'ar'));
                    }
                });
        }

        return $field;
    }

    public static function slugField(): Forms\Components\TextInput
    {
        return Forms\Components\TextInput::make('slug')
            ->label('الرابط (Slug)')
            ->required()
            ->maxLength(255)
            ->unique(ignoreRecord: true)
            ->helperText('يُنشأ تلقائياً عند الإضافة ويمكن تعديله يدوياً (يفضل حروف إنجليزية وشرطات).');
    }

    public static function imageUpload(string $name, string $label, string $directory): Forms\Components\FileUpload
    {
        return Forms\Components\FileUpload::make($name)
            ->label($label)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(5120)
            ->imageEditor()
            ->deletable()
            ->fetchFileInformation()
            ->nullable()
            ->helperText('ارفع صورة حقيقية بصيغة JPG أو PNG أو WEBP (حتى 5MB). الصورة تُحفظ في مجلد الوسائط العام وتظهر في الـ API مباشرة.');
    }

    public static function publishingSection(
        bool $withFeatured = false,
        ?Closure $sortOrderDefault = null,
        ?string $sortOrderHelperText = null,
    ): Forms\Components\Section {
        $schema = [];

        if ($withFeatured) {
            $schema[] = Forms\Components\Toggle::make('is_featured')
                ->label('مميز')
                ->default(false);
        }

        $schema[] = Forms\Components\Toggle::make('is_active')
            ->label('نشط')
            ->default(true);

        $sortOrder = Forms\Components\TextInput::make('sort_order')
            ->label('الترتيب')
            ->numeric()
            ->required();

        if ($sortOrderDefault !== null) {
            $sortOrder->default($sortOrderDefault);
        } else {
            $sortOrder->default(0);
        }

        if ($sortOrderHelperText !== null) {
            $sortOrder->helperText($sortOrderHelperText);
        }

        $schema[] = $sortOrder;

        return Forms\Components\Section::make('النشر والترتيب')
            ->schema($schema)
            ->columns($withFeatured ? 3 : 2);
    }

    /**
     * @return array<int, Tables\Columns\Column>
     */
    public static function publishingColumns(bool $withFeatured = false): array
    {
        $columns = [];

        if ($withFeatured) {
            $columns[] = Tables\Columns\IconColumn::make('is_featured')
                ->label('مميز')
                ->boolean()
                ->sortable();
        }

        $columns[] = Tables\Columns\IconColumn::make('is_active')
            ->label('نشط')
            ->boolean()
            ->sortable();

        $columns[] = Tables\Columns\TextColumn::make('sort_order')
            ->label('الترتيب')
            ->numeric()
            ->sortable();

        $columns[] = Tables\Columns\TextColumn::make('created_at')
            ->label('تاريخ الإنشاء')
            ->dateTime('Y-m-d H:i')
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);

        $columns[] = Tables\Columns\TextColumn::make('updated_at')
            ->label('آخر تحديث')
            ->dateTime('Y-m-d H:i')
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);

        return $columns;
    }

    public static function activeFilter(): Tables\Filters\TernaryFilter
    {
        return Tables\Filters\TernaryFilter::make('is_active')
            ->label('الحالة (نشط)');
    }
}
