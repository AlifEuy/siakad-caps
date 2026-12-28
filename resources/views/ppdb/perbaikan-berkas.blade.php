<x-ppdb-layout>
    <div class="max-w-2xl mx-auto">
        <h1 class="text-headline-lg text-on-surface tracking-tight">Unggah Berkas Perbaikan</h1>
        <p class="mt-1 text-on-surface-variant text-[15px]">{{ $pendaftar->nama }} &middot; {{ $pendaftar->no_registrasi }}</p>

        <div class="mt-4 rounded-xl bg-error-container/60 text-on-error-container px-4 py-3 text-[13px]">
            Periksa catatan panitia pada tiap berkas, lalu unggah berkas pengganti yang jelas dan tidak buram.
        </div>

        <form method="post" action="{{ route('ppdb.perbaikan.simpan') }}" enctype="multipart/form-data" class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow space-y-5">
            @csrf
            @foreach (\App\Models\Pendaftar::BERKAS as $jenis => $kolom)
                @continue($pendaftar->statusVerifikasi($jenis) !== \App\Models\Pendaftar::VERIF_TIDAK_SESUAI)
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                    <x-input-label for="dok_{{ $jenis }}" :value="['kk' => 'Kartu Keluarga (PDF/gambar, maks 4 MB)', 'akta' => 'Akta Kelahiran (PDF/gambar, maks 4 MB)', 'foto' => 'Pas Foto (gambar, maks 2 MB)'][$jenis]" />
                    @if ($pendaftar->catatanVerifikasiBerkas($jenis))
                        <p class="mt-1 text-[12px] text-error">Catatan: {{ $pendaftar->catatanVerifikasiBerkas($jenis) }}</p>
                    @endif
                    <input id="dok_{{ $jenis }}" name="dok_{{ $jenis }}" type="file" accept="{{ $jenis === 'foto' ? '.jpg,.jpeg,.png,.webp' : '.pdf,.jpg,.jpeg,.png' }}" required class="mt-2 block w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:text-[13px] file:font-semibold">
                    @if ($jenis === 'foto')
                        <p class="mt-1 text-[12px] text-outline">Foto otomatis dikompres ke WebP maksimal 800 px.</p>
                    @endif
                    <x-input-error class="mt-2" :messages="$errors->get('dok_'.$jenis)" />
                </div>
            @endforeach
            <button type="submit" class="w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20">Kirim Berkas Perbaikan</button>
        </form>
    </div>
</x-ppdb-layout>
