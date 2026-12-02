<?php

namespace App\Filament\Resources\MediaCases\Pages;

use App\Filament\Resources\MediaCases\MediaCasesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMediaCases extends ListRecords
{
    protected static string $resource = MediaCasesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
