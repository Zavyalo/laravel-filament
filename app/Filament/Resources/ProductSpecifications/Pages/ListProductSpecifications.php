<?php

namespace App\Filament\Resources\ProductSpecifications\Pages;

use App\Filament\Resources\ProductSpecifications\ProductSpecificationsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductSpecifications extends ListRecords
{
    protected static string $resource = ProductSpecificationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
