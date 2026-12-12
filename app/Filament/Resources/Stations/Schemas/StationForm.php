<?php

namespace App\Filament\Resources\Stations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama pos/stasiun')
                    ->required(),
                TextInput::make('latitude')
                    ->label('Lintang (latitude)')
                    ->required()
                    ->numeric(),
                TextInput::make('longitude')
                    ->label('Bujur (longitude)')
                    ->required()
                    ->numeric(),
                TextInput::make('temperature')
                    ->label('Suhu (°C)')
                    ->numeric(),
                TextInput::make('rainfall')
                    ->label('Curah hujan'),
            ]);
    }
}
