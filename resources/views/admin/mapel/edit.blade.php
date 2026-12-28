<x-app-layout>


    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <form method="post" action="{{ route('admin.mapel.update', $mapel) }}" class="space-y-6">
                    @csrf
                    @method('put')
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="kode" value="Kode (cth: MTK)" />
                            <x-text-input id="kode" name="kode" type="text" class="mt-1 block w-full uppercase" :value="old('kode', $mapel->kode)" required maxlength="20" />
                            <x-input-error class="mt-2" :messages="$errors->get('kode')" />
                        </div>
                        <div>
                            <x-input-label for="nama" value="Nama" />
                            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $mapel->nama)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="tingkat_dari" value="Dari Kelas" />
                            <x-text-input id="tingkat_dari" name="tingkat_dari" type="number" min="1" max="6" class="mt-1 block w-full" :value="old('tingkat_dari', $mapel->tingkat_dari)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tingkat_dari')" />
                        </div>
                        <div>
                            <x-input-label for="tingkat_sampai" value="Sampai Kelas" />
                            <x-text-input id="tingkat_sampai" name="tingkat_sampai" type="number" min="1" max="6" class="mt-1 block w-full" :value="old('tingkat_sampai', $mapel->tingkat_sampai)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tingkat_sampai')" />
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_mulok" value="1" @checked(old('is_mulok', $mapel->is_mulok)) class="rounded border-outline-variant">
                        <span class="text-sm">Muatan Lokal</span>
                    </label>
                    <div>
                        <x-primary-button>Simpan</x-primary-button>
                    </div>
                </form>
            </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Aturan Merdeka</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>IPAS mulai kelas III; tanpa IPAS di kelas I–II.</li>
                <li>Bahasa Inggris wajib kelas III–VI.</li>
                <li>Koding &amp; KA pilihan kelas V–VI.</li>
                <li>Centang Mulok untuk muatan lokal.</li>
            </ul>
        </div>
</x-app-layout>
