<?php

namespace App\Filament\Resources\MediaCases;

use App\Filament\Resources\MediaCases\Pages\CreateMediaCases;
use App\Filament\Resources\MediaCases\Pages\EditMediaCases;
use App\Filament\Resources\MediaCases\Pages\ListMediaCases;
use App\Filament\Resources\MediaCases\Schemas\MediaCasesForm;
use App\Filament\Resources\MediaCases\Tables\MediaCasesTable;
use App\Models\MediaCases;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MediaCasesResource extends Resource
{
    protected static ?string $model = MediaCases::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Медиа кейсы';

    public static function form(Schema $schema): Schema
    {
        return MediaCasesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaCasesTable::configure($table);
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
            'index' => ListMediaCases::route('/'),
            'create' => CreateMediaCases::route('/create'),
            'edit' => EditMediaCases::route('/{record}/edit'),
        ];
    }
}
