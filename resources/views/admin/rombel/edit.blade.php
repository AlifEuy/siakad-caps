<x-app-layout>


        <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
            <div class="lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <form method="post" action="{{ route('admin.rombel.update', $rombel) }}" class="space-y-6">
                    @csrf
                    @method('put')
                    <div>
                        <x-input-label for="tahun_ajaran_id" value="Tahun Ajaran" />
                        <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                            @foreach ($tahun as $row)
                                <option value="{{ $row->id }}" @selected(old('tahun_ajaran_id', $rombel->tahun_ajaran_id) == $row->id)>{{ $row->nama }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('tahun_ajaran_id')" />
                    </div>
                    <div class="grid sm:grid-cols-3 gap-6">
                        <div>
                            <x-input-label for="tingkat" value="Tingkat" />
                            <x-text-input id="tingkat" name="tingkat" type="number" min="1" max="6" class="mt-1 block w-full" :value="old('tingkat', $rombel->tingkat)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tingkat')" />
                        </div>
                        <div>
                            <x-input-label for="nama" value="Nama (contoh: 1A)" />
                            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $rombel->nama)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                        </div>
                        <div>
                            <x-input-label for="kapasitas" value="Kapasitas" />
                            <x-text-input id="kapasitas" name="kapasitas" type="number" min="1" max="100" class="mt-1 block w-full" :value="old('kapasitas', $rombel->kapasitas)" />
                            <x-input-error class="mt-2" :messages="$errors->get('kapasitas')" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="wali_user_id" value="Wali (Guru Kelas)" />
                        <select id="wali_user_id" name="wali_user_id" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                            @foreach ($wali as $guru)
                                <option value="{{ $guru->id }}" @selected(old('wali_user_id', $rombel->wali_user_id) == $guru->id)>{{ $guru->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('wali_user_id')" />
                    </div>
                    <x-primary-button>Simpan</x-primary-button>
                </form>
            </div>
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Ketentuan Rombel</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li>Wali harus Guru Kelas dan hanya wali satu rombel per tahun ajaran.</li>
                    <li>Nama unik per tingkat per tahun (cth: 1A, 1B).</li>
                    <li>Rombel berisi siswa tidak bisa dihapus.</li>
                </ul>
            </div>
        </div>
</x-app-layout>
