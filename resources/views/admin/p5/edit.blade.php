<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.p5.update', $projek) }}" class="space-y-6">
                @csrf
                @method('put')
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="tahun_ajaran_id" value="Tahun Ajaran" />
                        <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach ($tahuns as $tahun)
                                <option value="{{ $tahun->id }}" @selected(old('tahun_ajaran_id', $projek->tahun_ajaran_id) == $tahun->id)>{{ $tahun->label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('tahun_ajaran_id')" />
                    </div>
                    <div>
                        <x-input-label for="tema" value="Tema" />
                        <select id="tema" name="tema" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach (\App\Models\ProjekP5::TEMA as $nilai => $label)
                                <option value="{{ $nilai }}" @selected(old('tema', $projek->tema) === $nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('tema')" />
                    </div>
                </div>
                <div>
                    <x-input-label for="judul" value="Judul / Topik" />
                    <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul', $projek->judul)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('judul')" />
                </div>
                <div>
                    <x-input-label for="deskripsi" value="Deskripsi singkat (opsional)" />
                    <textarea id="deskripsi" name="deskripsi" rows="2" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('deskripsi', $projek->deskripsi) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
                </div>
                <div>
                    <x-input-label for="pembina_user_id" value="Pembina (opsional)" />
                    <select id="pembina_user_id" name="pembina_user_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                        <option value="">— Tanpa pembina khusus —</option>
                        @foreach ($pembinas as $guru)
                            <option value="{{ $guru->id }}" @selected(old('pembina_user_id', $projek->pembina_user_id) == $guru->id)>{{ $guru->name }} ({{ \App\Support\Peran::label($guru->role) }})</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('pembina_user_id')" />
                </div>

                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Projek P5</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>2–3 projek per tahun ajaran dengan tema berbeda.</li>
                <li>Pembina menilai semua rombel; wali menilai rombelnya.</li>
                <li>Predikat: MB / SB / BSH / SAB + deskripsi singkat.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
