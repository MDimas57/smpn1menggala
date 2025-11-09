<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Kritik & Saran';

    public static function form(Schema $schema): Schema
    {
        // Form ini dibuat read-only karena data masuk dari frontend
        return $schema->schema([
            Components\TextInput::make('name')
                ->label('Nama')
                ->disabled(),

            Components\TextInput::make('email')
                ->label('Email')
                ->disabled(),

            Components\TextInput::make('subject')
                ->label('Subjek')
                ->disabled(),

            Components\Textarea::make('message')
                ->label('Pesan')
                ->disabled()
                ->columnSpanFull(),

            Components\Toggle::make('is_read')
                ->label('Sudah Dibaca')
                ->disabled(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek'),

                Tables\Columns\IconColumn::make('is_read')
                    ->label('Dibaca')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diterima')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(), // Hanya bisa dilihat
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
            'index' => Pages\ListContacts::route('/'),
            'view' => Pages\ViewContact::route('/{record}'), // Halaman view
        ];
    }
}
