<?php

namespace App\Filament\Resources\MediaProducts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MediaProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('img_url')
                    ->url()
                    ->required(),
                TextInput::make('atalternative_text')
                    ->required(),
                TextInput::make('products_id')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
