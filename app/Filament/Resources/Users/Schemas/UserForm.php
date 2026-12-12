<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            // Saat mengubah akun, kosongkan bila kata sandi tidak ingin diganti.
            TextInput::make('password')
                ->label('Kata sandi')
                ->password()
                ->revealable()
                ->minLength(8)
                ->confirmed()
                ->required(fn ($livewire) => $livewire instanceof CreateRecord)
                ->dehydrated(fn (?string $state) => filled($state))
                ->helperText(fn ($livewire) => $livewire instanceof CreateRecord
                    ? 'Minimal 8 karakter.'
                    : 'Kosongkan bila tidak ingin mengganti kata sandi.'),

            TextInput::make('password_confirmation')
                ->label('Ulangi kata sandi')
                ->password()
                ->revealable()
                ->required(fn ($livewire) => $livewire instanceof CreateRecord)
                ->dehydrated(false),
        ]);
    }
}
