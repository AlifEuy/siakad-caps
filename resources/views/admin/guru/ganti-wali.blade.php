<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Ganti Wali — {{ $guru->name }}</h2>
                <p class="text-[13px] text-on-surface-variant">Akun dinonaktifkan. Tunjuk pengganti untuk setiap rombel di bawah agar tidak kosong.</p>
            </div>

            <div class="px-6 pb-6">
                <form method="post" action="{{ route('admin.guru.simpan-wali', $guru) }}" class="space-y-4">
                    @csrf
                    @foreach ($rombels as $rombel)
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="font-bold text-on-surface text-[15px]">Kelas {{ $rombel->nama }} &middot; {{ $rombel->tahunAjaran->label_efektif }}</p>
                            <div class="mt-3">
                                <x-input-label for="wali-{{ $rombel->id }}" value="Wali pengganti" />
                                <select id="wali-{{ $rombel->id }}" name="wali[{{ $rombel->id }}]" data-rombel="{{ $rombel->id }}" class="pilih-wali mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                                    <option value="">— Pilih pengganti —</option>
                                    @foreach ($calon[$rombel->id] as $pengganti)
                                        <option value="{{ $pengganti->id }}" @selected(old('wali.'.$rombel->id) == $pengganti->id)>{{ $pengganti->name }}</option>
                                    @endforeach
                                    <option value="baru" @selected(old('wali.'.$rombel->id) === 'baru')>+ Daftarkan guru baru</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('wali.'.$rombel->id)" />
                            </div>
                            <div id="baru-{{ $rombel->id }}" class="mt-3 grid sm:grid-cols-2 gap-3 {{ old('wali.'.$rombel->id) === 'baru' ? '' : 'hidden' }}">
                                <div>
                                    <x-input-label for="baru-nama-{{ $rombel->id }}" value="Nama" />
                                    <x-text-input id="baru-nama-{{ $rombel->id }}" name="baru[{{ $rombel->id }}][nama]" type="text" class="mt-1 block w-full" :value="old('baru.'.$rombel->id.'.nama')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('baru.'.$rombel->id.'.nama')" />
                                </div>
                                <div>
                                    <x-input-label for="baru-username-{{ $rombel->id }}" value="Username" />
                                    <x-text-input id="baru-username-{{ $rombel->id }}" name="baru[{{ $rombel->id }}][username]" type="text" class="mt-1 block w-full" :value="old('baru.'.$rombel->id.'.username')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('baru.'.$rombel->id.'.username')" />
                                </div>
                                <div>
                                    <x-input-label for="baru-email-{{ $rombel->id }}" value="Email" />
                                    <x-text-input id="baru-email-{{ $rombel->id }}" name="baru[{{ $rombel->id }}][email]" type="email" class="mt-1 block w-full" :value="old('baru.'.$rombel->id.'.email')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('baru.'.$rombel->id.'.email')" />
                                </div>
                                <div>
                                    <x-input-label for="baru-password-{{ $rombel->id }}" value="Kata sandi" />
                                    <x-text-input id="baru-password-{{ $rombel->id }}" name="baru[{{ $rombel->id }}][password]" type="password" class="mt-1 block w-full" />
                                    <x-input-error class="mt-2" :messages="$errors->get('baru.'.$rombel->id.'.password')" />
                                </div>
                                <div class="sm:col-span-2">
                                    <x-input-label for="baru-password-confirmation-{{ $rombel->id }}" value="Konfirmasi kata sandi" />
                                    <x-text-input id="baru-password-confirmation-{{ $rombel->id }}" name="baru[{{ $rombel->id }}][password_confirmation]" type="password" class="mt-1 block w-full" />
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <x-primary-button>Simpan Pengganti</x-primary-button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            document.querySelectorAll('.pilih-wali').forEach(function (el) {
                el.addEventListener('change', function () {
                    var panel = document.getElementById('baru-' + el.dataset.rombel);
                    if (panel) panel.classList.toggle('hidden', el.value !== 'baru');
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
