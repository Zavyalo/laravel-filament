<?php

namespace App\Filament\Resources\Cases\Pages;

use App\Filament\Resources\Cases\CasesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCases extends EditRecord
{
    protected static string $resource = CasesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
