<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Pendaftar</h2>
            </div>
            <table id="tabel-ppdb" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>No. Registrasi</th>
                        <th>Nama</th>
                        <th>Jalur</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendaftar as $row)
                        <tr>
                            <td>{{ $row->no_registrasi ?? '—' }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ ucfirst($row->jalur) }}</td>
                            <td>{{ $row->labelStatus() }}</td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.ppdb-pendaftar.show', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Detail">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            initTabelData('#tabel-ppdb', 'Belum ada pendaftar.');
        });
    </script>
    @endpush
</x-app-layout>
