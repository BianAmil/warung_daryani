<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components as Schemas;
use Filament\Schemas\Schema;

class WebsiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-paint-brush';

    protected static ?string $navigationLabel = 'Kustomisasi Website';

    protected static ?string $title = 'Kustomisasi Website 100%';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.website-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::allAsArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Schemas\Tabs::make('Pengaturan Website')
                    ->tabs([
                        Schemas\Tabs\Tab::make('Identitas & Kontak')
                            ->schema([
                                Forms\Components\TextInput::make('brand_name')->label('Nama Toko / Brand')->required(),
                                Forms\Components\TextInput::make('brand_tagline')->label('Tagline Footer'),
                                Forms\Components\TextInput::make('whatsapp_number')->label('Nomor WhatsApp (Format 628xxx)')->required(),
                                Forms\Components\TextInput::make('whatsapp_display')->label('Tampilan Nomor WhatsApp')->required(),
                                Forms\Components\TextInput::make('address_street')->label('Alamat (Jalan)'),
                                Forms\Components\Textarea::make('address_detail')->label('Alamat Lengkap')->rows(2),
                                Forms\Components\TextInput::make('hours_days')->label('Hari Operasional'),
                                Forms\Components\TextInput::make('hours_time')->label('Jam Operasional'),
                            ])->columns(2),

                        Schemas\Tabs\Tab::make('Warna & Tema')
                            ->schema([
                                Forms\Components\ColorPicker::make('color_cream')->label('Warna Latar Utama (Cream)'),
                                Forms\Components\ColorPicker::make('color_sage')->label('Warna Latar Sekunder (Sage)'),
                                Forms\Components\ColorPicker::make('color_forest')->label('Warna Utama Gelap (Forest)'),
                                Forms\Components\ColorPicker::make('color_olive')->label('Warna Teks Sekunder (Olive)'),
                            ])->columns(2),

                        Schemas\Tabs\Tab::make('Halaman Beranda')
                            ->schema([
                                Forms\Components\TextInput::make('hero_eyebrow')->label('Hero Eyebrow'),
                                Forms\Components\TextInput::make('hero_title')->label('Hero Judul Utama'),
                                Forms\Components\Textarea::make('hero_description')->label('Hero Deskripsi')->rows(3)->columnSpanFull(),
                                Forms\Components\TextInput::make('hero_image')->label('URL Gambar Hero')->columnSpanFull(),
                                Forms\Components\TextInput::make('about_eyebrow')->label('Section Tentang Eyebrow'),
                                Forms\Components\TextInput::make('about_title')->label('Section Tentang Judul'),
                                Forms\Components\Textarea::make('about_description')->label('Section Tentang Deskripsi')->rows(3)->columnSpanFull(),
                                Forms\Components\TextInput::make('product_eyebrow')->label('Section Produk Eyebrow'),
                                Forms\Components\TextInput::make('product_title')->label('Section Produk Judul'),
                                Forms\Components\TextInput::make('contact_eyebrow')->label('Section Kontak Eyebrow'),
                                Forms\Components\TextInput::make('contact_title')->label('Section Kontak Judul'),
                            ])->columns(2),

                        Schemas\Tabs\Tab::make('Halaman Tentang & Kontak')
                            ->schema([
                                Forms\Components\TextInput::make('about_hero_title')->label('Judul Halaman Tentang'),
                                Forms\Components\Textarea::make('about_hero_subtitle')->label('Subjudul Halaman Tentang')->rows(2),
                                Forms\Components\TextInput::make('contact_hero_title')->label('Judul Halaman Kontak'),
                                Forms\Components\Textarea::make('contact_hero_desc')->label('Deskripsi Halaman Kontak')->rows(2),
                            ])->columns(2),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        Notification::make()
            ->success()
            ->title('Pengaturan website berhasil disimpan!')
            ->send();
    }
}
