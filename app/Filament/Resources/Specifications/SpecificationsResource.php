<?php

namespace App\Filament\Resources\Specifications;

use App\Filament\Resources\Specifications\Pages\CreateSpecifications;
use App\Filament\Resources\Specifications\Pages\EditSpecifications;
use App\Filament\Resources\Specifications\Pages\ListSpecifications;
use App\Filament\Resources\Specifications\Schemas\SpecificationsForm;
use App\Filament\Resources\Specifications\Tables\SpecificationsTable;
use App\Models\Specifications;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SpecificationsResource extends Resource
{
    protected static ?string $model = Specifications::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Характеристики';

    public static function form(Schema $schema): Schema
    {
        return SpecificationsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpecificationsTable::configure($table);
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
            'index' => ListSpecifications::route('/'),
            'create' => CreateSpecifications::route('/create'),
            'edit' => EditSpecifications::route('/{record}/edit'),
        ];
    }
}
