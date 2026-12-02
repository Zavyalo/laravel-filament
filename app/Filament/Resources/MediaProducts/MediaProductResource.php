<?php

namespace App\Filament\Resources\MediaProducts;

use App\Filament\Resources\MediaProducts\Pages\CreateMediaProduct;
use App\Filament\Resources\MediaProducts\Pages\EditMediaProduct;
use App\Filament\Resources\MediaProducts\Pages\ListMediaProducts;
use App\Filament\Resources\MediaProducts\Schemas\MediaProductForm;
use App\Filament\Resources\MediaProducts\Tables\MediaProductsTable;
use App\Models\MediaProduct;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MediaProductResource extends Resource
{
    protected static ?string $model = MediaProduct::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Медиа товары';

    public static function form(Schema $schema): Schema
    {
        return MediaProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaProductsTable::configure($table);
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
            'index' => ListMediaProducts::route('/'),
            'create' => CreateMediaProduct::route('/create'),
            'edit' => EditMediaProduct::route('/{record}/edit'),
        ];
    }
}
