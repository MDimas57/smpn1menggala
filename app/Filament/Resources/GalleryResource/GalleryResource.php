<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-camera';
    protected static ?string $navigationLabel = 'Galeri';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\TextInput::make('title')
                ->label('Nama Kegiatan')
                ->required(),

            Components\Select::make('type')
                ->label('Tipe Galeri')
                ->options([
                    'photo' => 'Foto',
                    'video' => 'Video',
                ])
                ->required()
                ->reactive(),

            Components\TextInput::make('video_url')
                ->label('URL Video YouTube')
                ->url()
                ->visible(fn(Components\Get $get) => $get('type') === 'video')
                ->required(fn(Components\Get $get) => $get('type') === 'video'),

            SpatieMediaLibraryFileUpload::make('gallery_photos')
                ->collection('gallery_photos')
                ->label('Upload Foto (Bisa lebih dari satu)')
                ->multiple()
                ->image()
                ->imageEditor()
                ->visible(fn(Components\Get $get) => $get('type') === 'photo')
                ->required(fn(Components\Get $get) => $get('type') === 'photo'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Nama Kegiatan'),

                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'photo' => 'success',
                        'video' => 'danger',
                        default => 'gray',
                    }),

                SpatieMediaLibraryImageColumn::make('gallery_photos')
                    ->collection('gallery_photos')
                    ->label('Foto')
                    ->limit(3)
                    ->visible(fn($record) => $record->type === 'photo'),
            ])
            ->filters([])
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
