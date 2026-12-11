<?php

namespace App\Filament\Resources\Bulletins\Schemas;

// Kita impor komponennya satu per satu di sini agar lebih bersih
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class BulletinForm
{
    public static function configure(Schema $schema): Schema
    {
        // Perhatikan bagian ->schema([ di bawah ini yang menyambungkan semuanya
        return $schema->schema([
            
            TextInput::make('title')
                ->required()
                ->maxLength(255),
            
            TextInput::make('edition')
                ->maxLength(255)
                ->default(null),
            
            Textarea::make('description')
                ->columnSpanFull(),
            
            FileUpload::make('cover_image')
                ->label('Gambar Sampul (Cover)')
                ->image() // Memastikan hanya file gambar yang bisa diunggah
                ->directory('bulletin-covers'),
            
            // Kolom FileUpload yang sudah disesuaikan
            FileUpload::make('file')
                ->label('Unggah File Buletin (PDF)')
                ->directory('bulletins')
                ->acceptedFileTypes(['application/pdf'])
                ->required(),
                
        ]); // Penutup array dan fungsi
    }
}