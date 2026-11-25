<?php

namespace App\Filament\Resources\Solutions;

use App\Filament\Resources\Solutions\Pages\CreateSolutions;
use App\Filament\Resources\Solutions\Pages\EditSolutions;
use App\Filament\Resources\Solutions\Pages\ListSolutions;
use App\Filament\Resources\Solutions\Schemas\SolutionsForm;
use App\Filament\Resources\Solutions\Tables\SolutionsTable;
use App\Models\Solutions;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SolutionsResource extends Resource
{
    protected static ?string $model = Solutions::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Решения';

    public static function form(Schema $schema): Schema
    {
        return SolutionsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SolutionsTable::configure($table);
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
            'index' => ListSolutions::route('/'),
            'create' => CreateSolutions::route('/create'),
            'edit' => EditSolutions::route('/{record}/edit'),
        ];
    }
}
