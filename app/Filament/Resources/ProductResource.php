<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components as Schemas;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Produk';

    protected static ?string $modelLabel = 'Produk';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Schemas\Section::make('Informasi Utama')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Produk')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Set $set) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('category')
                            ->label('Kategori (Uppercase)')
                            ->placeholder('MEDIA TANAM / HERBAL ALAMI / RUMAH TANGGA')
                            ->required(),
                        Forms\Components\TextInput::make('category_label')
                            ->label('Label Kategori')
                            ->placeholder('Media Tanam')
                            ->required(),
                        Forms\Components\Textarea::make('short_desc')
                            ->label('Deskripsi Singkat (Katalog)')
                            ->rows(2)
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('hero_desc')
                            ->label('Deskripsi Detail (Halaman Produk)')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('image')
                            ->label('URL Gambar Utama')
                            ->placeholder('https://...')
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),
                    ]),

                Schemas\Section::make('Cara Pakai & Spesifikasi')
                    ->schema([
                        Forms\Components\Textarea::make('usage_intro')
                            ->label('Pengantar Cara Pakai')
                            ->rows(2),
                        Forms\Components\TagsInput::make('steps')
                            ->label('Langkah Cara Pakai (Tekan Enter tiap langkah)'),
                        Forms\Components\TextInput::make('storage_note')
                            ->label('Catatan Penyimpanan'),
                        Forms\Components\KeyValue::make('specs')
                            ->label('Tabel Spesifikasi')
                            ->keyLabel('Label')
                            ->valueLabel('Nilai'),
                    ]),

                Schemas\Section::make('FAQ Produk')
                    ->schema([
                        Forms\Components\Repeater::make('faqs')
                            ->label('Daftar Pertanyaan')
                            ->schema([
                                Forms\Components\TextInput::make('q')
                                    ->label('Pertanyaan')
                                    ->required(),
                                Forms\Components\Textarea::make('a')
                                    ->label('Jawaban')
                                    ->rows(2)
                                    ->required(),
                            ])
                            ->defaultItems(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category_label')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
