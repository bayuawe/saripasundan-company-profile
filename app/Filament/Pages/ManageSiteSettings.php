<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Services\SiteSettingsService;
use Filament\Actions\Action;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.manage-site-settings';

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-cog-6-tooth';
    }

    public static function getNavigationLabel(): string
    {
        return 'Pengaturan Website';
    }

    protected static ?string $title = 'Pengaturan Website';

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::all();

        $formData = [];
        foreach ($settings as $setting) {
            $formData[$setting->key] = $setting->value;
        }

        $this->form->fill($formData);
    }

    public function form(Schema $schema): Schema
    {
        // Re-fetch models to ensure we have fresh instances for binding
        $settings = SiteSetting::all()->keyBy('key');

        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tabs\Tab::make('Umum')
                            ->schema([
                                Section::make('Identitas Situs')
                                    ->schema([
                                        TextInput::make('site_title')->label('Judul Situs'),
                                        TextInput::make('site_description')->label('Deskripsi Situs'),
                                    ])->columns(2),
                                Section::make('Logo & Favicon')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('site_logo')
                                            ->label('Logo Situs')
                                            ->collection('image')
                                            ->image()
                                            ->imageResizeMode('contain')
                                            ->imageResizeTargetWidth('1200')
                                            ->imageResizeTargetHeight('1200')
                                            ->model($settings['site_logo'] ?? new SiteSetting),
                                        SpatieMediaLibraryFileUpload::make('site_favicon')
                                            ->label('Favicon')
                                            ->collection('image')
                                            ->image()
                                            ->imageResizeMode('contain')
                                            ->imageResizeTargetWidth('1200')
                                            ->imageResizeTargetHeight('1200')
                                            ->model($settings['site_favicon'] ?? new SiteSetting),
                                    ])->columns(2),
                                Section::make('SEO')
                                    ->schema([
                                        Textarea::make('meta_description')->label('Meta Description'),
                                        Textarea::make('meta_keywords')->label('Meta Keywords'),
                                    ]),
                            ]),
                        Tabs\Tab::make('Hero Section')
                            ->schema([
                                TextInput::make('hero_title')->label('Hero Title'),
                                TextInput::make('hero_subtitle')->label('Hero Subtitle'),
                                SpatieMediaLibraryFileUpload::make('hero_images')
                                    ->label('Hero Images')
                                    ->collection('image')
                                    ->multiple()
                                    ->image()
                                    ->imageResizeMode('contain')
                                    ->imageResizeTargetWidth('1200')
                                    ->imageResizeTargetHeight('1200')
                                    ->model($settings['hero_images'] ?? new SiteSetting),
                            ]),
                        Tabs\Tab::make('About Section')
                            ->schema([
                                Textarea::make('about_content')->label('About Content'),
                                SpatieMediaLibraryFileUpload::make('about_image')
                                    ->label('About Image')
                                    ->collection('image')
                                    ->image()
                                    ->imageResizeMode('contain')
                                    ->imageResizeTargetWidth('1200')
                                    ->imageResizeTargetHeight('1200')
                                    ->model($settings['about_image'] ?? new SiteSetting),
                            ]),
                        Tabs\Tab::make('Kontak & Sosial Media')
                            ->schema([
                                Section::make('Kontak')
                                    ->schema([
                                        Textarea::make('contact_address')->label('Alamat'),
                                        TextInput::make('contact_email')->label('Email'),
                                        TextInput::make('contact_phone')->label('Telepon'),
                                        SpatieMediaLibraryFileUpload::make('contact_image')
                                            ->label('Contact Image')
                                            ->collection('image')
                                            ->image()
                                            ->imageResizeMode('contain')
                                            ->imageResizeTargetWidth('1200')
                                            ->imageResizeTargetHeight('1200')
                                            ->model($settings['contact_image'] ?? new SiteSetting),
                                        \Filament\Forms\Components\RichEditor::make('wa_order_info')
                                            ->label('Info Pemesanan WA / Batasan')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                                Section::make('Sosial Media')
                                    ->schema([
                                        TextInput::make('social_facebook')->label('Facebook'),
                                        TextInput::make('social_instagram')->label('Instagram'),
                                        TextInput::make('social_tiktok')->label('TikTok'),
                                    ])->columns(3),
                            ]),
                    ])
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting) {
                if ($setting->type !== 'image' && $setting->type !== 'gallery') {
                    $setting->update(['value' => $value]);
                }
            }
        }

        // Manually trigger saveRelationships for Spatie components
        foreach ($this->form->getFlatComponents() as $component) {
            if ($component instanceof SpatieMediaLibraryFileUpload) {
                $component->saveRelationships();
            }
        }

        // Clear cache
        app(SiteSettingsService::class)->clearCache();

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan')
                ->submit('save'),
        ];
    }

    public function getCachedFormActions(): array
    {
        return $this->getFormActions();
    }

    public function hasFullWidthFormActions(): bool
    {
        return false;
    }
}
