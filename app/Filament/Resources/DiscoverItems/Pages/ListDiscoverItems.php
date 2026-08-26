<?php

namespace App\Filament\Resources\DiscoverItems\Pages;

use App\Filament\Resources\DiscoverItems\DiscoverItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDiscoverItems extends ListRecords
{
    protected static string $resource = DiscoverItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
