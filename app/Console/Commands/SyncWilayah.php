<?php

namespace App\Console\Commands;

use App\Models\Wilayah;
use App\Services\BmkgService;
use Illuminate\Console\Command;
use Throwable;

class SyncWilayah extends Command
{
    protected $signature = 'bmkg:sync-wilayah';

    protected $description = 'Ambil daftar desa/kelurahan Pulau Sumba dari API wilayah BMKG dan simpan ke tabel wilayah';

    public function handle(BmkgService $bmkg): int
    {
        $kabupatenDipilih = config('services.bmkg.wilayah_adm2');
        $total = 0;

        try {
            foreach ($kabupatenDipilih as $adm2) {
                $kecamatanList = $bmkg->daftarWilayah(['adm2' => $adm2]);
                $jumlahDesa = 0;

                foreach ($kecamatanList as $kecamatan) {
                    $baris = collect($bmkg->daftarWilayah(['adm3' => $kecamatan['adm3']]))
                        ->filter(fn ($d) => ! empty($d['adm4']))
                        ->map(fn ($d) => [
                            'adm4' => $d['adm4'],
                            'adm3' => $d['adm3'],
                            'adm2' => $d['adm2'],
                            'kabupaten' => $d['kotkab'],
                            'kecamatan' => $d['kecamatan'],
                            'desa' => $d['desa'],
                            'lat' => $d['lat'],
                            'lon' => $d['lon'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ])
                        ->values()
                        ->all();

                    Wilayah::upsert($baris, ['adm4'], ['adm3', 'adm2', 'kabupaten', 'kecamatan', 'desa', 'lat', 'lon', 'updated_at']);
                    $jumlahDesa += count($baris);
                }

                $nama = $kecamatanList[0]['kotkab'] ?? $adm2;
                $this->info("{$nama}: ".count($kecamatanList)." kecamatan, {$jumlahDesa} desa");
                $total += $jumlahDesa;
            }
        } catch (Throwable $e) {
            $this->error('Gagal mengambil data wilayah dari BMKG: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info("Selesai: {$total} desa/kelurahan tersimpan.");

        return self::SUCCESS;
    }
}
