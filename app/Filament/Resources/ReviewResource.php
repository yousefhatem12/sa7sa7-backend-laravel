<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Comments & Reviews';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'تقييم';

    protected static ?string $pluralModelLabel = 'التقييمات';

    protected static ?string $navigationLabel = 'Reviews (التقييمات)';

    /**
     * @return array<int, string>
     */
    public static function ratingOptions(): array
    {
        return [
            5 => '5 نجوم - ممتاز',
            4 => '4 نجوم - جيد جداً',
            3 => '3 نجوم - جيد',
            2 => 'نجمتان - مقبول',
            1 => 'نجمة واحدة - ضعيف',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات التقييم')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('المستخدم (اختياري)')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\TextInput::make('author_name')
                            ->label('اسم المقيّم')
                            ->maxLength(255),
                        Forms\Components\Select::make('rating')
                            ->label('عدد النجوم')
                            ->options(static::ratingOptions())
                            ->required(),
                        Forms\Components\Toggle::make('is_approved')
                            ->label('معتمد للعرض')
                            ->default(true)
                            ->helperText('التقييمات غير المعتمدة لا تظهر في واجهة API العامة.'),
                        Forms\Components\Textarea::make('comment')
                            ->label('تعليق اختياري')
                            ->maxLength(1500)
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('author_name')
                    ->label('المقيّم')
                    ->getStateUsing(fn (Review $record): string => $record->author_name ?: ($record->user?->name ?? 'زائر'))
                    ->searchable()
                    ->sortable(query: fn ($query, string $direction) => $query->orderBy('author_name', $direction)),
                Tables\Columns\TextColumn::make('rating')
                    ->label('التقييم')
                    ->formatStateUsing(fn (string $state): string => str_repeat('★', (int) $state).' ('.$state.')')
                    ->badge()
                    ->color('warning')
                    ->sortable(),
                Tables\Columns\TextColumn::make('comment')
                    ->label('التعليق')
                    ->limit(60)
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_approved')
                    ->label('معتمد')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التقييم')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('rating')
                    ->label('عدد النجوم')
                    ->options(static::ratingOptions()),
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('معتمد للعرض'),
            ])
            ->actions([
                Tables\Actions\Action::make('toggle_approval')
                    ->label(fn (Review $record): string => $record->is_approved ? 'إلغاء الاعتماد' : 'اعتماد')
                    ->icon(fn (Review $record): string => $record->is_approved ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn (Review $record): string => $record->is_approved ? 'danger' : 'success')
                    ->action(function (Review $record): void {
                        $record->update(['is_approved' => ! $record->is_approved]);
                    }),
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
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
