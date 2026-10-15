<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Siswa</h2>
                <a href="{{ route('admin.siswa.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Siswa</a>
            </div>
            <table id="tabel-siswa" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Rombel</th>
                        <th>L/P</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswa as $row)
                        <tr>
                            <td>{{ $row->nis }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->rombel?->nama ?? '-' }}</td>
                            <td>{{ $row->jk }}</td>
                            <td>{{ ucfirst($row->status) }}</td>
                                    <td class="whitespace-nowrap">
                                        <div class="flex items-center gap-1">
                                            <a href="{{ route('admin.siswa.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                            <form method="post" action="{{ route('admin.siswa.destroy', $row) }}" class="inline" data-konfirmasi="Data yang dihapus tidak bisa dikembalikan." data-judul="Hapus siswa?" data-ya="Ya, Hapus" data-varian="bahaya">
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
            initTabelData('#tabel-siswa', 'Belum ada siswa.');
        });
    </script>
    @endpush
</x-app-layout>
