@if ($dokumenArsip->isNotEmpty())
    <section class="ui-soft-card rounded-xl bg-surface-container-low p-5 space-y-3">
        <h3 class="font-bold text-on-surface text-[15px]">Dokumen Arsip Rapor per Semester</h3>
        @foreach ($dokumenArsip as $dokumen)
            <div class="ui-card rounded-xl bg-surface-container-lowest p-4">
                <p class="font-semibold text-on-surface">{{ $dokumen->data['siswa']['nama'] }} — Kelas {{ $dokumen->data['rombel']['nama'] }}</p>
                <p class="text-sm text-on-surface-variant">{{ $dokumen->data['tahun']['nama'] }} {{ ucfirst($dokumen->data['tahun']['semester']) }}</p>
                <div class="mt-3 flex flex-wrap gap-2 text-sm font-semibold text-primary">
                    <a href="{{ route('arsip.rapor.show', $dokumen) }}">Lihat Rapor</a>
                    <a href="{{ route('arsip.rapor.pratinjau', $dokumen) }}">Pratinjau</a>
                    <a href="{{ route('arsip.rapor.unduh', ['arsip' => $dokumen->id, 'kertas' => 'A4']) }}">Unduh A4</a>
                    <a href="{{ route('arsip.rapor.unduh', ['arsip' => $dokumen->id, 'kertas' => 'F4']) }}">Unduh F4</a>
                    <a href="{{ route('arsip.rapor.show-p5', $dokumen) }}">Rapor P5</a>
                </div>
            </div>
        @endforeach
    </section>
@endif
