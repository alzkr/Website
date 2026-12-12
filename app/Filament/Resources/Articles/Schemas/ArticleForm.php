<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    // Slug diisi otomatis dari judul, selama slug belum diubah manual.
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                        if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),

                TextInput::make('slug')
                    ->label('Alamat (slug)')
                    ->helperText('Bagian alamat halaman: /berita/slug. Terisi otomatis dari judul.')
                    ->required()
                    ->maxLength(255)
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->dehydrateStateUsing(fn (?string $state) => Str::slug((string) $state)),

                RichEditor::make('content')
                    ->label('Isi berita')
                    ->required()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('articles/lampiran')
                    ->fileAttachmentsVisibility('public')
                    ->columnSpanFull(),

                FileUpload::make('image')
                    ->label('Gambar utama')
                    ->image()
                    ->disk('public')
                    ->directory('articles')
                    ->visibility('public')
                    ->maxSize(4096),
            ]);
    }
}
