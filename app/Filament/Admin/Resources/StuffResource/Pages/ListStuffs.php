<?php

namespace App\Filament\Admin\Resources\StuffResource\Pages;

use App\Filament\Admin\Resources\StuffResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStuffs extends ListRecords
{
    protected static string $resource = StuffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
