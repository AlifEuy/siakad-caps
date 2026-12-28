import jQuery from 'jquery';

window.$ = window.jQuery = jQuery;

import 'datatables.net-dt';
import '../css/datatables.css';

window.initTabelData = function (selector, teksKosong) {
    var table = document.querySelector(selector);
    if (!table) return;
    $.fn.dataTable.tables().forEach(function (old) { if (!old.isConnected) $(old).DataTable().destroy(true); });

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


window.destroySiakadTables = function () { $.fn.dataTable.tables().forEach(function (table) { $(table).DataTable().destroy(); }); };
