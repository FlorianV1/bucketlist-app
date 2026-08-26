<?php

namespace App\Filament\Resources\BucketItems\Pages;

use App\Filament\Resources\BucketItems\BucketItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBucketItems extends ListRecords
{
    protected static string $resource = BucketItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
