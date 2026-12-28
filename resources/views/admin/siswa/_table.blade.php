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
                <td>
                    <div class="flex items-center gap-3">
                        @if ($row->foto)
                            <img src="{{ Storage::url($row->foto) }}" alt="Foto {{ $row->nama }}" loading="lazy" decoding="async" width="36" height="36" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                        @else
                            <span class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center text-[13px] font-bold flex-shrink-0">{{ strtoupper(mb_substr($row->nama, 0, 1)) }}</span>
                        @endif
                        <a href="{{ route('admin.siswa.show', $row) }}" class="font-semibold text-on-surface hover:text-primary transition-colors">{{ $row->nama }}</a>
                    </div>
                </td>
                <td>{{ $row->rombel?->nama ?? '-' }}</td>
                <td>{{ $row->jk }}</td>
                <td>
                    @if ($row->status === 'aktif')
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    @elseif ($row->status === 'nonaktif')
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>
                    @else
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-primary-fixed text-on-primary-fixed-variant">Lulus</span>
                    @endif
                </td>
                <td class="whitespace-nowrap">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.siswa.show', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Detail">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </a>
                        <a href="{{ route('admin.siswa.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </a>
                        @if ($row->status !== 'lulus')
                            <form method="post" action="{{ route('admin.siswa.status', $row) }}" class="inline" data-konfirmasi="{{ $row->status === 'aktif' ? 'Siswa dinonaktifkan dari daftar operasional.' : 'Siswa diaktifkan kembali.' }}" data-judul="{{ $row->status === 'aktif' ? 'Nonaktifkan siswa?' : 'Aktifkan siswa?' }}" data-ya="{{ $row->status === 'aktif' ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}" data-varian="{{ $row->status === 'aktif' ? 'bahaya' : 'hijau' }}">
                                @csrf
                                @method('patch')
                                <input type="hidden" name="status" value="{{ $row->status === 'aktif' ? 'nonaktif' : 'aktif' }}">
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg {{ $row->status === 'aktif' ? 'text-error hover:bg-error-container' : 'text-green-600 hover:bg-green-50' }} transition-colors cursor-pointer" title="{{ $row->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <span class="material-symbols-outlined text-[20px]">{{ $row->status === 'aktif' ? 'block' : 'check_circle' }}</span>
                                </button>
                            </form>
                        @endif
                        <form method="post" action="{{ route('admin.siswa.destroy', $row) }}" class="inline" data-konfirmasi="{{ $row->ortu_user_id && ($anakPerOrtu[$row->ortu_user_id] ?? 0) <= 1 ? 'Ini anak terakhir. Akun ortu '.$row->orangTua->name.' ikut dihapus.' : 'Data yang dihapus tidak bisa dikembalikan.' }}" data-judul="Hapus siswa?" data-ya="Ya, Hapus" data-varian="bahaya">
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
