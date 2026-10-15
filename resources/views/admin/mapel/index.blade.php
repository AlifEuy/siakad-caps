<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Mata Pelajaran</h2>
                <a href="{{ route('admin.mapel.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Mata Pelajaran</a>
            </div>
            <table id="tabel-mapel" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Tingkat</th>
                        <th>Mulok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mapel as $row)
                        <tr>
                            <td><span class="font-semibold">{{ $row->kode }}</span></td>
                            <td>{{ $row->nama }}</td>
                            <td>Kelas {{ $row->tingkat_dari }}–{{ $row->tingkat_sampai }}</td>
                            <td>{{ $row->is_mulok ? 'Ya' : '-' }}</td>
                                    <td class="whitespace-nowrap">
                                        <div class="flex items-center gap-1">
                                            <a href="{{ route('admin.mapel.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                            <form method="post" action="{{ route('admin.mapel.destroy', $row) }}" class="inline" data-konfirmasi="Data yang dihapus tidak bisa dikembalikan." data-judul="Hapus mapel?" data-ya="Ya, Hapus" data-varian="bahaya">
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
            initTabelData('#tabel-mapel', 'Belum ada mata pelajaran.');
        });
    </script>
    @endpush
</x-app-layout>
