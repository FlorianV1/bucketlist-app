<?php

namespace App\Filament\Resources\BucketItems;

use App\Filament\Resources\BucketItems\Pages\CreateBucketItem;
use App\Filament\Resources\BucketItems\Pages\EditBucketItem;
use App\Filament\Resources\BucketItems\Pages\ListBucketItems;
use App\Filament\Resources\BucketItems\Schemas\BucketItemForm;
use App\Filament\Resources\BucketItems\Tables\BucketItemsTable;
use App\Models\BucketItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BucketItemResource extends Resource
{
    protected static ?string $model = BucketItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return BucketItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BucketItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBucketItems::route('/'),
            'create' => CreateBucketItem::route('/create'),
            'edit' => EditBucketItem::route('/{record}/edit'),
        ];
    }
}
