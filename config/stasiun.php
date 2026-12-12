<?php

/*
 * Identitas dan kontak stasiun, ditampilkan di halaman Tentang Kami dan footer.
 * Nilai bawaan di bawah bisa ditimpa lewat .env (STASIUN_*).
 */
return [
    'nama' => env('STASIUN_NAMA', 'Stasiun Meteorologi Kelas II Umbu Mehang Kunda'),
    'alamat' => env('STASIUN_ALAMAT', 'Jl. Adi Sucipto No. 3, Mau Hau, Kec. Kambera, Kab. Sumba Timur, Nusa Tenggara Timur'),
    'telepon' => env('STASIUN_TELEPON', '+62 813-5316-0065'),
    'email' => env('STASIUN_EMAIL', 'stamet.sumbatimur@bmkg.go.id'),
    'jam_layanan' => env('STASIUN_JAM_LAYANAN', '08.00 - 16.00 WITA'),
];
