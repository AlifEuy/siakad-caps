<x-app-layout>


        <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
            <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <form method="post" action="{{ route('admin.guru.store') }}" class="space-y-6">
                    @csrf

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
                            <x-input-label for="role" value="Tipe Guru" />
                            <select id="role" name="role" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                                <option value="guru_kelas" @selected(old('role') === 'guru_kelas')>Guru Kelas</option>
                                <option value="guru_mapel" @selected(old('role') === 'guru_mapel')>Guru Mapel</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('role')" />
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="password" value="Password Awal" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
                            <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
                        </div>
                    </div>

                    <x-primary-button>Simpan</x-primary-button>
                </form>
            </div>
            <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Tipe Guru</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li><strong>Guru Kelas</strong> — wali tepat satu rombel per tahun ajaran.</li>
                    <li><strong>Guru Mapel</strong> — mengajar lintas rombel; tanpa absensi.</li>
                    <li>NIP opsional tetapi unik bila diisi.</li>
                    <li>Guru yang menjadi wali tidak bisa dihapus.</li>
                </ul>
            </div>
        </div>
</x-app-layout>
