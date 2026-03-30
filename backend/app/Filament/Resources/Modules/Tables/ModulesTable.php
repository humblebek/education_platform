<?php

namespace App\Filament\Resources\Modules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ModulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('course.title')
                    ->label('Kurs')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Modul')
                    ->searchable(),
                TextColumn::make('video_url')
                    ->label('Video')
                    ->searchable(),
                TextColumn::make('presentation_path')
                    ->label('Prezentatsiya')
                    ->searchable(),
                TextColumn::make('pass_percentage')
                    ->label('O‘tish foizi')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('order')
                    ->label('Tartib')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Faol')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Yaratilgan')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Yangilangan')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
