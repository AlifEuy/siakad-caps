<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Pengumuman</h2>
                <a href="{{ route('admin.pengumuman.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Pengumuman</a>
            </div>
            <table id="tabel-pengumuman" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Target</th>
                        <th>Tayang</th>
                        <th>Pin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengumuman as $row)
                        <tr>
                            <td>{{ $row->judul }}</td>
                            <td>{{ \App\Models\Pengumuman::labelTarget($row->target) }}</td>
                            <td>{{ $row->tayang_at ? $row->tayang_at->locale('id')->isoFormat('D MMM YYYY HH:mm') : 'Langsung' }}</td>
                            <td>{{ $row->pin ? 'Ya' : '—' }}</td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.pengumuman.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form method="post" action="{{ route('admin.pengumuman.destroy', $row) }}" class="inline" data-konfirmasi="Pengumuman yang dihapus tidak bisa dikembalikan." data-judul="Hapus pengumuman?" data-ya="Ya, Hapus" data-varian="bahaya">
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
            initTabelData('#tabel-pengumuman', 'Belum ada pengumuman.');
        });
    </script>
    @endpush
</x-app-layout>
