<?php

namespace App\Filament\Resources\Cases\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CasesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('header')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                DatePicker::make('date')
                    ->required(),
                TextInput::make('img_url')
                    ->url()
                    ->required(),
                TextInput::make('published')
                    ->required(),
            ]);
    }
}
