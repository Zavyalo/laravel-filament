<?php

namespace App\Filament\Resources\Specifications\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpecificationsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
