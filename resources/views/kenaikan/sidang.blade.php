@php
    $opsiSemua = [
        \App\Models\Kenaikan::NAIK => $rombel->tingkat >= 6 ? 'Lulus' : 'Naik kelas',
        \App\Models\Kenaikan::TINGGAL => 'Tinggal kelas',
        \App\Models\Kenaikan::LULUS => 'Lulus',
        \App\Models\Kenaikan::PINDAH => 'Pindah sekolah',
        \App\Models\Kenaikan::KELUAR => 'Keluar',
    ];
    $opsi = $rombel->tingkat >= 6
        ? \Illuminate\Support\Arr::only($opsiSemua, [\App\Models\Kenaikan::LULUS, \App\Models\Kenaikan::TINGGAL, \App\Models\Kenaikan::PINDAH, \App\Models\Kenaikan::KELUAR])
        : \Illuminate\Support\Arr::only($opsiSemua, [\App\Models\Kenaikan::NAIK, \App\Models\Kenaikan::TINGGAL, \App\Models\Kenaikan::PINDAH, \App\Models\Kenaikan::KELUAR]);
@endphp
<x-app-layout>
    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Sidang Kenaikan — Kelas {{ $rombel->nama }}</h2>
                    <p class="text-[13px] text-on-surface-variant">{{ $rombel->tahunAjaran->nama }} &middot; Semester {{ ucfirst($rombel->tahunAjaran->semester) }}</p>
                </div>
                <div class="flex items-center gap-2 text-[12px] font-semibold">
                    <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant">Naik {{ $sidang['ringkasan']['naik'] }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface">Pertimbangan {{ $sidang['ringkasan']['pertimbangan'] }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-error-container text-on-error-container">Tinggal {{ $sidang['ringkasan']['tinggal'] }}</span>
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                <div class="rounded-xl bg-surface-container-low p-4 text-[13px] text-on-surface-variant">
                    <p class="font-bold text-on-surface text-[14px]">Kriteria rekomendasi</p>
                    <ul class="mt-1.5 space-y-1 list-disc pl-5">
                        <li><strong>Hijau</strong>: 0 TP tak tuntas.</li>
                        <li><strong>Kuning</strong>: 1–3 TP tak tuntas.</li>
                        <li><strong>Merah</strong>: &gt;3 TP tak tuntas atau ada predikat P5 MB. Kasus merah wajib catatan musyawarah.</li>
                        <li>Rata-rata dan alpa hanya info, bukan penentu.</li>
                    </ul>
                </div>

                @if ($bisaEksekusi)
                    @if (! $terkunci)
                        <div class="rounded-xl bg-error-container p-4 text-[13px] text-on-error-container">
                            Rapor rombel ini belum difinalisasi. Finalisasi dulu sebelum eksekusi.
                            <a href="{{ route('admin.rapor.rombel', $rombel) }}" class="font-bold hover:underline">Buka halaman rapor ›</a>
                        </div>
                    @endif
                    <form id="form-eksekusi" method="post" action="{{ route('admin.kenaikan.eksekusi', $rombel) }}" data-konfirmasi="Eksekusi tidak bisa dibatalkan." data-judul="Eksekusi kenaikan?" data-ya="Ya, Eksekusi" data-varian="bahaya">
                        @csrf
                @endif

                @if ($bisaEksekusi && $rombel->tingkat < 6)
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <x-input-label for="tujuan_rombel_id" value="Rombel tujuan (untuk yang naik)" />
                            <select id="tujuan_rombel_id" name="tujuan_rombel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                                <option value="">— Pilih rombel tujuan —</option>
                                @foreach ($targets as $tujuan)
                                    <option value="{{ $tujuan->id }}" @selected(old('tujuan_rombel_id') == $tujuan->id)>Kelas {{ $tujuan->nama }} &middot; {{ $tujuan->tahunAjaran->nama }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('tujuan')" />
                            <x-input-error class="mt-2" :messages="$errors->get('finalisasi')" />
                        </div>
                        <div class="flex items-end">
                            <button type="button" id="tombol-rekomendasi" class="w-full py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Terapkan Rekomendasi ke Semua</button>
                        </div>
                    </div>
                @endif

                <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                    <table class="w-full text-sm border-collapse min-w-[880px]">
                        <thead class="bg-surface-container-low">
                            <tr>
                                @if ($bisaEksekusi)
                                    <th class="px-3 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant w-10">
                                        <input type="checkbox" id="cek-semua" checked class="rounded border-outline-variant">
                                    </th>
                                @endif
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Siswa</th>
                                <th class="px-4 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Rata-rata</th>
                                <th class="px-4 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Alpa</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Ketuntasan TP</th>
                                <th class="px-4 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Rekomendasi</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Keputusan</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sidang['baris'] as $row)
                                <tr class="hover:bg-surface-container-low/60">
                                    @if ($bisaEksekusi)
                                        <td class="px-3 py-3 border-b border-surface-container text-center">
                                            <input type="checkbox" name="ikut[{{ $row['siswa']->id }}]" value="1" checked class="cek-siswa rounded border-outline-variant">
                                        </td>
                                    @endif
                                    <td class="px-4 py-3 border-b border-surface-container">
                                        <p class="font-semibold text-on-surface">{{ $row['siswa']->nama }}</p>
                                        <p class="text-[11px] text-on-surface-variant">NIS {{ $row['siswa']->nis }}</p>
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center font-bold text-on-surface">{{ $row['rata'] ?? '—' }}</td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center text-on-surface">{{ $row['alpa'] }}</td>
                                    <td class="px-4 py-3 border-b border-surface-container text-[12px] text-on-surface">
                                        @if ($row['takTuntas'] === [])
                                            <span class="text-on-surface-variant">Tuntas semua</span>
                                        @else
                                            <ul class="space-y-0.5">
                                                @foreach ($row['takTuntas'] as $tp)
                                                    <li>{{ $tp['mapel'] }} TP{{ $tp['tp'] }}{{ $tp['nilai'] === null ? ' (belum dinilai)' : ' ('.$tp['nilai'].')' }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        @if ($row['p5mb'])
                                            <p class="mt-1 font-semibold text-error">P5 ada MB</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center">
                                        @if ($row['rekomendasi'] === 'hijau')
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Hijau</span>
                                        @elseif ($row['rekomendasi'] === 'kuning')
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-surface-container-lowest border border-outline-variant text-on-surface">Kuning</span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-error-container text-on-error-container">Merah</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container">
                                        @if ($bisaEksekusi)
                                            <select name="keputusan[{{ $row['siswa']->id }}]" data-bawaan="{{ $row['keputusan'] ?? $row['bawaan'] }}" class="pilih-keputusan block w-36 text-sm border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                                @foreach ($opsi as $nilai => $label)
                                                    <option value="{{ $nilai }}" @selected(old('keputusan.'.$row['siswa']->id, $row['keputusan'] ?? $row['bawaan']) === $nilai)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <span class="text-on-surface text-[13px]">{{ $row['keputusan'] ? \App\Models\Kenaikan::labelKeputusan($row['keputusan']) : '—' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container">
                                        @if ($bisaEksekusi)
                                            <textarea name="catatan[{{ $row['siswa']->id }}]" rows="1" placeholder="Musyawarah…" class="block w-44 text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">{{ old('catatan.'.$row['siswa']->id, $row['catatan'] ?? '') }}</textarea>
                                        @else
                                            <span class="text-on-surface text-[13px]">{{ $row['catatan'] ?? '—' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($bisaEksekusi)
                    <div class="sticky bottom-0 bg-surface-container-lowest py-3">
                        <button type="submit" class="w-full py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Eksekusi Kenaikan</button>
                        <p class="mt-2 text-center text-[12px] text-on-surface-variant">Eksekusi tidak bisa dibatalkan: memindahkan yang naik, mencatat TP tertinggal, dan mengubah status lulus/pindah/keluar.</p>
                    </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if ($bisaEksekusi)
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var form = document.getElementById('form-eksekusi');
                if (!form) return;

                var cekSemua = document.getElementById('cek-semua');
                if (cekSemua) {
                    cekSemua.addEventListener('change', function () {
                        document.querySelectorAll('.cek-siswa').forEach(function (el) { el.checked = cekSemua.checked; });
                    });
                }

                var tombol = document.getElementById('tombol-rekomendasi');
                if (tombol) {
                    tombol.addEventListener('click', function () {
                        document.querySelectorAll('.pilih-keputusan').forEach(function (el) { el.value = el.dataset.bawaan; });
                    });
                }

                form.addEventListener('change', ringkas);
                if (tombol) tombol.addEventListener('click', ringkas);
                ringkas();

                function ringkas() {
                    var hitung = {};
                    document.querySelectorAll('.pilih-keputusan').forEach(function (el) {
                        var baris = el.closest('tr');
                        var ikut = baris ? baris.querySelector('.cek-siswa') : null;
                        if (ikut && !ikut.checked) return;
                        hitung[el.value] = (hitung[el.value] || 0) + 1;
                    });
                    var ringkas = Object.keys(hitung).map(function (k) { return k + ': ' + hitung[k]; }).join(', ');
                    form.setAttribute('data-konfirmasi', 'Eksekusi tidak bisa dibatalkan. Ringkasan: ' + (ringkas || 'tidak ada siswa dipilih') + '.');
                }
            });
        </script>
        @endpush
    @endif
</x-app-layout>
