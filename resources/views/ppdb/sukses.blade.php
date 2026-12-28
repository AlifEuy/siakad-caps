<x-ppdb-layout>
    <div class="max-w-2xl mx-auto">
    <div class="text-center pt-4">
        <span class="mx-auto w-20 h-20 rounded-full bg-primary-fixed text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[40px]">verified</span>
        </span>
        <p class="mt-4 inline-block px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-bold tracking-wide">Pendaftaran Berhasil Terkirim!</p>
        <p class="mt-2 text-[13px] text-on-surface-variant">Berkas dan formulir telah masuk antrean verifikasi panitia.</p>
    </div>

    <div class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow text-center">
        <p class="text-[12px] font-bold tracking-wider text-on-surface-variant">NOMOR REGISTRASI PPDB</p>
        <p class="mt-2 text-[26px] font-bold text-primary tracking-wide">{{ $pendaftar->no_registrasi }}</p>
        <p class="mt-2 text-[12px] text-on-surface-variant">Simpan nomor ini untuk mengecek status seleksi.</p>
    </div>

    <div class="ui-card mt-4 rounded-xl bg-surface-container-lowest p-6 shadow">
        <p class="font-bold text-on-surface text-[15px]">Ringkasan Pendaftaran</p>
        <dl class="mt-3 space-y-2 text-[13px]">
            <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Nama Calon Siswa</dt><dd class="font-semibold text-on-surface text-right">{{ $pendaftar->nama }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Jalur</dt><dd class="font-semibold text-on-surface text-right">{{ ucfirst($pendaftar->jalur) }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Orang Tua</dt><dd class="font-semibold text-on-surface text-right">{{ $pendaftar->ortu_nama }}</dd></div>
        </dl>
    </div>

    <div class="mt-4 space-y-3">
        <a href="{{ route('ppdb.bukti', $pendaftar) }}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px]">Unduh Bukti Pendaftaran (PDF)</a>
        <a href="{{ route('ppdb.beranda') }}" class="ui-soft-card flex items-center justify-center w-full py-3 rounded-full bg-surface-container-low text-on-surface font-semibold text-[14px]">Kembali ke Beranda</a>
    </div>
    </div>
</x-ppdb-layout>
