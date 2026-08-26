<?php

namespace App\Filament\Resources\BucketItems\Schemas;

use App\Enums\Category;
use App\Enums\ItemStatus;
use App\Enums\Visibility;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BucketItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Select::make('category')
                    ->options(Category::class)
                    ->default('travel')
                    ->required(),
                Select::make('status')
                    ->options(ItemStatus::class)
                    ->default('dreaming')
                    ->required(),
                Select::make('visibility')
                    ->options(Visibility::class)
                    ->default('private')
                    ->required(),
                FileUpload::make('cover_image')
                    ->image()
                    ->disk('public')
                    ->directory('covers'),
                TextInput::make('location'),
                DatePicker::make('target_date'),
                TextInput::make('budget_target')
                    ->numeric(),
                TextInput::make('budget_saved')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('note_to_self')
                    ->columnSpanFull(),
                DateTimePicker::make('completed_at'),
                TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
