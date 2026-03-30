<?php

namespace App\Filament\Resources\Modules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_id')
                    ->relationship('course', 'title')
                    ->label('Kurs')
                    ->searchable()
                    ->required(),
                TextInput::make('title')
                    ->label('Modul nomi')
                    ->required(),
                Textarea::make('description')
                    ->label('Tavsif')
                    ->columnSpanFull(),
                TextInput::make('video_url')
                    ->label('Video havola')
                    ->url(),
                TextInput::make('presentation_path')
                    ->label('Prezentatsiya fayli'),
                TextInput::make('pass_percentage')
                    ->label('O‘tish foizi')
                    ->numeric(),
                TextInput::make('order')
                    ->label('Tartib raqami')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Faol modul')
                    ->required(),
            ]);
    }
}
