<?php

namespace App\Filament\Resources\TestAnswers\Pages;

use App\Filament\Resources\TestAnswers\TestAnswerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestAnswer extends CreateRecord
{
    protected static string $resource = TestAnswerResource::class;
}
