<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Kehadiran — {{ $anak->nama }}</h2>
                <div class="mt-3">
                    @include('orangtua.portal._nav')
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                <div class="grid grid-cols-4 gap-3">
                    @foreach ([['Hadir', $laporan['presensi']['hadir']], ['Sakit', $laporan['presensi']['sakit']], ['Izin', $laporan['presensi']['izin']], ['Alpa', $laporan['presensi']['alpa']]] as [$label, $jumlah])
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4 text-center">
                            <p class="text-[20px] font-bold text-on-surface">{{ $jumlah }}</p>
                            <p class="text-[12px] text-on-surface-variant">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>

                <table id="tabel-kehadiran" class="w-full text-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $row)
                            <tr>
                                <td>{{ $row->tanggal->locale('id')->isoFormat('D MMM YYYY') }}</td>
                                <td>{{ ucfirst($row->status) }}</td>
                                <td>{{ $row->catatan ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            initTabelData('#tabel-kehadiran', 'Belum ada riwayat kehadiran.');
        });
    </script>
    @endpush
</x-app-layout>
