/**
 * Tab sederhana: [data-tab-grup] berisi tombol [data-tab="x"] dan panel [data-tab-panel="x"].
 * Tanpa JavaScript semua panel tetap tampil berurutan.
 */
export function initTab(grup) {
    const daftar = grup.querySelector('[data-tab-daftar]');
    const tombol = [...grup.querySelectorAll('[data-tab]')];
    const panel = [...grup.querySelectorAll('[data-tab-panel]')];

    const pilih = (nama) => {
        tombol.forEach((t) => t.setAttribute('aria-selected', String(t.dataset.tab === nama)));
        panel.forEach((p) => {
            p.hidden = p.dataset.tabPanel !== nama;
            p.classList.remove('[&:not(:first-of-type)]:mt-8');
        });
    };

    if (daftar) daftar.hidden = false;
    tombol.forEach((t) => t.addEventListener('click', () => pilih(t.dataset.tab)));
    if (tombol[0]) pilih(tombol[0].dataset.tab);
}
