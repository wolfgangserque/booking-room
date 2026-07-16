<?php

namespace App\Filament\Resources\Departemens\Pages;

use App\Filament\Resources\Departemens\DepartemenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDepartemens extends ManageRecords
{
    protected static string $resource = DepartemenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
