<?php

namespace App\Filament\Resources\ProductSpecifications\Pages;

use App\Filament\Resources\ProductSpecifications\ProductSpecificationsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductSpecifications extends EditRecord
{
    protected static string $resource = ProductSpecificationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
