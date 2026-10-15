<x-app-layout>

    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Pengguna</h2>
                <a href="{{ route('admin.pengguna.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Pengguna</a>
            </div>
            <table id="tabel-pengguna" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengguna as $akun)
                        <tr>
                            <td>{{ $akun->name }}</td>
                            <td>{{ $akun->username }}</td>
                            <td>{{ $akun->email }}</td>
                            <td>{{ \App\Support\Peran::label($akun->role) }}</td>
                            <td>{{ $akun->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                    <td class="whitespace-nowrap">
                                        <div class="flex items-center gap-1">
                                            <a href="{{ route('admin.pengguna.edit', $akun) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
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
            initTabelData('#tabel-pengguna', 'Belum ada pengguna.');
        });
    </script>
    @endpush
</x-app-layout>
