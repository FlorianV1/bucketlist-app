<?php

namespace App\Filament\Resources\DiscoverItems;

use App\Filament\Resources\DiscoverItems\Pages\CreateDiscoverItem;
use App\Filament\Resources\DiscoverItems\Pages\EditDiscoverItem;
use App\Filament\Resources\DiscoverItems\Pages\ListDiscoverItems;
use App\Filament\Resources\DiscoverItems\Schemas\DiscoverItemForm;
use App\Filament\Resources\DiscoverItems\Tables\DiscoverItemsTable;
use App\Models\DiscoverItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DiscoverItemResource extends Resource
{
    protected static ?string $model = DiscoverItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DiscoverItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DiscoverItemsTable::configure($table);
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
            'index' => ListDiscoverItems::route('/'),
            'create' => CreateDiscoverItem::route('/create'),
            'edit' => EditDiscoverItem::route('/{record}/edit'),
        ];
    }
}
