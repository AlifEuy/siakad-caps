<x-ppdb-layout>
    <div class="max-w-3xl mx-auto">
    <div class="text-center">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-[11px] font-bold tracking-wide">
            T.A. {{ $periode->tahunAjaran->nama }} &middot; {{ $periode->nama }}
        </span>
        <h1 class="mt-3 text-headline-lg text-on-surface tracking-tight">Penerimaan Peserta Didik Baru</h1>
        <p class="mt-1 text-on-surface-variant text-[15px]">{{ $pengaturan->nama_sekolah ?: 'SD Negeri' }} — tanpa tes akademik, seleksi usia dan domisili</p>
    </div>

    @if ($periode)
        <div class="mt-6 rounded-xl bg-surface-container-lowest p-5 shadow">
            <div class="flex items-center justify-between text-[13px]">
                <span class="text-on-surface-variant">Status Ketersediaan</span>
                <span class="font-bold text-primary">Sisa {{ $periode->kuota - $terisi }} Kursi</span>
            </div>
            <div class="mt-2 h-2 rounded-full bg-surface-container overflow-hidden">
                <div class="h-full bg-primary-container rounded-full" style="width: {{ $periode->kuota > 0 ? round($terisi / $periode->kuota * 100) : 0 }}%;"></div>
            </div>
            <div class="mt-2 flex items-center justify-between text-[12px] text-on-surface-variant">
                <span>{{ $terisi }} terisi / {{ $periode->kuota }} kuota</span>
                <span>Tutup: {{ $periode->tanggal_selesai->locale('id')->isoFormat('D MMM YYYY') }}</span>
            </div>
        </div>

        <a href="{{ route('ppdb.daftar') }}" class="mt-6 flex items-center justify-center gap-2 w-full sm:max-w-md sm:mx-auto py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20">Daftar Sekarang</a>
    @else
        <div class="mt-6 rounded-xl bg-surface-container-lowest p-6 shadow text-center">
            <p class="font-semibold text-on-surface">Pendaftaran ditutup</p>
            <p class="mt-1 text-[13px] text-on-surface-variant">Belum ada periode PPDB yang dibuka. Pantau pengumuman sekolah.</p>
        </div>
    @endif

    <div class="mt-6 grid grid-cols-3 gap-2 text-center sm:gap-3">
        @foreach ([['Zonasi', $periode?->kuota_zonasi ?? 0], ['Afirmasi', $periode?->kuota_afirmasi ?? 0], ['Pindah', $periode?->kuota_pindah ?? 0]] as [$jalur, $kuota])
            <div class="min-w-0 rounded-xl bg-surface-container-lowest p-3 shadow-sm sm:p-4">
                <p class="text-[10px] leading-tight text-on-surface-variant sm:text-[12px]">{{ $jalur }}</p>
                <p class="text-[18px] font-bold text-on-surface sm:text-[20px]">{{ $kuota }}</p>
            </div>
        @endforeach
    </div>
    </div>
</x-ppdb-layout>
