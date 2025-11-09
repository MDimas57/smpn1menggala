<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components;
use Illuminate\Support\Str;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationLabel = 'Halaman';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Konten Utama')
                ->schema([
                    Components\TextInput::make('title')
                        ->label('Judul Halaman')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn(Components\Set $set, ?string $state) => 
                            $set('slug', Str::slug($state))
                        ),

                    Components\TextInput::make('slug')
                        ->label('Slug (URL)')
                        ->required()
                        ->maxLength(255)
                        ->disabled()
                        ->dehydrated()
                        ->helperText('Dibuat otomatis dari judul. Pastikan unik. Contoh: "profil-sekolah"'),

                    SpatieMediaLibraryFileUpload::make('page_image')
                        ->collection('page_image')
                        ->label('Gambar Utama (Opsional, cth: untuk Struktur Organisasi)')
                        ->image()
                        ->imageEditor(),

                    Components\RichEditor::make('content')
                        ->label('Isi Halaman')
                        ->required()
                        ->columnSpanFull(),
                ]),

            Components\Section::make('Sidebar (Khusus Halaman Informasi)')
                ->schema([
                    Components\TextInput::make('sidebar_content.title')
                        ->label('Judul Sidebar'),

                    Components\Textarea::make('sidebar_content.description')
                        ->label('Deskripsi Sidebar'),

                    SpatieMediaLibraryFileUpload::make('sidebar_image')
                        ->collection('sidebar_image')
                        ->label('Gambar Sidebar')
                        ->image(),
                ])
                ->helperText('Isi bagian ini HANYA jika halaman ini adalah "Informasi" untuk menampilkan sidebar.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
