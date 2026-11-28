<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SolutionResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\Module;
use App\Models\Solution;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SolutionResource extends Resource
{
    protected static ?string $model = Solution::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';

    protected static ?string $navigationGroup = 'منظومة صحصح';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'حل';

    protected static ?string $pluralModelLabel = 'الحلول';

    protected static ?string $navigationLabel = 'الحلول';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الحل')
                    ->schema([
                        ResourceSchema::titleField('title', 'عنوان الحل'),
                        ResourceSchema::slugField(),
                        Forms\Components\TextInput::make('icon')
                            ->label('الأيقونة')
                            ->maxLength(100),
                        ResourceSchema::imageUpload('image', 'صورة الحل', 'solutions'),
                        Forms\Components\Textarea::make('summary')
                            ->label('الملخص')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('description')
                            ->label('الوصف التفصيلي')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('خطوات سير العمل')
                    ->schema([
                        Forms\Components\Repeater::make('workflow_steps')
                            ->label('خطوات العمل (Workflow Steps)')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('عنوان الخطوة')
                                    ->required(),
                                Forms\Components\Select::make('module')
                                    ->label('الوحدة المسؤولة')
                                    ->options(fn (): array => Module::query()
                                        ->orderBy('sort_order')
                                        ->pluck('name', 'code')
                                        ->all())
                                    ->searchable(),
                                Forms\Components\Textarea::make('description')
                                    ->label('وصف الخطوة')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->columnSpanFull(),
                    ]),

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
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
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
            'index' => Pages\ListSolutions::route('/'),
            'create' => Pages\CreateSolution::route('/create'),
            'edit' => Pages\EditSolution::route('/{record}/edit'),
        ];
    }
}
