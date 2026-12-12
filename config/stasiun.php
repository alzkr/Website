<?php

/*
 * Identitas dan kontak stasiun, ditampilkan di halaman Tentang Kami dan footer.
 * Isi lewat .env. Baris yang kosong tidak ditampilkan.
 */
return [
    'nama' => env('STASIUN_NAMA', 'BMKG Sumba'),
    'alamat' => env('STASIUN_ALAMAT'),
    'telepon' => env('STASIUN_TELEPON'),
    'email' => env('STASIUN_EMAIL'),
    'jam_layanan' => env('STASIUN_JAM_LAYANAN'),
];
