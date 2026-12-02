<?php

namespace App\Filament\Resources\MediaProducts\Pages;

use App\Filament\Resources\MediaProducts\MediaProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMediaProducts extends ListRecords
{
    protected static string $resource = MediaProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
