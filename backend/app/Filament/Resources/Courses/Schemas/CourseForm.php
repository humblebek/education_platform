<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Kurs nomi')
                    ->placeholder('Masalan, Matematika 1')
                    ->required(),
                Textarea::make('description')
                    ->label('Tavsif')
                    ->columnSpanFull(),
                TextInput::make('pass_percentage')
                    ->label('O‘tish foizi')
                    ->required()
                    ->numeric()
                    ->default(70),
                TextInput::make('order')
                    ->label('Tartib')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Faol kurs')
                    ->required(),
            ]);
    }
}
