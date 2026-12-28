<x-ppdb-layout>
    <div class="max-w-4xl mx-auto">
    <h1 class="text-headline-lg text-on-surface tracking-tight">Alur PPDB</h1>
    <p class="mt-1 text-on-surface-variant text-[15px]">Empat tahap dari pendaftaran sampai masuk sekolah.</p>

    <ol class="mt-6 grid md:grid-cols-2 gap-4">
        @foreach ([['edit_square', 'Formulir Terkirim', 'Isi data anak, orang tua, dan unggah berkas. Simpan nomor registrasi.'], ['fact_check', 'Diverifikasi Operator', 'Panitia memeriksa KK, akta, dan domisili (1–2 hari kerja).'], ['campaign', 'Pengumuman Hasil', 'Lolos, cadangan, atau ditolak berdasar usia lalu jarak dalam kuota jalur.'], ['school', 'Daftar Ulang', 'Bawa berkas asli ke sekretariat bagi yang dinyatakan lolos.']] as [$ikon, $judul, $isi])
            <li class="ui-card flex gap-4 rounded-xl bg-surface-container-lowest p-5 shadow-sm">
                <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-[22px]">{{ $ikon }}</span>
                </span>
                <div>
                    <p class="font-bold text-on-surface text-[15px]">{{ $judul }}</p>
                    <p class="mt-1 text-[13px] text-on-surface-variant">{{ $isi }}</p>
                </div>
            </li>
        @endforeach
    </ol>
    </div>
</x-ppdb-layout>
