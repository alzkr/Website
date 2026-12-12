<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Perbarui daftar desa Sumba dari BMKG sebulan sekali (butuh `php artisan schedule:work` / cron di server).
Schedule::command('bmkg:sync-wilayah')->monthly();

// Isi ulang cache data BMKG supaya pengunjung tidak menunggu API.
Schedule::command('bmkg:perbarui-data')->everyTenMinutes()->withoutOverlapping();
Schedule::command('bmkg:perbarui-data --prakiraan')->hourly()->withoutOverlapping();
