<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Models\Teacher;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Tenaga Pendidik';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            SpatieMediaLibraryFileUpload::make('teacher_photo')
                ->collection('teacher_photo')
                ->label('Foto Guru')
                ->image()
                ->imageEditor()
                ->avatar()
                ->required(),

            Components\TextInput::make('name')
                ->label('Nama Lengkap')
                ->required(),

            Components\TextInput::make('position')
                ->label('Jabatan')
                ->required()
                ->placeholder('Contoh: Kepala Sekolah, Guru Matematika'),

            Components\TextInput::make('nik')
                ->label('NIK'),

            Components\Select::make('gender')
                ->label('Jenis Kelamin')
                ->options([
                    'Laki-laki' => 'Laki-laki',
                    'Perempuan' => 'Perempuan',
                ]),

            Components\TextInput::make('birth_place')
                ->label('Tempat Lahir'),

            Components\DatePicker::make('birth_date')
                ->label('Tanggal Lahir'),

            Components\TextInput::make('gtk_type')
                ->label('Jenis GTK'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('teacher_photo')
                    ->label('Foto')
                    ->collection('teacher_photo')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('gtk_type')
                    ->label('Jenis GTK')
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListTeachers::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'edit' => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}
