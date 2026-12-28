@php
    $opsiSemua = [
        \App\Models\Kenaikan::NAIK => $rombel->tingkat >= 6 ? 'Lulus' : 'Naik kelas',
        \App\Models\Kenaikan::TINGGAL => 'Tinggal kelas',
        \App\Models\Kenaikan::LULUS => 'Lulus',
    ];
    $opsi = $rombel->tingkat >= 6
        ? \Illuminate\Support\Arr::only($opsiSemua, [\App\Models\Kenaikan::LULUS, \App\Models\Kenaikan::TINGGAL])
        : \Illuminate\Support\Arr::only($opsiSemua, [\App\Models\Kenaikan::NAIK, \App\Models\Kenaikan::TINGGAL]);
@endphp
<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Sidang Kenaikan — Kelas {{ $rombel->nama }}</h2>
                    <p class="text-[13px] text-on-surface-variant">{{ $rombel->tahunAjaran->label_efektif }}</p>
                </div>
                <div class="flex items-center gap-2 text-[12px] font-semibold">
                    <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-800">Naik {{ $sidang['ringkasan']['naik'] }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-yellow-100 text-yellow-800">Pertimbangan {{ $sidang['ringkasan']['pertimbangan'] }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-error-container text-on-error-container">Tinggal {{ $sidang['ringkasan']['tinggal'] }}</span>
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4 text-[13px] text-on-surface-variant">
                    <p class="font-bold text-on-surface text-[14px]">Kriteria rekomendasi</p>
                    <ul class="mt-1.5 space-y-1 list-disc pl-5">
                        <li><strong>Naik</strong> (hijau): 0 TP tak tuntas.</li>
                        <li><strong>Pertimbangan</strong> (kuning): 1–3 TP tak tuntas.</li>
                        <li><strong>Tinggal</strong> (merah): &gt;3 TP tak tuntas atau ada predikat P5 MB. Kasus Tinggal wajib catatan musyawarah.</li>
                        @if ($bisaEksekusi)
                            <li>Rata-rata dan alpa hanya info, bukan penentu.</li>
                        @endif
                    </ul>
                </div>

                @if ($bisaEksekusi)
                    @if (! $terkunci)
                        <div class="rounded-xl bg-error-container p-4 text-[13px] text-on-error-container">
                            Rapor rombel ini belum difinalisasi. Finalisasi dulu sebelum eksekusi.
                            <a href="{{ route('admin.rapor.rombel', $rombel) }}" class="font-bold hover:underline">Buka halaman rapor ›</a>
                        </div>
                    @endif
                    @if (! ($bisaNaikKelas ?? true))
                        <div class="rounded-xl bg-error-container p-4 text-[13px] text-on-error-container">
                            Naik kelas hanya dari semester Genap. Naik semester dulu sebelum eksekusi.
                            <a href="{{ route('admin.kenaikan.index') }}" class="font-bold hover:underline">Buka hub kenaikan ›</a>
                        </div>
                    @endif
                    @if (empty($tujuanTahun))
                        <div class="rounded-xl bg-error-container p-4 text-[13px] text-on-error-container">
                            Tahun ajaran {{ $nextNama ?? '' }} Ganjil belum ada. Buat dulu sebelum eksekusi.
                            <a href="{{ route('admin.tahun-ajaran.create') }}" class="font-bold hover:underline">Buat tahun ajaran ›</a>
                        </div>
                    @endif
                    <form id="form-eksekusi" method="post" action="{{ route('admin.kenaikan.eksekusi', $rombel) }}" data-konfirmasi="Eksekusi tidak bisa dibatalkan." data-judul="Eksekusi kenaikan?" data-ya="Ya, Eksekusi" data-varian="bahaya">
                        @csrf
                @endif

                @if ($bisaEksekusi && $rombel->tingkat < 6)
                    <div class="grid sm:grid-cols-2 gap-3 mb-2">
                        <div>
                            <x-input-label for="filter-rekomendasi" value="Filter rekomendasi" />
                            <select id="filter-rekomendasi" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                                <option value="">Semua</option>
                                <option value="hijau">Naik</option>
                                <option value="kuning">Pertimbangan</option>
                                <option value="merah">Tinggal</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="button" id="tombol-rekomendasi" class="w-full py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Terapkan Rekomendasi ke Semua</button>
                        </div>
                    </div>
                @endif

                <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                    <table id="tabel-sidang" class="w-full text-sm border-collapse {{ $bisaEksekusi ? 'min-w-[960px]' : 'min-w-[640px]' }}"
                        data-targets-naik='@json(($targetsNaik ?? collect())->map(fn ($t) => ['id' => $t->id, 'nama' => $t->nama, 'periode' => $t->tahunAjaran->label])->values())'
                        data-targets-tinggal='@json(($targetsTinggal ?? collect())->map(fn ($t) => ['id' => $t->id, 'nama' => $t->nama, 'periode' => $t->tahunAjaran->label])->values())'>
                        <thead class="bg-surface-container-low">
                            <tr>
                                @if ($bisaEksekusi)
                                    <th class="px-3 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant w-10">
                                        <input type="checkbox" id="cek-semua" checked class="rounded border-outline-variant">
                                    </th>
                                @endif
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Siswa</th>
                                @if ($bisaEksekusi)
                                    <th class="px-4 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Rata-rata</th>
                                    <th class="px-4 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Alpa</th>
                                @endif
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Ketuntasan TP</th>
                                <th class="px-4 py-3 text-center text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Rekomendasi</th>
                                @if ($bisaEksekusi)
                                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Keputusan</th>
                                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Rombel Tujuan</th>
                                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Catatan</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sidang['baris'] as $row)
                                <tr class="hover:bg-surface-container-low/60" data-rekomendasi="{{ $row['rekomendasi'] }}">
                                    @if ($bisaEksekusi)
                                        <td class="px-3 py-3 border-b border-surface-container text-center">
                                            <input type="checkbox" name="ikut[{{ $row['siswa']->id }}]" value="1" checked class="cek-siswa rounded border-outline-variant">
                                        </td>
                                    @endif
                                    <td class="px-4 py-3 border-b border-surface-container">
                                        <p class="font-semibold text-on-surface">{{ $row['siswa']->nama }}</p>
                                        <p class="text-[11px] text-on-surface-variant">NIS {{ $row['siswa']->nis }}</p>
                                    </td>
                                    @if ($bisaEksekusi)
                                        <td class="px-4 py-3 border-b border-surface-container text-center font-bold text-on-surface">{{ $row['rata'] ?? '—' }}</td>
                                        <td class="px-4 py-3 border-b border-surface-container text-center text-on-surface">{{ $row['alpa'] }}</td>
                                    @endif
                                    <td class="px-4 py-3 border-b border-surface-container text-[12px] text-on-surface">
                                        @if ($row['takTuntas'] === [])
                                            @if ($row['p5mb'])
                                                <span class="font-semibold text-error">P5 ada MB</span>
                                            @else
                                                <span class="text-on-surface-variant">Tuntas semua</span>
                                            @endif
                                        @else
                                            <details>
                                                <summary class="max-w-fit cursor-pointer select-none font-semibold text-on-surface">
                                                    {{ count($row['takTuntas']) }} TP tak tuntas
                                                    @if ($row['p5mb'])
                                                        <span class="text-error">&middot; P5 ada MB</span>
                                                    @endif
                                                </summary>
                                                <ul class="mt-1 space-y-0.5 text-on-surface-variant">
                                                    @foreach ($row['takTuntas'] as $tp)
                                                        <li>{{ $tp['mapel'] }} TP{{ $tp['tp'] }}{{ $tp['nilai'] === null ? ' (belum dinilai)' : ' ('.$tp['nilai'].')' }}</li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center">
                                        @if ($row['rekomendasi'] === 'hijau')
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-green-100 text-green-800">Naik</span>
                                        @elseif ($row['rekomendasi'] === 'kuning')
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-yellow-100 text-yellow-800">Pertimbangan</span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-error-container text-on-error-container">Tinggal</span>
                                        @endif
                                    </td>
                                    @if ($bisaEksekusi)
                                        <td class="px-4 py-3 border-b border-surface-container">
                                            <select name="keputusan[{{ $row['siswa']->id }}]" data-bawaan="{{ $row['keputusan'] ?? $row['bawaan'] }}" class="pilih-keputusan block w-36 text-sm border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                                @foreach ($opsi as $nilai => $label)
                                                    <option value="{{ $nilai }}" @selected(old('keputusan.'.$row['siswa']->id, $row['keputusan'] ?? $row['bawaan']) === $nilai)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-4 py-3 border-b border-surface-container">
                                            <select name="tujuan[{{ $row['siswa']->id }}]" class="pilih-tujuan block w-40 text-sm border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary"
                                                data-letter="{{ mb_substr($rombel->nama, -1) }}"
                                                data-default-naik="{{ $defaultNaikId ?? '' }}"
                                                data-default-tinggal="{{ $defaultTinggalId ?? '' }}">
                                            </select>
                                        </td>
                                        <td class="px-4 py-3 border-b border-surface-container">
                                            <textarea name="catatan[{{ $row['siswa']->id }}]" rows="1" placeholder="Musyawarah…" class="block w-44 text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">{{ old('catatan.'.$row['siswa']->id, $row['catatan'] ?? '') }}</textarea>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($bisaEksekusi)
                    <div class="sticky bottom-0 bg-surface-container-lowest py-3">
                        <button type="submit" @disabled(! $terkunci || ! ($bisaNaikKelas ?? false) || empty($tujuanTahun)) class="w-full py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow disabled:opacity-50 disabled:cursor-not-allowed">Eksekusi Kenaikan</button>
                        <p class="mt-2 text-center text-[12px] text-on-surface-variant">Eksekusi tidak bisa dibatalkan: memindahkan yang naik, mencatat TP tertinggal, dan mengubah status lulus.</p>
                    </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if ($bisaEksekusi)
        @push('scripts')
        <script>
            window.siakadPage(function () {
                var table = document.getElementById('tabel-sidang');
                if (!table) return;

                var targetsNaik = JSON.parse(table.dataset.targetsNaik || '[]');
                var targetsTinggal = JSON.parse(table.dataset.targetsTinggal || '[]');

                function renderTarget(sel, targets, defaultId) {
                    sel.innerHTML = '';
                    targets.forEach(function (t) {
                        var opt = document.createElement('option');
                        opt.value = t.id;
                        opt.textContent = 'Kelas ' + t.nama + ' � ' + t.periode;
                        if (String(t.id) === String(defaultId)) opt.selected = true;
                        sel.appendChild(opt);
                    });
                }

                function updateTarget(sel) {
                    var row = sel.closest('tr');
                    var keputusan = row.querySelector('.pilih-keputusan').value;
                    var defaultNaik = sel.dataset.defaultNaik;
                    var defaultTinggal = sel.dataset.defaultTinggal;

                    if (keputusan === 'naik') {
                        renderTarget(sel, targetsNaik, defaultNaik);
                        sel.disabled = false;
                    } else if (keputusan === 'tinggal') {
                        renderTarget(sel, targetsTinggal, defaultTinggal);
                        sel.disabled = false;
                    } else {
                        sel.innerHTML = '';
                        sel.disabled = true;
                    }
                }

                document.querySelectorAll('.pilih-keputusan').forEach(function (sel) {
                    var targetSel = sel.closest('tr').querySelector('.pilih-tujuan');
                    sel.addEventListener('change', function () { updateTarget(targetSel); });
                    updateTarget(targetSel);
                });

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
                        document.querySelectorAll('.pilih-tujuan').forEach(function (sel) { updateTarget(sel); });
                        var asli = tombol.textContent;
                        tombol.textContent = 'Diterapkan \u2713';
                        setTimeout(function () { tombol.textContent = asli; }, 1500);
                    });
                }

                var form = document.getElementById('form-eksekusi');
                if (form) {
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
                }

                var filterRek = document.getElementById('filter-rekomendasi');
                if (filterRek) {
                    filterRek.addEventListener('change', function () {
                        var val = filterRek.value;
                        document.querySelectorAll('#tabel-sidang tbody tr').forEach(function (tr) {
                            tr.style.display = (val === '' || tr.dataset.rekomendasi === val) ? '' : 'none';
                        });
                    });
                }
            });
        </script>
        @endpush
    @endif
</x-app-layout>