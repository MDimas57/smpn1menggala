<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components;
use Illuminate\Support\Str;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Berita';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\TextInput::make('title')
                ->label('Judul Berita')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn(Components\Set $set, ?string $state) => 
                    $set('slug', Str::slug($state))
                )
                ->columnSpanFull(),

            Components\TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->disabled()
                ->dehydrated(),

            Components\DatePicker::make('published_at')
                ->label('Tanggal Publikasi')
                ->required()
                ->default(now()),

            SpatieMediaLibraryFileUpload::make('post_thumbnail')
                ->collection('post_thumbnail')
                ->label('Thumbnail Berita')
                ->image()
                ->imageEditor()
                ->required(),

            Components\RichEditor::make('content')
                ->label('Isi Berita')
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('post_thumbnail')
                    ->label('Thumbnail')
                    ->collection('post_thumbnail'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
