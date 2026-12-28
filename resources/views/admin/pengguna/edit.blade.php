<x-app-layout>


        <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
            <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <h3 class="font-bold text-on-surface text-[15px] mb-6">Akun Pengguna</h3>
                <form method="post" action="{{ route('admin.pengguna.update', $pengguna) }}" class="space-y-6">
                    @csrf
                    @method('put')

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="name" value="Nama" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $pengguna->name)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>
                        <div>
                            <x-input-label for="username" value="Username" />
                            <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $pengguna->username)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('username')" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $pengguna->email)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>
                        <div>
                            <x-input-label for="nip" value="NIP (opsional)" />
                            <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full" :value="old('nip', $pengguna->nip)" />
                            <x-input-error class="mt-2" :messages="$errors->get('nip')" />
                        </div>
                        <div>
                            <x-input-label for="role" value="Peran" />
                            <select id="role" name="role" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                                @foreach (['admin' => 'Admin', 'guru_kelas' => 'Guru Kelas', 'guru_mapel' => 'Guru Mapel', 'orang_tua' => 'Orang Tua'] as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected(old('role', $pengguna->role) === $nilai)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('role')" />
                        </div>
                    </div>

                    <x-primary-button>Simpan</x-primary-button>
                </form>
            </div>

            <div class="lg:col-span-2 space-y-4">
            <div class="ui-card p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <h3 class="text-lg font-medium">Reset Password</h3>
                <form method="post" action="{{ route('admin.pengguna.password', $pengguna) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('put')
                    <div>
                        <x-input-label for="password" value="Password Baru (opsional)" />
                        <div class="mt-1 flex items-center gap-2">
                            <x-text-input id="password" name="password" type="password" class="block w-full" autocomplete="new-password" />
                            <button type="button" onclick="togglePassword('password', this)" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container-low transition-colors" title="Tampilkan/sembunyikan">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                            <button type="button" onclick="generatePassword('password')" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container-low transition-colors" title="Generate password">
                                <span class="material-symbols-outlined text-[20px]">casino</span>
                            </button>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        <p class="mt-1 text-[11px] text-on-surface-variant">Kosongkan untuk generate otomatis (10 karakter).</p>
                    </div>
                    <div>
                        <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                    </div>
                    <x-primary-button>Reset</x-primary-button>
                </form>
            </div>

            <div class="ui-card p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <h3 class="text-lg font-medium">Status Akun</h3>
                <p class="mt-1 text-[13px] text-on-surface-variant">Akun nonaktif tidak bisa login sampai diaktifkan kembali.</p>
                <p class="mt-4 inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-semibold {{ $pengguna->is_active ? 'bg-green-100 text-green-800' : 'bg-surface-container-high text-on-surface-variant' }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $pengguna->is_active ? 'check_circle' : 'block' }}</span>
                    {{ $pengguna->is_active ? 'Aktif' : 'Nonaktif' }}
                </p>
                @if (in_array($pengguna->role, ['guru_kelas', 'guru_mapel'], true))
                    <a href="{{ route('admin.guru.edit', $pengguna) }}" class="mt-4 inline-flex items-center gap-2 rounded-xl border border-outline-variant px-4 py-2 text-sm font-semibold text-primary">Kelola Status Guru<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                @endif
            </div>
            </div>
        </div>
        @push('scripts')
        <script>
            function generatePassword(fieldId) {
                var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
                var out = '';
                for (var i = 0; i < 10; i++) out += chars.charAt(Math.floor(Math.random() * chars.length));
                var el = document.getElementById(fieldId);
                if (el) { el.value = out; el.type = 'text'; }
                var conf = document.getElementById('password_confirmation');
                if (conf) { conf.value = out; conf.type = 'text'; }
            }
            function togglePassword(fieldId, btn) {
                var el = document.getElementById(fieldId);
                if (!el) return;
                if (el.type === 'password') { el.type = 'text'; btn.querySelector('span').textContent = 'visibility_off'; }
                else { el.type = 'password'; btn.querySelector('span').textContent = 'visibility'; }
            }
        </script>
        @endpush
    </x-app-layout>
