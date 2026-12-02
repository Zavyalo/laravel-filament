<?php

namespace App\Filament\Resources\MediaCases\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MediaCasesForm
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
                TextInput::make('cases_id')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
