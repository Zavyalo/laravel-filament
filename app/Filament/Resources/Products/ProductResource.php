<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Товары';

    public static function form(Schema $schema): Schema
    {
        $schema = ProductForm::configure($schema);

        $components = array_map(function (Component $component) {

            if ($component->getName() === 'img-path') {
            
            return FileUpload::make('img_path') // Имя колонки в БД
                    ->label('Изображение')
                    ->disk('public')
                    ->image() // Разрешает загрузку только изображений
                    ->directory('products') // Папка в storage/app/public/products
                    ->imageEditor() // Встроенный редактор (по желанию)
                    ->maxSize(5120); // Максимальный размер 5 МБ
        }

            // Если имя поля совпадает с нужным (например, 'category_id')

            if ($component->getName() === 'category_id') {
                return Select::make('category_id')
                    ->label('Категория')
                    ->relationship('category', 'name')
                    ->required();
            }
            return $component;
        }, $schema->getComponents());

        return $schema->components($components);

    }



    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
