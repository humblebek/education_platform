<?php

namespace App\Filament\Resources\TestAnswers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestAnswerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('test_id')
                    ->relationship('test', 'id')
                    ->label('Test')
                    ->searchable()
                    ->required(),
                Textarea::make('answer_text')
                    ->label('Javob matni')
                    ->placeholder('Javobni kiriting')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_correct')
                    ->label('To‘g‘ri javob')
                    ->required(),
                TextInput::make('order')
                    ->label('Tartib raqami')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
