<?php

namespace App\Filament\Resources\Bulletins\Schemas;

use App\Models\Bulletin;
use Closure;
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

            Textarea::make('heyzine_url')
                ->label('Tautan flipbook Heyzine')
                ->placeholder('https://heyzine.com/flip-book/xxxxxxxx.html')
                ->helperText('Tempel tautan flipbook, atau kode embed dari Heyzine (Share > Web / Embed). Pengunjung akan melihat preview flipbook di website.')
                ->rows(2)
                ->columnSpanFull()
                ->requiredWithout('file')
                ->validationMessages(['required_without' => 'Isi tautan Heyzine atau unggah file PDF.'])
                ->rule(fn (): Closure => function (string $attribute, $value, Closure $fail) {
                    if (filled($value) && ! Bulletin::rapikanUrlHeyzine($value)) {
                        $fail('Gunakan tautan https dari heyzine.com.');
                    }
                })
                ->dehydrateStateUsing(fn (?string $state) => Bulletin::rapikanUrlHeyzine($state)),

            FileUpload::make('file')
                ->label('File buletin (PDF, opsional)')
                ->helperText('Bila diisi, pengunjung juga bisa mengunduh PDF.')
                ->disk('public')
                ->directory('bulletins')
                ->visibility('public')
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize(20480),
        ]);
    }
}
