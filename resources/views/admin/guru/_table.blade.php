<table id="tabel-guru" class="w-full text-sm">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIP</th>
            <th>Tipe</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($guru as $row)
            <tr>
                <td>{{ $row->name }}</td>
                <td>{{ $row->nip ?? '-' }}</td>
                <td>{{ \App\Support\Peran::label($row->role) }}</td>
                <td>
                    @if ($row->is_active)
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    @else
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>
                    @endif
                </td>
                <td class="whitespace-nowrap">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.guru.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </a>
                        <form method="post" action="{{ route('admin.guru.status', $row) }}" class="inline" data-konfirmasi="{{ $row->is_active ? 'Akun dinonaktifkan dan tidak bisa login.' : 'Akun diaktifkan kembali.' }}" data-judul="{{ $row->is_active ? 'Nonaktifkan guru?' : 'Aktifkan guru?' }}" data-ya="{{ $row->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}" data-varian="{{ $row->is_active ? 'bahaya' : 'hijau' }}">
                            @csrf
                            @method('patch')
                            <input type="hidden" name="is_active" value="{{ $row->is_active ? '0' : '1' }}">
                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg {{ $row->is_active ? 'text-error hover:bg-error-container' : 'text-green-600 hover:bg-green-50' }} transition-colors cursor-pointer" title="{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                <span class="material-symbols-outlined text-[20px]">{{ $row->is_active ? 'block' : 'check_circle' }}</span>
                            </button>
                        </form>
                        <form method="post" action="{{ route('admin.guru.destroy', $row) }}" class="inline" data-konfirmasi="Data yang dihapus tidak bisa dikembalikan." data-judul="Hapus guru?" data-ya="Ya, Hapus" data-varian="bahaya">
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
