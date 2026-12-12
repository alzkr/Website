<?php

namespace App\Console\Commands;

use App\Services\BmkgService;
use Illuminate\Console\Command;

/**
 * Mengisi ulang cache data BMKG supaya pengunjung tidak perlu menunggu API.
 * Dijadwalkan di routes/console.php: tiap 10 menit, dan dengan --prakiraan tiap jam.
 */
class PerbaruiDataBmkg extends Command
{
    protected $signature = 'bmkg:perbarui-data {--prakiraan : Perbarui juga prakiraan cuaca lokasi bawaan}';

    protected $description = 'Ambil ulang peringatan dini, cuaca bandara, dan cuaca terkini lokasi bawaan dari API BMKG';

    public function handle(BmkgService $bmkg): int
    {
        $peringatan = $bmkg->peringatanDini(segarkan: true);
        $this->line('Peringatan dini Sumba: '.($peringatan === null ? 'GAGAL' : count($peringatan).' aktif'));

        foreach (array_keys(config('services.bmkg.bandara')) as $icao) {
            $data = $bmkg->cuacaBandara($icao, segarkan: true);
            $this->line("Cuaca bandara {$icao}: ".($data ? 'OK' : 'GAGAL'));
        }

        $cuaca = $bmkg->presentWeather(segarkan: true);
        $this->line('Cuaca terkini lokasi bawaan: '.($cuaca['kondisi'] ?? '-'));

        if ($this->option('prakiraan')) {
            $prakiraan = $bmkg->prakiraan(segarkan: true);
            $this->line('Prakiraan lokasi bawaan: '.($prakiraan ? 'OK' : 'GAGAL'));
        }

        return self::SUCCESS;
    }
}
