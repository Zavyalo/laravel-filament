<?php

namespace App\Filament\Resources\Cases;

use App\Filament\Resources\Cases\Pages\CreateCases;
use App\Filament\Resources\Cases\Pages\EditCases;
use App\Filament\Resources\Cases\Pages\ListCases;
use App\Filament\Resources\Cases\Schemas\CasesForm;
use App\Filament\Resources\Cases\Tables\CasesTable;
use App\Models\Cases;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CasesResource extends Resource
{
    protected static ?string $model = Cases::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Кейсы';

    public static function form(Schema $schema): Schema
    {
        return CasesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CasesTable::configure($table);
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
            'index' => ListCases::route('/'),
            'create' => CreateCases::route('/create'),
            'edit' => EditCases::route('/{record}/edit'),
        ];
    }
}
