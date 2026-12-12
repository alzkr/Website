/**
 * Pilihan lokasi cuaca di beranda (komponen x-beranda.pilih-lokasi).
 *
 * - Kabupaten menyaring kecamatan, kecamatan menyaring desa.
 * - Memilih desa langsung memuat ulang beranda dengan ?wilayah=<adm4>.
 * - Tombol "Pakai lokasi saya" mengirim koordinat browser ke /lokasi/terdekat.
 */
export function initPilihLokasi(form) {
    const kabupaten = form.querySelector('[data-kabupaten]');
    const kecamatan = form.querySelector('[data-kecamatan]');
    const desa = form.querySelector('[data-desa]');

    // Simpan semua opsi asli, lalu isi ulang sesuai pilihan di atasnya.
    const semuaKecamatan = [...kecamatan.options].map((o) => o.cloneNode(true));
    const semuaDesa = [...desa.querySelectorAll('option')].map((o) => o.cloneNode(true));

    const isi = (select, opsi, dipilih) => {
        select.replaceChildren(...opsi.map((o) => o.cloneNode(true)));
        if (dipilih && opsi.some((o) => o.value === dipilih)) {
            select.value = dipilih;
        }
    };

    const isiKecamatan = (dipilih) =>
        isi(kecamatan, semuaKecamatan.filter((o) => o.dataset.adm2 === kabupaten.value), dipilih);
    const isiDesa = (dipilih) =>
        isi(desa, semuaDesa.filter((o) => o.dataset.adm3 === kecamatan.value), dipilih);

    const desaAwal = desa.value;
    kabupaten.hidden = false;
    kecamatan.hidden = false;
    isiKecamatan(kecamatan.value);
    isiDesa(desaAwal);

    // Ganti kabupaten/kecamatan: perbarui daftar di bawahnya dan langsung tampilkan desa pertama.
    kabupaten.addEventListener('change', () => {
        isiKecamatan();
        isiDesa();
        form.submit();
    });
    kecamatan.addEventListener('change', () => {
        isiDesa();
        form.submit();
    });
    desa.addEventListener('change', () => form.submit());

    // Tombol lokasi saya (hanya muncul bila browser mendukung geolokasi).
    const tombol = form.querySelector('[data-lokasi-saya]');
    const pesanError = form.querySelector('[data-lokasi-error]');

    if (!tombol || !('geolocation' in navigator)) {
        return;
    }

    tombol.hidden = false;
    tombol.addEventListener('click', () => {
        const label = tombol.querySelector('[data-label]');
        label.textContent = 'Mencari lokasi...';
        tombol.disabled = true;

        navigator.geolocation.getCurrentPosition(
            ({ coords }) => {
                const url = new URL(tombol.dataset.url, window.location.origin);
                url.searchParams.set('lat', coords.latitude.toFixed(4));
                url.searchParams.set('lon', coords.longitude.toFixed(4));
                window.location.href = url.toString();
            },
            (error) => {
                label.textContent = 'Pakai lokasi saya';
                tombol.disabled = false;
                pesanError.hidden = false;
                pesanError.textContent =
                    error.code === error.PERMISSION_DENIED
                        ? 'Izin lokasi ditolak. Silakan pilih desa secara manual.'
                        : 'Lokasi tidak dapat ditemukan. Silakan pilih desa secara manual.';
            },
            { enableHighAccuracy: false, timeout: 10000, maximumAge: 600000 },
        );
    });
}
