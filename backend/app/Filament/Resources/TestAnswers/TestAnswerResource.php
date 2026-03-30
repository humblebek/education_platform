<?php

namespace App\Filament\Resources\TestAnswers;

use App\Filament\Resources\TestAnswers\Pages\CreateTestAnswer;
use App\Filament\Resources\TestAnswers\Pages\EditTestAnswer;
use App\Filament\Resources\TestAnswers\Pages\ListTestAnswers;
use App\Filament\Resources\TestAnswers\Schemas\TestAnswerForm;
use App\Filament\Resources\TestAnswers\Tables\TestAnswersTable;
use App\Models\TestAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TestAnswerResource extends Resource
{
    protected static ?string $model = TestAnswer::class;

    protected static ?string $modelLabel = 'javob varianti';
    protected static ?string $pluralModelLabel = 'Javoblar';
    protected static ?string $navigationLabel = 'Javoblar';
    protected static string|UnitEnum|null $navigationGroup = 'Test va baholash';
    protected static ?int $navigationSort = 50;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TestAnswerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestAnswersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestAnswers::route('/'),
            'create' => CreateTestAnswer::route('/create'),
            'edit' => EditTestAnswer::route('/{record}/edit'),
        ];
    }
}
