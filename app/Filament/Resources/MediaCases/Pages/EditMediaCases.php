<?php

namespace App\Filament\Resources\MediaCases\Pages;

use App\Filament\Resources\MediaCases\MediaCasesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMediaCases extends EditRecord
{
    protected static string $resource = MediaCasesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
