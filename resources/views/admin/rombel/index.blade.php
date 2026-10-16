<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Rombel</h2>
                <a href="{{ route('admin.rombel.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Rombel</a>
            </div>
            <table id="tabel-rombel" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Rombel</th>
                        <th>Tingkat</th>
                        <th>Wali</th>
                        <th>Terisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rombel as $row)
                        <tr>
                            <td>{{ $row->nama }}</td>
                            <td>Kelas {{ $row->tingkat }} &middot; {{ $row->tahunAjaran->nama }}</td>
                            <td>{{ $row->wali->name }}@if (! $row->wali->is_active) <span class="ml-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>@endif</td>
                            <td>{{ $row->siswa_count }}/{{ $row->kapasitas }}</td>
                                    <td class="whitespace-nowrap">
                                        <div class="flex items-center gap-1">
                                            <a href="{{ route('admin.rombel.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                            <form method="post" action="{{ route('admin.rombel.destroy', $row) }}" class="inline" data-konfirmasi="Data yang dihapus tidak bisa dikembalikan." data-judul="Hapus rombel?" data-ya="Ya, Hapus" data-varian="bahaya">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-error hover:bg-error-container transition-colors cursor-pointer" title="Hapus">
                                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                                </button>
                                            </form>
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
            initTabelData('#tabel-rombel', 'Belum ada rombel.');
        });
    </script>
    @endpush
</x-app-layout>
