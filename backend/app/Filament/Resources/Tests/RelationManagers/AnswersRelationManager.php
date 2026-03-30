<?php

namespace App\Filament\Resources\Tests\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Schemas\Schema;

class AnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'answers';

    protected static ?string $title = 'Javoblar';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('answer_text')
                    ->label('Javob matni')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_correct')
                    ->label('To‘g‘ri javob')
                    ->inline(false)
                    ->default(false),
                TextInput::make('order')
                    ->label('Tartib')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('answer_text')
                    ->label('Javob')
                    ->wrap(),
                IconColumn::make('is_correct')
                    ->label('To‘g‘ri')
                    ->boolean(),
                TextColumn::make('order')
                    ->label('Tartib')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Yangilangan')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Yangi javob qo‘shish'),
            ])
            ->actions([
                EditAction::make()->label('Tahrirlash'),
                DeleteAction::make()->label('O‘chirish'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Tanlanganlarni o‘chirish'),
                ]),
            ]);
    }
}
