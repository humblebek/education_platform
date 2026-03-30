<?php

namespace App\Filament\Resources\TestAnswers\Pages;

use App\Filament\Resources\TestAnswers\TestAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestAnswers extends ListRecords
{
    protected static string $resource = TestAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
