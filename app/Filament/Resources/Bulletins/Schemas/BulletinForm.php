<?php

namespace App\Filament\Resources\Bulletins\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BulletinForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->placeholder('Buletin Meteorologi')
                ->required()
                ->maxLength(255),

            TextInput::make('edition')
                ->label('Edisi')
                ->placeholder('Edisi IV - April 2026')
                ->maxLength(255),

            Textarea::make('description')
                ->label('Deskripsi singkat')
                ->columnSpanFull(),

            // Disk 'public' supaya bisa ditampilkan/diunduh pengunjung (butuh `php artisan storage:link`).
            FileUpload::make('cover_image')
                ->label('Gambar sampul')
                ->image()
                ->disk('public')
                ->directory('bulletin-covers')
                ->visibility('public')
                ->maxSize(4096),

            FileUpload::make('file')
                ->label('File buletin (PDF)')
                ->disk('public')
                ->directory('bulletins')
                ->visibility('public')
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize(20480)
                ->required(),
        ]);
    }
}
