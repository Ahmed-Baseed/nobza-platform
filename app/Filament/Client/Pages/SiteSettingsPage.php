<?php

namespace App\Filament\Client\Pages;

use App\Models\Site;
use App\Models\Theme;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SiteSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'الإعدادات';
    protected static ?string $label = 'إعدادات الموقع';
    protected static ?string $title = 'إعدادات موقعي';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.client.pages.site-settings-page';

    public ?array $data = [];

    public function mount(): void
    {
        $site = Site::where('tenant_id', auth()->user()->tenant_id)->first();

        if ($site) {
            $this->form->fill($site->toArray());
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Settings')
                    ->tabs([
                        Tabs\Tab::make('الواجهة (Hero)')
                            ->icon('heroicon-o-presentation-chart-line')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('hero_title')
                                        ->label('العنوان الرئيسي')
                                        ->required(),
                                    TextInput::make('hero_subtitle')
                                        ->label('العنوان الفرعي'),
                                    Textarea::make('hero_intro')
                                        ->label('مقدمة تعريفية'),
                                    FileUpload::make('avatar')
                                        ->label('صورتي الشخصية')
                                        ->image()
                                        ->directory('site/avatars'),
                                ])->columns(2),
                            ]),

                        Tabs\Tab::make('عني (About)')
                            ->icon('heroicon-o-user')
                            ->schema([
                                Section::make()->schema([
                                    Textarea::make('about_text')
                                        ->label('فقرة التعريف الأولى')
                                        ->required(),
                                    Textarea::make('about_text_2')
                                        ->label('فقرة التعريف الثانية'),
                                    FileUpload::make('about_image')
                                        ->label('صورة قسم "عني"')
                                        ->image()
                                        ->directory('site/about'),
                                    // Skills can be added later as a repeater if needed
                                ])->columns(1),
                            ]),

                        Tabs\Tab::make('التواصل')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('whatsapp_number')
                                        ->label('رقم الواتساب')
                                        ->tel(),
                                    TextInput::make('email')
                                        ->label('البريد الإلكتروني للإتصال')
                                        ->email(),
                                    TextInput::make('phone')
                                        ->label('رقم الهاتف للإتصال')
                                        ->tel(),
                                    TextInput::make('location')
                                        ->label('الموقع/العنوان'),
                                    TextInput::make('working_hours')
                                        ->label('ساعات العمل'),
                                ])->columns(2),
                            ]),

                        Tabs\Tab::make('التواصل الاجتماعي')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('twitter_url')->label('Twitter / X')->url(),
                                    TextInput::make('linkedin_url')->label('LinkedIn')->url(),
                                    TextInput::make('github_url')->label('GitHub')->url(),
                                    TextInput::make('behance_url')->label('Behance')->url(),
                                    TextInput::make('instagram_url')->label('Instagram')->url(),
                                    TextInput::make('youtube_url')->label('YouTube')->url(),
                                ])->columns(2),
                            ]),

                        Tabs\Tab::make('SEO والمظهر')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('meta_title')->label('عنوان الموقع (SEO)'),
                                    Textarea::make('meta_description')->label('وصف الموقع (SEO)'),
                                    TextInput::make('meta_keywords')->label('الكلمات المفتاحية'),
                                    FileUpload::make('favicon')->label('أيقونة الموقع (Favicon)')->image()->directory('site/favicons'),
                                    FileUpload::make('logo')->label('الشعار (Logo)')->image()->directory('site/logos'),
                                    TextInput::make('site_tagline')->label('شعار نصي للموقع'),
                                ])->columns(2),
                            ]),

                        Tabs\Tab::make('القالب والكود')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([
                                Section::make()->schema([
                                    Select::make('theme_id')
                                        ->label('اختر القالب')
                                        ->options(Theme::active()->pluck('name', 'id'))
                                        ->required(),
                                    Textarea::make('custom_css')
                                        ->label('CSS مخصص')
                                        ->rows(5)
                                        ->placeholder('/* أضف كود CSS هنا */'),
                                    Textarea::make('custom_js')
                                        ->label('JavaScript مخصص')
                                        ->rows(5)
                                        ->placeholder('// أضف كود JS هنا'),
                                    TextInput::make('google_analytics_id')
                                        ->label('Google Analytics ID'),
                                    Toggle::make('is_published')
                                        ->label('نشر الموقع')
                                        ->default(false),
                                ])->columns(1),
                            ]),
                    ])
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $site = Site::where('tenant_id', auth()->user()->tenant_id)->first();

        if (! $site) {
            $site = new Site();
            $site->tenant_id = auth()->user()->tenant_id;
        }

        $site->update($this->form->getState());

        Notification::make()
            ->title('تم حفظ الإعدادات بنجاح')
            ->success()
            ->send();
    }
}
