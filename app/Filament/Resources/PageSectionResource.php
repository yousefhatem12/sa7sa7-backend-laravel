<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageSectionResource\Pages;
use App\Filament\Support\ResourceSchema;
use App\Models\PageSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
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
                            ->live(onBlur: true)
                            ->helperText('مثال: hero, inquiry_form, our_story, our_vision, our_mission, values, modules_hub, modules_showcase, workflow_sync, sectors_showcase, why_sa7sa7, tech_security, units_explorer, units_linkage, general_features, by_activity, cta, served_sectors, sector_details, plans, plans_comparison, faq, topics'),
                        Forms\Components\TextInput::make('title')
                            ->label('عنوان القسم')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('subtitle')
                            ->label(fn (Get $get, ?PageSection $record): string => ($get('section_key') ?? $record?->section_key) === 'inquiry_form' ? 'الشارة (Badge)' : 'العنوان الفرعي')
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('content')
                            ->label(fn (Get $get, ?PageSection $record): string => match ($get('section_key') ?? $record?->section_key) {
                                'plans' => 'تنبيه إخلاء المسؤولية (Disclaimer)',
                                'inquiry_form' => 'الوصف',
                                default => 'المحتوى',
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('العناصر والصورة والإجراء')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->label('عناصر القسم')
                            ->visible(fn (Get $get, ?PageSection $record): bool => ! in_array($get('section_key') ?? $record?->section_key, ['plans_comparison', 'inquiry_form'], true))
                            ->dehydrated(fn (Get $get, ?PageSection $record): bool => ! in_array($get('section_key') ?? $record?->section_key, ['plans_comparison', 'inquiry_form'], true))
                            ->schema([
                                Forms\Components\TextInput::make('key')
                                    ->label('مفتاح العنصر')
                                    ->maxLength(100)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['hero', 'our_story', 'our_vision', 'our_mission', 'values', 'modules_hub', 'modules_showcase', 'workflow_sync', 'sectors_showcase', 'units_explorer', 'by_activity', 'cta', 'served_sectors', 'sector_details', 'plans', 'faq', 'topics'], true))
                                    ->helperText('مثال: highlighted_text, secondary_cta, highlights, preview, paragraph_1, paragraph_2, pillars, visual, simplification, integration, clarity, compass, footer_text, simplicity, sales, inventory, reports, pos, badge, center_label, ai_callout, starter, plan-differences, start'),
                                Forms\Components\Select::make('group_key')
                                    ->label('مجموعة الدليل')
                                    ->options([
                                        'start-here' => 'ابدأ هنا',
                                        'operations-management' => 'إدارة العمليات',
                                        'tracking-administration' => 'المتابعة والإدارة',
                                    ])
                                    ->default('operations-management')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics'),
                                Forms\Components\TextInput::make('sidebar_label')
                                    ->label('اسم الموضوع في القائمة الجانبية')
                                    ->maxLength(150)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics'),
                                Forms\Components\Select::make('category_key')
                                    ->label('التصنيف')
                                    ->options([
                                        'sales-customers' => 'المبيعات والعملاء',
                                        'inventory-purchasing' => 'المخزون والمشتريات',
                                        'finance-reports' => 'المالية والتقارير',
                                        'admin-control' => 'الإدارة والتحكم',
                                    ])
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'units_explorer'),
                                Forms\Components\TextInput::make('index')
                                    ->label('الترقيم')
                                    ->maxLength(20)
                                    ->placeholder('01/12')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'units_explorer'),
                                Forms\Components\TextInput::make('slug')
                                    ->label('الرابط (Slug)')
                                    ->maxLength(100)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['sectors_showcase', 'by_activity', 'served_sectors', 'sector_details'], true)),
                                Forms\Components\TextInput::make('name')
                                    ->label('اسم القطاع')
                                    ->maxLength(150)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'sectors_showcase'),
                                Forms\Components\TextInput::make('preview_title')
                                    ->label('عنوان المعاينة')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'sectors_showcase'),
                                Forms\Components\TextInput::make('tab_label')
                                    ->label('عنوان التبويب')
                                    ->maxLength(100)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['modules_showcase', 'workflow_sync'], true)),
                                Forms\Components\Toggle::make('is_default')
                                    ->label('الافتراضي')
                                    ->default(false)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['workflow_sync', 'units_linkage', 'faq', 'topics', 'cta'], true)),
                                Forms\Components\TextInput::make('step_number')
                                    ->label('رقم الخطوة')
                                    ->maxLength(10)
                                    ->placeholder('01')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['units_linkage', 'our_mission', 'values'], true)),
                                Forms\Components\TextInput::make('badge')
                                    ->label('الشارة (Badge)')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['modules_hub', 'modules_showcase', 'values'], true)),
                                Forms\Components\TextInput::make('number')
                                    ->label('الرقم')
                                    ->maxLength(10)
                                    ->placeholder('01')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'why_sa7sa7'),
                                Forms\Components\TextInput::make('title')
                                    ->label(fn (Get $get, ?PageSection $record): string => ($get('../../section_key') ?? $record?->section_key) === 'faq' ? 'السؤال' : 'العنوان')
                                    ->required(),
                                Forms\Components\TextInput::make('subtitle')
                                    ->label('العنوان الفرعي')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['tech_security', 'hero', 'our_story'], true)),
                                Forms\Components\Textarea::make('description')
                                    ->label(fn (Get $get, ?PageSection $record): string => ($get('../../section_key') ?? $record?->section_key) === 'faq' ? 'الإجابة' : 'الوصف')
                                    ->rows(2),
                                Forms\Components\TextInput::make('icon')
                                    ->label('الأيقونة')
                                    ->maxLength(100)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ! in_array($get('../../section_key') ?? $record?->section_key, ['our_story', 'our_vision', 'our_mission', 'values', 'modules_showcase', 'units_explorer', 'units_linkage', 'general_features', 'by_activity', 'served_sectors', 'sector_details', 'plans', 'faq', 'topics'], true)),
                                Forms\Components\Select::make('list_type')
                                    ->label('نوع عرض الخطوات')
                                    ->options([
                                        'none' => 'بطاقات خطوات / بدون قائمة',
                                        'ordered' => 'قائمة مرقمة (1, 2, 3)',
                                        'bullet' => 'قائمة نقطية',
                                    ])
                                    ->default('bullet')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics'),
                                Forms\Components\Repeater::make('cards')
                                    ->label('بطاقات الخطوات التوضيحية')
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label('عنوان البطاقة')
                                            ->required(),
                                        Forms\Components\Textarea::make('description')
                                            ->label('وصف البطاقة')
                                            ->rows(2),
                                    ])
                                    ->columns(2)
                                    ->collapsible()
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics')
                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('steps_list')
                                    ->label('خطوات / نقاط الموضوع')
                                    ->placeholder('أضف خطوة واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics')
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('callout')
                                    ->label('ملاحظة / تنبيه أسفل الموضوع')
                                    ->rows(2)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('callout_link_label')
                                    ->label('نص رابط التنبيه')
                                    ->maxLength(100)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics'),
                                Forms\Components\TextInput::make('callout_link_url')
                                    ->label('رابط التنبيه')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'topics'),
                                Forms\Components\TextInput::make('price_label')
                                    ->label('نص السعر')
                                    ->maxLength(100)
                                    ->placeholder('السعر عند الطلب')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'plans'),
                                Forms\Components\TextInput::make('price_number')
                                    ->label('السعر الرقمي')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step('0.01')
                                    ->nullable()
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'plans'),
                                Forms\Components\TextInput::make('price_subtitle')
                                    ->label('توضيح السعر')
                                    ->maxLength(255)
                                    ->placeholder('تفاصيل الاشتراك في العرض التوضيحي')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'plans'),
                                Forms\Components\TextInput::make('currency')
                                    ->label('العملة')
                                    ->maxLength(10)
                                    ->default('EGP')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'plans'),
                                Forms\Components\TextInput::make('billing_cycle')
                                    ->label('دورة الفوترة')
                                    ->maxLength(50)
                                    ->placeholder('custom / monthly / yearly')
                                    ->default('custom')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'plans'),
                                Forms\Components\TagsInput::make('beneficiaries')
                                    ->label('لمن يناسب (الفئات المستفيدة)')
                                    ->placeholder('أضف فئة واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'sector_details')
                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('common_challenges')
                                    ->label('التحديات الشائعة')
                                    ->placeholder('أضف تحدياً واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'sector_details')
                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('challenges')
                                    ->label('التحديات الشائعة')
                                    ->placeholder('أضف تحدياً واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'by_activity')
                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('how_sa7sa7_helps')
                                    ->label('كيف يساعدك صحصح')
                                    ->placeholder('أضف نقطة واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'by_activity')
                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('related_modules')
                                    ->label('الوحدات المرتبطة')
                                    ->placeholder('أضف وحدة واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['by_activity', 'sector_details'], true))
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('modules_note')
                                    ->label('ملاحظة الوحدات')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'sector_details')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('preview_caption')
                                    ->label('وصف المعاينة')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'by_activity'),
                                Forms\Components\TagsInput::make('bullets')
                                    ->label('نقاط المميزات')
                                    ->placeholder('أضف نقطة واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'units_explorer')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('summary_badge')
                                    ->label('شارة الملخص')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'units_explorer'),
                                Forms\Components\TagsInput::make('highlights')
                                    ->label('أبرز المميزات')
                                    ->placeholder('أضف ميزة واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'sectors_showcase')
                                    ->columnSpanFull(),
                                Forms\Components\Repeater::make('steps')
                                    ->label('خطوات المسار')
                                    ->schema([
                                        Forms\Components\TextInput::make('step_number')
                                            ->label('رقم الخطوة')
                                            ->maxLength(10)
                                            ->placeholder('01'),
                                        Forms\Components\TextInput::make('step_label')
                                            ->label('تسمية الخطوة')
                                            ->maxLength(50)
                                            ->placeholder('خطوة 1'),
                                        Forms\Components\TextInput::make('title')
                                            ->label('العنوان')
                                            ->required(),
                                        Forms\Components\Textarea::make('description')
                                            ->label('الوصف')
                                            ->rows(2),
                                        Forms\Components\TextInput::make('icon')
                                            ->label('الأيقونة')
                                            ->maxLength(100),
                                        ResourceSchema::imageUpload('image', 'صورة الخطوة', 'page-sections/workflow-sync'),
                                    ])
                                    ->columns(3)
                                    ->collapsible()
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'workflow_sync')
                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('features')
                                    ->label('المميزات')
                                    ->placeholder('أضف ميزة واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['modules_showcase', 'plans'], true))
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('cta_label')
                                    ->label('نص زر الإجراء الأساسي')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['modules_showcase', 'units_explorer', 'served_sectors', 'plans'], true)),
                                Forms\Components\TextInput::make('url')
                                    ->label('الرابط')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['hero', 'modules_showcase', 'cta', 'served_sectors', 'plans'], true)),
                                Forms\Components\TextInput::make('secondary_button')
                                    ->label('نص الزر الثانوي')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'modules_showcase'),
                                Forms\Components\Toggle::make('show_enlarge_button')
                                    ->label('إظهار زر المعاينة المكبرة')
                                    ->default(false)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'modules_showcase'),
                                Forms\Components\TextInput::make('url_bar')
                                    ->label('شريط رابط المعاينة')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'modules_showcase'),
                                Forms\Components\TextInput::make('live_badge')
                                    ->label('شارة النظام الحي')
                                    ->maxLength(100)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'modules_showcase'),
                                Forms\Components\TextInput::make('footer_caption')
                                    ->label('تذييل المعاينة')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['modules_showcase', 'hero'], true)),
                                Forms\Components\TextInput::make('highlighted_module_slug')
                                    ->label('الوحدة المميزة (Slug)')
                                    ->maxLength(100)
                                    ->visible(fn (Get $get, ?PageSection $record): bool => ($get('../../section_key') ?? $record?->section_key) === 'modules_hub'),
                                Forms\Components\TagsInput::make('tags')
                                    ->label('العناصر / التبديلات / الصلاحيات / الوسوم')
                                    ->placeholder('أضف عنصراً واضغط Enter')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['hero', 'our_story', 'our_vision', 'topics'], true)),
                                ResourceSchema::imageUpload('image', 'صورة العنصر / التبويب', 'page-sections')
                                    ->visible(fn (Get $get, ?PageSection $record): bool => in_array($get('../../section_key') ?? $record?->section_key, ['hero', 'our_story', 'our_vision', 'our_mission', 'values', 'cta', 'modules_hub', 'modules_showcase', 'workflow_sync', 'sectors_showcase', 'why_sa7sa7', 'tech_security', 'units_explorer', 'units_linkage', 'general_features', 'by_activity', 'served_sectors', 'sector_details', 'plans', 'faq', 'topics'], true)),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->columnSpanFull(),
                        Forms\Components\Fieldset::make('أعمدة جدول المقارنة')
                            ->schema([
                                static::columnHeaderInput('items.columns.starter', 'عمود الباقة الأولى', 'الباقة الأولى'),
                                static::columnHeaderInput('items.columns.advanced', 'عمود الباقة المتقدمة', 'الباقة المتقدمة'),
                                static::columnHeaderInput('items.columns.business', 'عمود باقة الأعمال', 'باقة الأعمال'),
                                static::columnHeaderInput('items.columns.enterprise', 'عمود باقة المؤسسات', 'باقة المؤسسات'),
                            ])
                            ->columns(2)
                            ->visible(fn (Get $get, ?PageSection $record): bool => ($get('section_key') ?? $record?->section_key) === 'plans_comparison')
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('items.rows')
                            ->label('صفوف مقارنة الباقات')
                            ->visible(fn (Get $get, ?PageSection $record): bool => ($get('section_key') ?? $record?->section_key) === 'plans_comparison')
                            ->dehydrated(fn (Get $get, ?PageSection $record): bool => ($get('section_key') ?? $record?->section_key) === 'plans_comparison')
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? ($state['key'] ?? null))
                            ->schema([
                                Forms\Components\TextInput::make('key')
                                    ->label('مفتاح الميزة')
                                    ->maxLength(100)
                                    ->required(),
                                Forms\Components\TextInput::make('title')
                                    ->label('اسم الميزة / الوحدة')
                                    ->maxLength(255)
                                    ->required(),
                                Forms\Components\TextInput::make('subtitle')
                                    ->label('الوصف المختصر')
                                    ->maxLength(255),
                                static::comparisonValueInput('values.starter', 'الباقة الأولى'),
                                static::comparisonValueInput('values.advanced', 'الباقة المتقدمة'),
                                static::comparisonValueInput('values.business', 'باقة الأعمال'),
                                static::comparisonValueInput('values.enterprise', 'باقة المؤسسات'),
                                ResourceSchema::imageUpload('image', 'صورة الميزة / الصف', 'page-sections/pricing-comparison')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->columnSpanFull(),
                        Forms\Components\Fieldset::make('إعدادات نموذج الاستفسار والواتساب')
                            ->schema([
                                static::inquiryFormInput('items.quick_badge', 'شارة النموذج السريع', 'نموذج استشارة سريع'),
                                static::inquiryFormInput('items.whatsapp_phone', 'رقم الواتساب', '+20 12 88863631')
                                    ->helperText('رقم الهاتف مع كود الدولة (مثال: +20 12 88863631) ويُستخدم لإنشاء رابط ورمز QR للواتساب.'),
                                static::inquiryFormInput('items.submit_button_label', 'نص زر الإرسال مع الواتساب', 'إرسال الاستفسار والتواصل عبر الواتساب'),
                                static::inquiryFormInput('items.secondary_submit_label', 'نص زر الإرسال الثانوي', 'إرسال الاستفسار'),
                                Forms\Components\Textarea::make('items.whatsapp_template')
                                    ->label('قالب رسالة الواتساب')
                                    ->rows(4)
                                    ->helperText('المتغيرات المتاحة: {name}، {message}، {phone}، {email}، {business_name}، {inquiry_type}، {subject}')
                                    ->dehydrated(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('items.info_notice')
                                    ->label('ملاحظة التواصل المباشر')
                                    ->rows(2)
                                    ->dehydrated(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('items.inquiry_types')
                                    ->label('أنواع الاستفسارات')
                                    ->placeholder('أضف نوع استفسار واضغط Enter')
                                    ->dehydrated(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->visible(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                            ->columnSpanFull(),
                        Forms\Components\Fieldset::make('رأس النموذج والبطاقة الجانبية والرابط السفلي')
                            ->schema([
                                static::inquiryFormInput('items.form_header.step', 'رقم الخطوة', '01', 20),
                                static::inquiryFormInput('items.form_header.title', 'عنوان رأس النموذج', 'أرسل استفسارك'),
                                static::inquiryFormInput('items.form_header.subtitle', 'النص التوضيحي للنموذج', 'الحقول المعلمة بنجمة مطلوبة.'),
                                static::inquiryFormInput('items.form_header.quick_title', 'عنوان النموذج السريع', 'أرسل استفسارك وسنعاود الاتصال بك فوراً'),
                                static::inquiryFormInput('items.side_card.title', 'عنوان البطاقة الجانبية', 'رسالتك تبدأ الحوار')
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('items.side_card.description')
                                    ->label('وصف البطاقة الجانبية')
                                    ->rows(2)
                                    ->dehydrated(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                                    ->columnSpanFull(),
                                static::inquiryFormInput('items.bottom_link.label', 'نص الرابط السفلي', 'استكشف القطاعات التي يخدمها صحصح'),
                                static::inquiryFormInput('items.bottom_link.url', 'عنوان الرابط السفلي', '/sectors'),
                            ])
                            ->columns(2)
                            ->visible(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('items.fields')
                            ->label('حقول النموذج')
                            ->visible(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                            ->dehydrated(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record))
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? ($state['key'] ?? null))
                            ->schema([
                                Forms\Components\TextInput::make('key')
                                    ->label('مفتاح الحقل')
                                    ->required()
                                    ->maxLength(50),
                                Forms\Components\TextInput::make('label')
                                    ->label('اسم الحقل')
                                    ->required()
                                    ->maxLength(150),
                                Forms\Components\TextInput::make('placeholder')
                                    ->label('النص الإرشادي')
                                    ->maxLength(255),
                                Forms\Components\Select::make('type')
                                    ->label('نوع الحقل')
                                    ->options([
                                        'text' => 'نص',
                                        'tel' => 'هاتف',
                                        'email' => 'بريد إلكتروني',
                                        'textarea' => 'نص طويل',
                                        'select' => 'قائمة اختيار',
                                    ])
                                    ->default('text')
                                    ->required(),
                                Forms\Components\Toggle::make('required')
                                    ->label('إلزامي')
                                    ->default(false),
                                Forms\Components\Toggle::make('in_quick_form')
                                    ->label('يظهر في النموذج السريع')
                                    ->default(false),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->columnSpanFull(),
                        ResourceSchema::imageUpload('image', 'صورة القسم', 'page-sections'),
                        Forms\Components\TextInput::make('cta_text')
                            ->label(fn (Get $get, ?PageSection $record): string => in_array($get('section_key') ?? $record?->section_key, ['general_features', 'plans', 'plans_comparison', 'faq', 'topics'], true) ? 'الشارة (Badge)' : 'نص زر الإجراء')
                            ->visible(fn (Get $get, ?PageSection $record): bool => ! static::isInquiryForm($get, $record))
                            ->dehydrated(fn (Get $get, ?PageSection $record): bool => ! static::isInquiryForm($get, $record))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('cta_url')
                            ->label('رابط زر الإجراء')
                            ->visible(fn (Get $get, ?PageSection $record): bool => ! static::isInquiryForm($get, $record))
                            ->dehydrated(fn (Get $get, ?PageSection $record): bool => ! static::isInquiryForm($get, $record))
                            ->maxLength(255),
                    ])
                    ->columns(2),

                ResourceSchema::publishingSection(
                    sortOrderDefault: fn (Get $get): int => (int) PageSection::query()
                        ->when($get('page_id'), fn ($query, $pageId) => $query->where('page_id', $pageId))
                        ->max('sort_order') + 1,
                    sortOrderHelperText: 'القيمة الأقل تظهر أولاً داخل صفحتها. لترتيب أقسام صفحة معينة بالسحب، اختر الصفحة من الفلتر أولاً.',
                ),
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
                Tables\Columns\ImageColumn::make('image')
                    ->label('صورة القسم')
                    ->disk('public')
                    ->square()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),
                ...ResourceSchema::publishingColumns(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->authorizeReorder(fn (): bool => auth()->user()?->can('reorder_page::section') ?? true)
            ->reorderRecordsTriggerAction(fn (Tables\Actions\Action $action, bool $isReordering) => $action
                ->label($isReordering ? 'إنهاء الترتيب' : 'ترتيب بالسحب')
                ->color($isReordering ? 'success' : 'warning'))
            ->filters([
                Tables\Filters\SelectFilter::make('page_id')
                    ->label('الصفحة (اخترها لترتيب أقسامها)')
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

    private static function isInquiryForm(Get $get, ?PageSection $record): bool
    {
        return ($get('section_key') ?? $record?->section_key) === 'inquiry_form';
    }

    private static function inquiryFormInput(string $name, string $label, string $default, int $maxLength = 255): Forms\Components\TextInput
    {
        return Forms\Components\TextInput::make($name)
            ->label($label)
            ->default($default)
            ->maxLength($maxLength)
            ->dehydrated(fn (Get $get, ?PageSection $record): bool => static::isInquiryForm($get, $record));
    }

    private static function columnHeaderInput(string $name, string $label, string $default): Forms\Components\TextInput
    {
        return Forms\Components\TextInput::make($name)
            ->label($label)
            ->default($default)
            ->maxLength(100)
            ->dehydrated(fn (Get $get, ?PageSection $record): bool => ($get('section_key') ?? $record?->section_key) === 'plans_comparison');
    }

    private static function comparisonValueInput(string $name, string $label): Forms\Components\TextInput
    {
        return Forms\Components\TextInput::make($name)
            ->label($label)
            ->datalist(['true', 'false', 'أساسية', 'متقدمة', 'حسب الدور', 'متقدمة + سجل مراقبة'])
            ->helperText('true / false أو نص مخصص')
            ->formatStateUsing(fn (mixed $state): string => is_bool($state) ? ($state ? 'true' : 'false') : (string) ($state ?? ''))
            ->dehydrateStateUsing(function (?string $state): bool|string {
                $trimmed = trim((string) $state);

                if (strtolower($trimmed) === 'true') {
                    return true;
                }

                if (strtolower($trimmed) === 'false' || $trimmed === '') {
                    return false;
                }

                return $trimmed;
            });
    }
}
