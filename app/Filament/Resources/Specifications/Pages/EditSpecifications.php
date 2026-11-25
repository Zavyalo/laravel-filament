<?php

namespace App\Filament\Resources\Specifications\Pages;

use App\Filament\Resources\Specifications\SpecificationsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSpecifications extends EditRecord
{
    protected static string $resource = SpecificationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
