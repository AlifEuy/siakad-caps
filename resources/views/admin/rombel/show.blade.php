<x-app-layout>
    <div class="w-full space-y-4">
        <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[20px] font-bold text-on-surface">Kelas {{ $rombel->nama }}</p>
                    <p class="text-[13px] text-on-surface-variant">
                        {{ $rombel->tahunAjaran->nama }} &middot; {{ ucfirst($rombel->tahunAjaran->semester) }} &middot; Wali {{ $rombel->wali->name }}
                    </p>
                </div>
                <a href="{{ route('admin.rombel.index', ['tahun_ajaran_id' => $rombel->tahun_ajaran_id]) }}" class="px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Kembali</a>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                    <p class="text-[11px] text-on-surface-variant">Terisi Aktif</p>
                    <p class="text-[20px] font-bold text-on-surface">{{ $siswa->where('status', 'aktif')->count() }}/{{ $rombel->kapasitas ?? '-' }}</p>
                </div>
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                    <p class="text-[11px] text-on-surface-variant">Total Siswa</p>
                    <p class="text-[20px] font-bold text-on-surface">{{ $siswa->count() }}</p>
                </div>
            </div>
        </div>

        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Siswa</h2>
            </div>
            <table id="tabel-siswa-rombel" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>L/P</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswa as $row)
                        <tr>
                            <td>{{ $row->nis }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->jk }}</td>
                            <td>
                                @if ($row->status === 'aktif')
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @elseif ($row->status === 'nonaktif')
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-primary-fixed text-on-primary-fixed-variant">Lulus</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            initTabelData('#tabel-siswa-rombel', 'Belum ada siswa di rombel ini.');
        });
    </script>
    @endpush
</x-app-layout>
