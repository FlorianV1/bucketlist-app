<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Theme;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('username')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Leave empty to keep the current password.'),
                TextInput::make('bio')
                    ->maxLength(160),
                FileUpload::make('avatar_path')
                    ->label('Avatar')
                    ->image()
                    ->disk('public')
                    ->directory('avatars'),
                Select::make('theme')
                    ->options(Theme::class)
                    ->default('golden')
                    ->required(),
                Toggle::make('is_public')
                    ->required(),
                Toggle::make('is_admin')
                    ->required(),
            ]);
    }
}
