import { initPilihLokasi } from './pilih-lokasi';
import { initTab } from './tab';

document.querySelectorAll('[data-pilih-lokasi]').forEach(initPilihLokasi);
document.querySelectorAll('[data-tab-grup]').forEach(initTab);
