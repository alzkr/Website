# Website BMKG Sumba

Website stasiun BMKG di Pulau Sumba, Nusa Tenggara Timur. Halaman publik menampilkan cuaca terkini dari API BMKG (bisa dipilih per desa di 4 kabupaten Sumba), berita, dan buletin. Konten dikelola lewat panel admin di `/admin`.

**Teknologi:** Laravel 13 (PHP 8.3), Filament 5 (panel admin), PostgreSQL, Blade, Tailwind CSS 4 + Vite.

---

## Menjalankan di komputer sendiri

Panduan ini ditulis untuk Windows. Untuk macOS/Linux langkahnya sama, hanya cara memasang programnya yang berbeda.

### 1. Program yang perlu dipasang

| Program | Versi | Catatan |
|---|---|---|
| PHP | 8.3 atau lebih baru | Ekstensi yang harus aktif: `intl`, `mbstring`, `fileinfo`, `gd`, `zip`, `curl`, `openssl`, `pdo_pgsql` (atau `pdo_sqlite`) |
| Composer | 2.x | https://getcomposer.org |
| Node.js | 20 atau lebih baru (disertai npm) | https://nodejs.org |
| PostgreSQL | 14 atau lebih baru | Opsional, lihat langkah 4 untuk alternatif SQLite |
| Git | terbaru | https://git-scm.com |

Cara paling mudah di Windows adalah memakai **[Laragon](https://laragon.org)**, yang sudah berisi PHP, Composer, Node.js, dan PostgreSQL dengan ekstensi yang sesuai.

Cek apakah semuanya sudah terpasang dengan membuka terminal (PowerShell) lalu menjalankan:

```powershell
php -v
composer -V
node -v
npm -v
```

### 2. Ambil kode dari GitHub

```powershell
git clone https://github.com/alzkr/Website.git web_sumba
cd web_sumba
```

### 3. Pasang dependensi

```powershell
composer install
npm install
```

### 4. Siapkan file pengaturan `.env`

Salin file contoh, lalu buat kunci aplikasi:

```powershell
copy .env.example .env
php artisan key:generate
```

Buka file `.env` dengan editor teks, lalu sesuaikan bagian berikut.

**a. API key BMKG.** Tanpa key ini, kotak cuaca akan menampilkan "API Bermasalah". Key tidak disimpan di GitHub demi keamanan. Minta key langsung ke Zikri (pengelola proyek), lalu isi secara manual:

```env
BMKG_API_KEY=isi_key_dari_zikri
```

Key ini milik pribadi pengelola proyek: simpan hanya di `.env` di komputer Anda, jangan dibagikan ulang, jangan ditulis di kode, dan jangan di-commit.

**b. Database.** Pilih salah satu:

- **PostgreSQL (disarankan, sama seperti versi asli).** Buat database kosong bernama `web_sumba` (misalnya lewat pgAdmin atau HeidiSQL), lalu isi kata sandi PostgreSQL Anda:

  ```env
  DB_CONNECTION=pgsql
  DB_HOST=127.0.0.1
  DB_PORT=5432
  DB_DATABASE=web_sumba
  DB_USERNAME=postgres
  DB_PASSWORD=kata_sandi_postgres_anda
  ```

- **SQLite (paling cepat untuk sekadar mencoba, tanpa memasang PostgreSQL).** Ubah menjadi seperti ini (baris `DB_HOST` sampai `DB_PASSWORD` diberi tanda `#`):

  ```env
  DB_CONNECTION=sqlite
  # DB_HOST=127.0.0.1
  # DB_PORT=5432
  # DB_DATABASE=web_sumba
  # DB_USERNAME=postgres
  # DB_PASSWORD=
  ```

  File database `database/database.sqlite` akan dibuat otomatis pada langkah berikutnya (jawab `yes` bila ditanya).

**c. Identitas stasiun (opsional).** Nama resmi, alamat, telepon, email, dan jam layanan stasiun sudah tersimpan di `config/stasiun.php`. Isi `STASIUN_NAMA`, `STASIUN_ALAMAT`, `STASIUN_TELEPON`, `STASIUN_EMAIL`, atau `STASIUN_JAM_LAYANAN` di `.env` hanya bila ingin menggantinya.

### 5. Buat tabel dan isi data wilayah

```powershell
php artisan migrate
php artisan bmkg:sync-wilayah
php artisan storage:link
```

- `migrate` membuat semua tabel database.
- `bmkg:sync-wilayah` mengambil daftar 470 desa/kelurahan di Sumba dari API BMKG (sekitar 30 detik, butuh internet dan `BMKG_API_KEY`). Daftar ini dipakai untuk pilihan lokasi cuaca di beranda.
- `storage:link` supaya gambar berita dan cover buletin yang diunggah lewat admin bisa tampil.

### 6. Bangun tampilan (CSS/JS)

```powershell
npm run build
```

Ulangi perintah ini setiap kali ada perubahan pada file tampilan (`resources/views`, `resources/css`, `resources/js`). Saat sedang mengubah tampilan, bisa juga pakai `npm run dev` di terminal terpisah agar perubahan langsung terlihat.

### 7. Buat akun admin

```powershell
php artisan make:filament-user
```

Isi nama, email, dan kata sandi. Akun ini dipakai untuk masuk ke panel admin.

Akun berikutnya (misalnya petugas yang mengunggah berita dan buletin) dibuat dari panel admin, di menu **Pengguna**. Tidak ada pendaftaran publik, dan semua akun punya hak yang sama. Akun yang sedang dipakai tidak bisa menghapus dirinya sendiri.

## Mengunggah buletin

Buletin bisa berupa flipbook Heyzine, file PDF, atau keduanya (minimal salah satu):

- **Heyzine:** di Heyzine buka flipbook, pilih *Share* > *Web / Embed*, lalu salin tautan (`https://heyzine.com/flip-book/....html`) atau seluruh kode embed `<iframe>`. Tempel ke kolom "Tautan flipbook Heyzine". Pengunjung akan melihat preview flipbook di halaman buletin. Hanya tautan dari heyzine.com yang diterima.
- **PDF:** bila diunggah, pengunjung juga mendapat tombol "Unduh PDF".

### 8. Jalankan website

```powershell
php artisan serve
```

Buka di browser:

- Beranda: http://localhost:8000
- Panel admin: http://localhost:8000/admin

Tekan `Ctrl + C` di terminal untuk menghentikan server.

### 9. (Opsional) Jalankan pembaruan data otomatis

Website mengambil data BMKG lalu menyimpannya sementara (cache). Agar data selalu segar tanpa menunggu pengunjung, buka terminal kedua dan jalankan:

```powershell
php artisan schedule:work
```

Jadwalnya:

- Setiap 10 menit: peringatan dini, cuaca bandara (WATU dan WATK), dan cuaca terkini lokasi bawaan.
- Setiap jam: prakiraan cuaca lokasi bawaan.
- Setiap bulan: daftar desa/kelurahan.

Pembaruan juga bisa dijalankan sekali secara manual dengan `php artisan bmkg:perbarui-data --prakiraan`. Di server, cukup pasang satu cron `* * * * * cd /lokasi/web_sumba && php artisan schedule:run >> /dev/null 2>&1`.

Tanpa langkah ini website tetap berjalan; data hanya diambil saat ada pengunjung.

---

## Ringkasan perintah (untuk yang sudah terbiasa)

```powershell
git clone https://github.com/alzkr/Website.git web_sumba
cd web_sumba
composer install
npm install
copy .env.example .env
php artisan key:generate
# edit .env: isi BMKG_API_KEY dan pengaturan database
php artisan migrate
php artisan bmkg:sync-wilayah
php artisan storage:link
npm run build
php artisan make:filament-user
php artisan serve
```

## Masalah yang sering muncul

| Gejala | Penyebab dan solusi |
|---|---|
| Kotak cuaca menampilkan "API Bermasalah" | `BMKG_API_KEY` di `.env` kosong atau salah. Setelah diubah, jalankan `php artisan config:clear`. |
| `cURL error 60: SSL certificate problem` | PHP belum punya daftar sertifikat. Unduh `cacert.pem` dari https://curl.se/docs/caextract.html, lalu di `php.ini` isi `curl.cainfo` dan `openssl.cafile` dengan lokasi file tersebut. Jangan mematikan verifikasi SSL. Laragon sudah mengatur ini. |
| `could not find driver` saat `migrate` | Ekstensi `pdo_pgsql` (atau `pdo_sqlite`) belum aktif di `php.ini`. |
| Composer gagal karena `ext-intl` / `ext-zip` | Aktifkan ekstensi tersebut di `php.ini`, lalu ulangi `composer install`. |
| Halaman tampil tanpa gaya (polos) atau error `Vite manifest not found` | Belum menjalankan `npm run build`. |
| Pilihan lokasi (Kabupaten/Kecamatan/Desa) tidak muncul | Tabel wilayah masih kosong. Jalankan `php artisan bmkg:sync-wilayah`. |
| Tombol "Pakai lokasi saya" tidak muncul / ditolak | Browser hanya mengizinkan akses lokasi di `localhost` atau situs HTTPS, dan pengunjung harus mengizinkannya. |
| Gambar berita tidak tampil | Jalankan `php artisan storage:link`. |

## Menjalankan tes

```powershell
php artisan test
```

Tes memakai database SQLite sementara di memori dan tidak memanggil API BMKG yang asli, jadi aman dijalankan kapan saja.

## Struktur singkat

| Lokasi | Isi |
|---|---|
| `routes/web.php` | Daftar halaman: beranda, `/berita`, `/berita/{slug}`, `/buletin`, `/buletin/{id}`, `/tentang-kami`, `/lokasi/terdekat` |
| `app/Http/Controllers/` | `HomeController` (beranda), `ArticleController` (berita), `BulletinController` (buletin), `LokasiController` (tombol lokasi saya) |
| `app/Services/BmkgService.php` | Semua pemanggilan API BMKG: cuaca terkini, prakiraan, cuaca bandara, peringatan dini (nowcasting). Kecepatan angin dari API (km/jam) diubah ke knot. |
| `app/Console/Commands/SyncWilayah.php` | Perintah `bmkg:sync-wilayah` |
| `app/Console/Commands/PerbaruiDataBmkg.php` | Perintah `bmkg:perbarui-data` (pembaruan data terjadwal) |
| `routes/console.php` | Jadwal perintah otomatis |
| `app/Filament/Resources/` | Panel admin: Artikel, Buletin, Stasiun, Pengguna |
| `resources/views/welcome.blade.php` | Halaman beranda |
| `resources/views/berita/`, `buletin/`, `tentang.blade.php` | Halaman berita, buletin, dan Tentang Kami |
| `config/stasiun.php` | Identitas dan kontak stasiun, dibaca dari `.env` |
| `resources/views/components/` | Komponen tampilan (`beranda/*`, `layout/*`) |
| `config/services.php` (bagian `bmkg`) | Pengaturan API BMKG (kunci, lokasi bawaan, daftar bandara, kata kunci wilayah peringatan dini), dibaca dari `.env` |

## Catatan keamanan

- Jangan pernah meng-commit file `.env` (sudah diabaikan oleh `.gitignore`), karena berisi API key dan kata sandi database.
- Untuk server produksi, set `APP_ENV=production` dan `APP_DEBUG=false`.
