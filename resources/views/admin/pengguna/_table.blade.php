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
                <td>
                    @if ($akun->is_active)
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    @else
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>
                    @endif
                </td>
                <td class="whitespace-nowrap">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.pengguna.password.form', $akun) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Reset Password">
                            <span class="material-symbols-outlined text-[20px]">key</span>
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>