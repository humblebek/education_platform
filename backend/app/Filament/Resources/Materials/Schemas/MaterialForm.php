<?php

namespace App\Filament\Resources\Materials\Schemas;

use App\Enums\MaterialType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('module_id')
                    ->relationship('module', 'title')
                    ->label('Modul')
                    ->searchable()
                    ->required(),
                Select::make('type')
                    ->options(MaterialType::class)
                    ->label('Material turi')
                    ->required(),
                TextInput::make('title')
                    ->label('Sarlavha')
                    ->required(),
                TextInput::make('path')
                    ->label('Fayl / havola'),
                TextInput::make('meta')
                    ->label('Qo‘shimcha ma’lumot')
                    ->placeholder('{"length": "10 min"}'),
                TextInput::make('order')
                    ->label('Tartib raqami')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
