<?php

namespace App\Filament\Resources\DiscoverItems\Pages;

use App\Filament\Resources\DiscoverItems\DiscoverItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDiscoverItem extends EditRecord
{
    protected static string $resource = DiscoverItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
