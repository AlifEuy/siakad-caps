

import jQuery from 'jquery';

window.$ = window.jQuery = jQuery;

import 'datatables.net-dt';
import '../css/datatables.css';

window.initTabelData = function (selector, teksKosong) {
    var table = document.querySelector(selector);
    if (!table) return;

    if ($.fn.DataTable.isDataTable(selector)) {
        $(selector).DataTable().destroy();
    }

    $(selector).DataTable({
        dom: "<'flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-4'<'w-full sm:w-72'f><'flex items-center gap-4'l>>" +
             "<'overflow-x-auto't>" +
             "<'flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-surface-variant'i p>",
        language: {
            emptyTable: teksKosong || 'Belum ada data.',
            zeroRecords: 'Tidak ada data yang cocok dengan pencarian.',
            info: 'Menampilkan _START_ hingga _END_ dari _TOTAL_ data',
            infoEmpty: 'Belum ada data',
            infoFiltered: '(difilter dari _MAX_ total entri)',
            lengthMenu: 'Tampilkan _MENU_ entri',
            search: '',
            searchPlaceholder: 'Cari...',
            paginate: { first: 'Pertama', last: 'Terakhir', next: '›', previous: '‹' }
        }
    });
};

import Alpine from 'alpinejs';

import ApexCharts from 'apexcharts';

window.Alpine = Alpine;
window.ApexCharts = ApexCharts;

Alpine.start();

var SPINNER = '<svg class="animate-spin h-5 w-5 mr-2 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';

function kunciTombol(form) {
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

        function tutup(hasil) {
            latar.classList.add('opacity-0');
            kartu.classList.add('opacity-0', 'scale-95');
            setTimeout(function () {
                akar.classList.add('hidden');
                akar.classList.remove('flex');
                selesai(hasil);
            }, 180);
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
        setTimeout(function () { ya.focus(); }, 60);
    });
};

document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!(form instanceof HTMLFormElement)) return;

    if (form.dataset.mengirim === 'ya') {
        e.preventDefault();
        return;
    }

    if (form.hasAttribute('data-konfirmasi') && form.dataset.terkonfirmasi !== 'ya') {
        e.preventDefault();
        window.konfirmasiAksi({
            judul: form.dataset.judul || 'Yakin?',
            pesan: form.getAttribute('data-konfirmasi'),
            ya: form.dataset.ya || 'Ya, Lanjutkan',
            varian: form.dataset.varian || 'bahaya',
        }).then(function (setuju) {
            if (!setuju) return;
            form.dataset.terkonfirmasi = 'ya';
            form.requestSubmit();
        });
        return;
    }

    form.dataset.mengirim = 'ya';
    kunciTombol(form);
}, true);
