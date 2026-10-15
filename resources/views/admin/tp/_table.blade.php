<table id="tabel-tp" class="w-full text-sm">
    <thead>
        <tr>
            <th>Mapel</th>
            <th>Fase</th>
            <th>TP</th>
            <th>KKTP</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tp as $row)
            <tr>
                <td>{{ $row->mapel->kode }}</td>
                <td>{{ $row->fase }}</td>
                <td>{{ \Illuminate\Support\Str::limit($row->kompetensi, 80) }}</td>
                <td>{{ $row->kktp?->ambang ?? '—' }}</td>
                <td class="whitespace-nowrap">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.tp.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </a>
                        <form method="post" action="{{ route('admin.tp.destroy', $row) }}" class="inline" data-konfirmasi="TP yang dihapus tidak bisa dikembalikan." data-judul="Hapus TP?" data-ya="Ya, Hapus" data-varian="bahaya">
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
