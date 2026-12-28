<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Tahun Ajaran</h2>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.tahun-ajaran.salin') }}" class="ui-soft-card inline-flex items-center gap-1.5 px-5 py-2.5 border border-outline-variant text-on-surface text-sm font-semibold rounded-lg hover:bg-surface-container-low transition-colors"><span class="material-symbols-outlined text-[18px]">content_copy</span>Salin Struktur</a>
                    <a href="{{ route('admin.tahun-ajaran.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Tahun Ajaran</a>
                </div>
            </div>
            <table id="tabel-tahun" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tahun as $row)
                        <tr>
                            <td><a href="{{ route('admin.tahun-ajaran.show', $row) }}" class="font-semibold hover:text-primary hover:underline">{{ $row->nama }}</a></td>
                            <td><span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $row->semester === 'ganjil' ? 'bg-primary-fixed text-on-primary-fixed-variant' : 'bg-secondary-fixed text-on-secondary-fixed-variant' }}">{{ ucfirst($row->semester) }}</span></td>
                            <td>{{ $row->tanggal_mulai?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $row->tanggal_selesai?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                @if ($row->aktif)
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    @if (! $row->aktif)
                                        <form method="post" action="{{ route('admin.tahun-ajaran.aktifkan', $row) }}" data-konfirmasi="Periode aktif lain akan dinonaktifkan." data-judul="Aktifkan periode?" data-ya="Ya, Aktifkan" data-varian="hijau">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-green-600 hover:bg-green-50 transition-colors" title="Aktifkan">
                                                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.tahun-ajaran.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    @if (! $row->hapus_error)
                                        <form method="post" action="{{ route('admin.tahun-ajaran.destroy', $row) }}" data-konfirmasi="Data yang dihapus tidak bisa dikembalikan." data-judul="Hapus periode?" data-ya="Ya, Hapus" data-varian="bahaya">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-error hover:bg-error-container transition-colors" title="Hapus">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-outline-variant" title="{{ $row->hapus_error }}">
                                            <span class="material-symbols-outlined text-[20px]">lock</span>
                                        </span>
                                    @endif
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
        window.siakadPage(function () {
            initTabelData('#tabel-tahun', 'Belum ada tahun ajaran.');
        });
    </script>
    @endpush
</x-app-layout>
