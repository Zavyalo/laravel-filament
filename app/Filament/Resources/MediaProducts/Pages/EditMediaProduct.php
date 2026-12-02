<?php

namespace App\Filament\Resources\MediaProducts\Pages;

use App\Filament\Resources\MediaProducts\MediaProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMediaProduct extends EditRecord
{
    protected static string $resource = MediaProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
