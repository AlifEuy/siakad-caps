

import Alpine from 'alpinejs';
import '../css/ui.css';
import '../css/ui-future.css';
import './ui.js';
import { lockMotionForm } from './ui-motion';

import { preparePageAssets } from './ui-assets';
import { pageSignal, runPageCallbacks } from './ui-page';
import { startDashboardNavigation } from './ui-navigation';

window.Alpine = Alpine;


Alpine.start();

var SPINNER = '<svg class="animate-spin h-5 w-5 mr-2 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';

function kunciTombol(form) {
    if (lockMotionForm(form)) return;
    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (el) {
        if (el.disabled) return;
        el.disabled = true;
        el.classList.add('opacity-70', 'pointer-events-none');
        el.insertAdjacentHTML('afterbegin', SPINNER);
    });
}

var VARIAN_MODAL = {
    bahaya: { tombol: 'bg-error text-on-error hover:bg-error-container hover:text-on-error-container', ikon: 'warning', bungkus: 'bg-error-container text-error' },
    utama: { tombol: 'bg-primary-container text-on-primary hover:bg-primary', ikon: 'campaign', bungkus: 'bg-primary-fixed text-primary' },
    hijau: { tombol: 'bg-green-600 text-white hover:bg-green-700', ikon: 'check_circle', bungkus: 'bg-green-100 text-green-700' },
};

window.konfirmasiAksi = function (opsi) {
    return new Promise(function (selesai) {
        var latar = document.getElementById('modal-latar');
        var kartu = document.getElementById('modal-kartu');
        var bungkus = document.getElementById('modal-bungkus-ikon');
        var ikon = document.getElementById('modal-ikon');
        var judul = document.getElementById('modal-judul');
        var pesan = document.getElementById('modal-pesan');
        var ya = document.getElementById('modal-ya');
        var batal = document.getElementById('modal-batal');
        var akar = document.getElementById('modal-konfirmasi');

        if (!akar) {
            selesai(window.confirm(opsi.pesan || 'Yakin?'));
            return;
        }

        var gaya = VARIAN_MODAL[opsi.varian] || VARIAN_MODAL.bahaya;
        bungkus.className = 'mx-auto w-14 h-14 rounded-full flex items-center justify-center ' + gaya.bungkus;
        ikon.textContent = gaya.ikon;
        judul.textContent = opsi.judul || 'Yakin?';
        pesan.textContent = opsi.pesan || '';
        ya.textContent = opsi.ya || 'Ya, Lanjutkan';
        ya.className = 'flex-1 py-2.5 rounded-full font-semibold text-sm shadow transition-colors ' + gaya.tombol;

        var menutup = false;
        function tutup(hasil) {
            if (menutup) return;
            menutup = true;
            document.removeEventListener('keydown', tombolEscape);
            latar.classList.add('opacity-0');
            kartu.classList.add('opacity-0', 'scale-95');
            setTimeout(function () {
                akar.classList.add('hidden');
                akar.classList.remove('flex');
                selesai(hasil);
            }, window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 340);
        }

        ya.onclick = function () { tutup(true); };
        batal.onclick = function () { tutup(false); };
        latar.onclick = function () { tutup(false); };

        function tombolEscape(e) {
            if (e.key === 'Escape') {
                document.removeEventListener('keydown', tombolEscape);
                tutup(false);
            }
        }
        document.addEventListener('keydown', tombolEscape);

        akar.classList.remove('hidden');
        akar.classList.add('flex');
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                latar.classList.remove('opacity-0');
                kartu.classList.remove('opacity-0', 'scale-95');
            });
        });
        setTimeout(function () { if (!menutup) batal.focus(); }, 60);
    });
};

document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-unduh')) return;

    if (form.dataset.mengirim === 'ya') {
        e.preventDefault();
        return;
    }

    if (form.dataset.confirming === 'ya') {
        e.preventDefault();
        return;
    }

    if (form.hasAttribute('data-konfirmasi') && form.dataset.terkonfirmasi !== 'ya') {
        e.preventDefault();
        form.dataset.confirming = 'ya';
        var submitter = e.submitter;
        window.konfirmasiAksi({
            judul: form.dataset.judul || 'Yakin?',
            pesan: form.getAttribute('data-konfirmasi'),
            ya: form.dataset.ya || 'Ya, Lanjutkan',
            varian: form.dataset.varian || 'bahaya',
        }).then(function (setuju) {
            delete form.dataset.confirming;
            if (!setuju) return;
            form.dataset.terkonfirmasi = 'ya';
            if (submitter) form.requestSubmit(submitter); else form.requestSubmit();
            if (form.dataset.mengirim !== 'ya') delete form.dataset.terkonfirmasi;
        });
        return;
    }

    form.dataset.mengirim = 'ya';
    kunciTombol(form);
}, true);

async function mountInitialPage() {
    startDashboardNavigation();
    const signal = pageSignal();
    const page = document.querySelector('.ui-content'); page?.setAttribute('aria-busy', 'true');
    try { await preparePageAssets(); if (!signal.aborted) await runPageCallbacks(signal); }
    catch (error) { console.error('Gagal memuat komponen halaman', error); }
    finally { if (!signal.aborted) page?.removeAttribute('aria-busy'); }
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mountInitialPage, { once: true });
else mountInitialPage();
