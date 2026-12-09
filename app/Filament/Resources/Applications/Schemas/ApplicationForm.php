<?php

namespace App\Filament\Resources\Applications\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('phone')
                    ->required(),
                TextInput::make('comment')
                    ->required(),
                TextInput::make('from')
                    ->required(),
                TextInput::make('status_id')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
