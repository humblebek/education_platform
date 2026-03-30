<?php

namespace App\Filament\Resources\TestAnswers\Pages;

use App\Filament\Resources\TestAnswers\TestAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTestAnswer extends EditRecord
{
    protected static string $resource = TestAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
