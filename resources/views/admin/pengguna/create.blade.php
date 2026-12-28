<x-app-layout>


        <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
            <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <form method="post" action="{{ route('admin.pengguna.store') }}" class="space-y-6">
                    @csrf

                    <h3 class="font-bold text-on-surface text-[15px]">Akun Pengguna</h3>

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="name" value="Nama" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>
                        <div>
                            <x-input-label for="username" value="Username" />
                            <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('username')" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>
                        <div>
                            <x-input-label for="nip" value="NIP (opsional)" />
                            <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full" :value="old('nip')" />
                            <x-input-error class="mt-2" :messages="$errors->get('nip')" />
                        </div>
                    <div>
                        <x-input-label value="Peran" />
                        <p class="mt-1 text-[13px] font-semibold text-on-surface">Admin</p>
                        <input type="hidden" name="role" value="admin">
                        <x-input-error class="mt-2" :messages="$errors->get('role')" />
                    </div>
                    </div>

                    <h3 class="font-bold text-on-surface text-[15px] pt-2">Kredensial Awal</h3>

                    <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="password" value="Password Awal (opsional)" />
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
                            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                        </div>
                    </div>

                    <x-primary-button>Simpan</x-primary-button>
                </form>
            </div>
            <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Peran Pengguna</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li><strong>Admin</strong> — penuh: pengaturan, master, PPDB, rapor.</li>
                    <li><strong>Guru Kelas</strong> — wali tepat satu rombel; absensi + nilai rombelnya.</li>
                    <li><strong>Guru Mapel</strong> — mengajar lintas rombel; tanpa absensi.</li>
                    <li><strong>Orang Tua</strong> — read-only data anak; otomatis terbuat saat PPDB.</li>
                    <li>Username dan email unik; password awal min 8 karakter.</li>
                </ul>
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
