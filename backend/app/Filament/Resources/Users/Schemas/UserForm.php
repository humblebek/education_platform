<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('username')
                    ->label('Login')
                    ->placeholder('talaba.login')
                    ->required(),
                TextInput::make('first_name')
                    ->label('Ism')
                    ->required(),
                TextInput::make('last_name')
                    ->label('Familiya')
                    ->required(),
                TextInput::make('email')
                    ->label('Elektron pochta')
                    ->email(),
                TextInput::make('gender')
                    ->label('Jinsi')
                    ->placeholder('erkak / ayol'),
                FileUpload::make('image_path')
                    ->label('Profil rasmi')
                    ->image(),
                TextInput::make('group')
                    ->label('Guruh'),
                TextInput::make('course_level')
                    ->label('Kurs darajasi'),
                TextInput::make('password')
                    ->label('Parol')
                    ->password()
                    ->revealable()
                    ->helperText('Minimal 8 ta belgi tavsiya etiladi')
                    ->required(),
            ]);
    }
}
