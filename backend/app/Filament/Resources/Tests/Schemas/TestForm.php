<?php

namespace App\Filament\Resources\Tests\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TestForm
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
                Textarea::make('question')
                    ->label('Savol matni')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('order')
                    ->label('Tartib raqami')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
