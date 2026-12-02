<?php

namespace App\Filament\Resources\ProductSpecifications;

use App\Filament\Resources\ProductSpecifications\Pages\CreateProductSpecifications;
use App\Filament\Resources\ProductSpecifications\Pages\EditProductSpecifications;
use App\Filament\Resources\ProductSpecifications\Pages\ListProductSpecifications;
use App\Filament\Resources\ProductSpecifications\Schemas\ProductSpecificationsForm;
use App\Filament\Resources\ProductSpecifications\Tables\ProductSpecificationsTable;
use App\Models\ProductSpecifications;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductSpecificationsResource extends Resource
{
    protected static ?string $model = ProductSpecifications::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Характеристика продукта';

    public static function form(Schema $schema): Schema
    {
        return ProductSpecificationsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductSpecificationsTable::configure($table);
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
            'index' => ListProductSpecifications::route('/'),
            'create' => CreateProductSpecifications::route('/create'),
            'edit' => EditProductSpecifications::route('/{record}/edit'),
        ];
    }
}
