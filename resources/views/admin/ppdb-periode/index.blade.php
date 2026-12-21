<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Periode</h2>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.ppdb-pendaftar.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat Pendaftar</a>
                    <a href="{{ route('admin.ppdb-periode.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Periode</a>
                </div>
            </div>
            <table id="tabel-periode" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Jadwal</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periode as $row)
                        <tr>
                            <td>{{ $row->nama }} &middot; {{ $row->tahunAjaran->nama }}</td>
                            <td>{{ $row->tanggal_mulai->format('d/m/Y') }} – {{ $row->tanggal_selesai->format('d/m/Y') }}</td>
                            <td>{{ $row->kuota }} (Z:{{ $row->kuota_zonasi }} A:{{ $row->kuota_afirmasi }} P:{{ $row->kuota_pindah }})</td>
                            <td>{{ $row->dibuka() ? 'Dibuka' : ($row->ditutupManual() ? 'Ditutup manual' : 'Tutup') }}</td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.ppdb-periode.edit', $row) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form method="post" action="{{ route('admin.ppdb-periode.umumkan', $row) }}" class="inline" data-konfirmasi="Status lolos dan cadangan dihitung ulang untuk seluruh pendaftar terverifikasi." data-judul="Umumkan hasil?" data-ya="Ya, Umumkan" data-varian="utama">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors cursor-pointer" title="Umumkan hasil">
                                            <span class="material-symbols-outlined text-[20px]">campaign</span>
                                        </button>
                                    </form>
                                    @if ($row->dibuka())
                                        <form method="post" action="{{ route('admin.ppdb-periode.tutup', $row) }}" class="inline" data-konfirmasi="Pendaftaran publik langsung tertutup." data-judul="Tutup periode?" data-ya="Ya, Tutup" data-varian="bahaya">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-error hover:bg-error-container transition-colors cursor-pointer" title="Tutup periode">
                                                <span class="material-symbols-outlined text-[20px]">lock</span>
                                            </button>
                                        </form>
                                    @elseif ($row->ditutupManual())
                                        <form method="post" action="{{ route('admin.ppdb-periode.buka', $row) }}" class="inline" data-konfirmasi="Pendaftaran publik dibuka kembali sesuai jadwal." data-judul="Buka kembali?" data-ya="Ya, Buka" data-varian="hijau">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-green-600 hover:bg-green-50 transition-colors cursor-pointer" title="Buka kembali">
                                                <span class="material-symbols-outlined text-[20px]">lock_open</span>
                                            </button>
                                        </form>
                                    @endif
                                    <form method="post" action="{{ route('admin.ppdb-periode.destroy', $row) }}" class="inline" data-konfirmasi="Data yang dihapus tidak bisa dikembalikan." data-judul="Hapus periode?" data-ya="Ya, Hapus" data-varian="bahaya">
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
            initTabelData('#tabel-periode', 'Belum ada periode.');
        });
    </script>
    @endpush
</x-app-layout>
