<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Hari Libur</h2>
                <a href="{{ route('admin.hari-libur.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Libur</a>
            </div>
            <table id="tabel-hari-libur" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($libur as $row)
                        <tr>
                            <td>{{ $row->tanggal->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</td>
                            <td>{{ $row->keterangan }}</td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.hari-libur.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form method="post" action="{{ route('admin.hari-libur.destroy', $row) }}" class="inline" data-konfirmasi="Tanggal yang dihapus kembali menjadi hari efektif." data-judul="Hapus hari libur?" data-ya="Ya, Hapus" data-varian="bahaya">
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
            initTabelData('#tabel-hari-libur', 'Belum ada hari libur tanggal.');
        });
    </script>
    @endpush
</x-app-layout>
