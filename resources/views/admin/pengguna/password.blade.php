<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        @if (session('kredensial'))
            <div class="lg:col-span-5 rounded-xl bg-secondary-container text-on-secondary-container p-6 shadow">
                <p class="font-bold text-[15px]">Password diperbarui — teruskan manual ke pengguna:</p>
                <p class="mt-2 text-sm">Username: <strong>{{ session('kredensial')['username'] }}</strong></p>
                <p class="text-sm">Password: <strong>{{ session('kredensial')['password'] }}</strong></p>
            </div>
        @endif
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <h3 class="font-bold text-on-surface text-[15px] mb-6">Reset Password — {{ $pengguna->name }}</h3>
            <form method="post" action="{{ route('admin.pengguna.password', $pengguna) }}" class="space-y-6">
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
                    <p class="mt-1 text-[11px] text-on-surface-variant">Wajib diisi. Gunakan tombol Generate (dadu) untuk password acak, atau ketik manual. Minimal 8 karakter.</p>
                </div>
                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                </div>

                <x-primary-button>Simpan</x-primary-button>
                <a href="{{ route('admin.pengguna.index') }}" class="ml-3 text-sm text-on-surface-variant hover:underline">Batal</a>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Petunjuk</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Ketik password manual, atau klik <strong>Generate</strong> (dadu) untuk acak.</li>
                <li>Klik ikon mata untuk tampilkan/sembunyikan.</li>
                <li>Password wajib diisi (minimal 8 karakter).</li>
                <li>Password ditampilkan sekali setelah simpan — teruskan manual ke pengguna.</li>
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