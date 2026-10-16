<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Ekstrakurikuler</h2>
                <a href="{{ route('admin.ekskul.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Ekskul</a>
            </div>
            <table id="tabel-ekskul" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Pembina</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ekskuls as $row)
                        <tr>
                            <td>{{ $row->nama }}</td>
                            <td>{{ ucfirst($row->jenis) }}</td>
                            <td>{{ $row->pembina?->name ?? '—' }}@if ($row->pembina && ! $row->pembina->is_active) <span class="ml-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>@endif</td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.ekskul.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form method="post" action="{{ route('admin.ekskul.destroy', $row) }}" class="inline" data-konfirmasi="Ekskul yang dihapus ikut menghapus seluruh nilainya." data-judul="Hapus ekskul?" data-ya="Ya, Hapus" data-varian="bahaya">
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
            initTabelData('#tabel-ekskul', 'Belum ada ekstrakurikuler.');
        });
    </script>
    @endpush
</x-app-layout>
