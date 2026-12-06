<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use App\Services\WhatsBotService;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'التواصل والإعدادات';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'إعداد';

    protected static ?string $pluralModelLabel = 'الإعدادات';

    protected static ?string $navigationLabel = 'الإعدادات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الإعداد')
                    ->schema([
                        Forms\Components\TextInput::make('key')
                            ->label('المفتاح (Key)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->disabled(fn (string $operation): bool => $operation === 'edit')
                            ->dehydrated(),
                        Forms\Components\Select::make('group')
                            ->label('المجموعة')
                            ->options([
                                'general' => 'عام',
                                'contact' => 'التواصل',
                                'social' => 'التواصل الاجتماعي',
                                'seo' => 'تحسين محركات البحث',
                                'branding' => 'الهوية البصرية',
                                'whatsbot' => 'واتساب بوت (WhatsBots)',
                            ])
                            ->default('general')
                            ->required(),
                        Forms\Components\TextInput::make('label')
                            ->label('التسمية')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('type')
                            ->label('نوع القيمة')
                            ->options([
                                'text' => 'نص قصير',
                                'textarea' => 'نص طويل',
                                'email' => 'بريد إلكتروني',
                                'url' => 'رابط',
                                'image' => 'صورة (مسار تخزين أو رابط)',
                                'boolean' => 'نعم / لا',
                                'json' => 'JSON',
                            ])
                            ->default('text')
                            ->required(),
                        Forms\Components\Textarea::make('value')
                            ->label('القيمة')
                            ->rows(4)
                            ->helperText(fn (?Setting $record): ?string => match ($record?->key) {
                                'whatsbot_api_token' => 'إذا تُرك فارغاً يتم الرجوع تلقائياً إلى WHATSBOT_API_TOKEN من ملف .env',
                                'whatsbot_post_url' => 'رابط POST API من لوحة WhatsBots (Needbots). يقع الرجوع إلى WHATSBOT_POST_URL إذا كان فارغاً.',
                                'whatsbot_enabled' => 'استخدم 1 للتفعيل أو 0 للتعطيل.',
                                'whatsbot_otp_template' => 'المتغيرات المتاحة: {otp} و {minutes} و {name}',
                                'whatsbot_welcome_template' => 'المتغيرات المتاحة: {name}',
                                default => null,
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('group')
                    ->label('المجموعة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'general' => 'عام',
                        'contact' => 'التواصل',
                        'social' => 'التواصل الاجتماعي',
                        'seo' => 'SEO',
                        'branding' => 'الهوية البصرية',
                        'whatsbot' => 'WhatsBots',
                        default => $state,
                    })
                    ->color(fn (string $state): string => $state === 'whatsbot' ? 'success' : 'primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->label('التسمية')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('key')
                    ->label('المفتاح')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('value')
                    ->label('القيمة')
                    ->formatStateUsing(function (?string $state, Setting $record): ?string {
                        if ($record->key === 'whatsbot_api_token' && filled($state)) {
                            return '••••••••' . substr($state, -8);
                        }

                        if ($record->key === 'whatsbot_enabled') {
                            return filter_var($state, FILTER_VALIDATE_BOOLEAN) ? 'مفعّل (1)' : 'معطّل (0)';
                        }

                        return $state;
                    })
                    ->limit(50)
                    ->searchable(),
            ])
            ->defaultSort('group')
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->label('المجموعة')
                    ->options([
                        'general' => 'عام',
                        'contact' => 'التواصل',
                        'social' => 'التواصل الاجتماعي',
                        'seo' => 'SEO',
                        'branding' => 'الهوية البصرية',
                        'whatsbot' => 'واتساب بوت (WhatsBots)',
                    ]),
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

    public static function makeConfigureWhatsBotAction(): Action
    {
        return Action::make('configureWhatsBot')
            ->label('إعدادات WhatsBots')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->color('primary')
            ->visible(fn (): bool => auth()->user()?->can('update_setting') ?? false)
            ->modalHeading('إعدادات ربط واتساب بوت (WhatsBots / Needbots)')
            ->modalDescription('أدخل رابط POST Endpoint وتوكن API من لوحة WhatsBots. عند ترك أي حقل فارغاً يتم الرجوع تلقائياً إلى قيم ملف .env.')
            ->modalSubmitActionLabel('حفظ إعدادات WhatsBots')
            ->fillForm(function (): array {
                Setting::ensureWhatsBotDefaults();
                $config = app(WhatsBotService::class)->resolveConfig();

                return [
                    'whatsbot_enabled' => $config['enabled'],
                    'whatsbot_post_url' => $config['post_url'],
                    'whatsbot_api_token' => $config['api_token'],
                    'whatsbot_sender_phone' => $config['sender_phone'],
                    'whatsbot_otp_template' => $config['otp_template'],
                    'whatsbot_welcome_template' => $config['welcome_template'],
                ];
            })
            ->form([
                Forms\Components\Toggle::make('whatsbot_enabled')
                    ->label('تفعيل إرسال رسائل واتساب (whatsbot_enabled)')
                    ->default(true),
                Forms\Components\TextInput::make('whatsbot_post_url')
                    ->label('رابط الإرسال POST URL (whatsbot_post_url)')
                    ->url()
                    ->maxLength(1000)
                    ->placeholder('https://api.needbots.com/api/v1/messages/send')
                    ->helperText('الصق رابط POST Endpoint من لوحة WhatsBots (Needbots).'),
                Forms\Components\TextInput::make('whatsbot_api_token')
                    ->label('توكن REST API / JWT (whatsbot_api_token)')
                    ->password()
                    ->revealable()
                    ->maxLength(2000)
                    ->helperText('مُعبّأ افتراضياً من WHATSBOT_API_TOKEN في ملف .env.'),
                Forms\Components\TextInput::make('whatsbot_sender_phone')
                    ->label('رقم المرسل (whatsbot_sender_phone)')
                    ->maxLength(50)
                    ->placeholder('2010xxxxxxxxx'),
                Forms\Components\Textarea::make('whatsbot_otp_template')
                    ->label('قالب رسالة رمز التحقق (whatsbot_otp_template)')
                    ->rows(3)
                    ->required()
                    ->helperText('المتغيرات المتاحة: {otp} و {minutes} و {name}'),
                Forms\Components\Textarea::make('whatsbot_welcome_template')
                    ->label('قالب رسالة الترحيب (whatsbot_welcome_template)')
                    ->rows(3)
                    ->required()
                    ->helperText('المتغيرات المتاحة: {name}'),
            ])
            ->action(function (array $data): void {
                $definitions = collect(Setting::whatsBotDefinitions())->keyBy('key');

                foreach ($definitions as $key => $definition) {
                    $rawValue = $data[$key] ?? null;

                    if ($key === 'whatsbot_enabled') {
                        $value = filter_var($rawValue, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
                    } else {
                        $trimmed = trim((string) ($rawValue ?? ''));
                        $value = $trimmed !== '' ? $trimmed : null;
                    }

                    Setting::updateOrCreate(
                        ['key' => $key],
                        [
                            'group' => $definition['group'],
                            'label' => $definition['label'],
                            'type' => $definition['type'],
                            'value' => $value,
                        ]
                    );
                }

                Notification::make()
                    ->title('تم حفظ إعدادات WhatsBots بنجاح')
                    ->success()
                    ->send();
            });
    }

    public static function makeTestWhatsBotConnectionAction(): Action
    {
        return Action::make('testWhatsBotConnection')
            ->label('Test WhatsBots Connection')
            ->icon('heroicon-o-paper-airplane')
            ->color('success')
            ->visible(fn (): bool => auth()->user()?->can('update_setting') ?? false)
            ->modalHeading('اختبار اتصال WhatsBots (Test WhatsBots Connection)')
            ->modalDescription('سيتم إرسال رسالة اختبار فورية عبر WhatsBotService باستخدام الإعدادات الحالية.')
            ->modalSubmitActionLabel('إرسال رسالة اختبار')
            ->fillForm(function (): array {
                $config = app(WhatsBotService::class)->resolveConfig();

                return [
                    'phone' => $config['sender_phone'] !== '' ? $config['sender_phone'] : '01012345678',
                    'message' => 'اختبار اتصال WhatsBots من لوحة تحكم صحصح ERP ✅',
                ];
            })
            ->form([
                Forms\Components\TextInput::make('phone')
                    ->label('رقم الواتساب المستلم')
                    ->required()
                    ->maxLength(50)
                    ->helperText('مثال: 01012345678 (يتم تحويله تلقائياً إلى 201012345678)'),
                Forms\Components\Textarea::make('message')
                    ->label('نص رسالة الاختبار')
                    ->required()
                    ->rows(3),
            ])
            ->action(function (array $data): void {
                $result = app(WhatsBotService::class)->sendMessage(
                    (string) $data['phone'],
                    (string) $data['message']
                );

                if (($result['ok'] ?? false) === true) {
                    Notification::make()
                        ->title('تم الاتصال بـ WhatsBots وإرسال الرسالة بنجاح')
                        ->body('HTTP ' . ($result['status'] ?? 200) . ' — الرقم: ' . ($result['phone'] ?? $data['phone']))
                        ->success()
                        ->send();

                    return;
                }

                $errorDetails = $result['message']
                    ?? $result['error']
                    ?? 'تعذر إرسال الرسالة، يرجى التحقق من رابط الإرسال والتوكن.';

                Notification::make()
                    ->title('فشل اختبار اتصال WhatsBots')
                    ->body((string) $errorDetails)
                    ->danger()
                    ->send();
            });
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
