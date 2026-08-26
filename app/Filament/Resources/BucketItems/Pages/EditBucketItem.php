<?php

namespace App\Filament\Resources\BucketItems\Pages;

use App\Filament\Resources\BucketItems\BucketItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBucketItem extends EditRecord
{
    protected static string $resource = BucketItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
