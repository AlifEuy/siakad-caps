<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.tp.update', $tp) }}" class="space-y-6">
                @csrf
                @method('put')
                <div class="grid sm:grid-cols-3 gap-6">
                    <div>
                        <x-input-label for="mapel_id" value="Mata Pelajaran" />
                        <select id="mapel_id" name="mapel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}" @selected(old('mapel_id', $tp->mapel_id) == $mapel->id)>{{ $mapel->kode }} — {{ $mapel->nama }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('mapel_id')" />
                    </div>
                    <div>
                        <x-input-label for="fase" value="Fase" />
                        <select id="fase" name="fase" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach (['A' => 'A (kls 1–2)', 'B' => 'B (kls 3–4)', 'C' => 'C (kls 5–6)'] as $nilai => $label)
                                <option value="{{ $nilai }}" @selected(old('fase', $tp->fase) === $nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('fase')" />
                    </div>
                    <div>
                        <x-input-label for="urutan" value="Urutan" />
                        <x-text-input id="urutan" name="urutan" type="number" min="1" class="mt-1 block w-full" :value="old('urutan', $tp->urutan)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('urutan')" />
                    </div>
                </div>
                <div>
                    <x-input-label for="kompetensi" value="Kompetensi (TP)" />
                    <textarea id="kompetensi" name="kompetensi" rows="2" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('kompetensi', $tp->kompetensi) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('kompetensi')" />
                </div>
                <div>
                    <x-input-label for="lingkup_materi" value="Lingkup Materi (opsional)" />
                    <textarea id="lingkup_materi" name="lingkup_materi" rows="2" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('lingkup_materi', $tp->lingkup_materi) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('lingkup_materi')" />
                </div>

                <h3 class="font-bold text-on-surface text-[15px] pt-2">KKTP</h3>
                <div>
                    <x-input-label for="ambang" value="Ambang (0–100)" />
                    <x-text-input id="ambang" name="ambang" type="number" min="0" max="100" class="mt-1 block w-full sm:w-40" :value="old('ambang', $tp->kktp?->ambang ?? 70)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('ambang')" />
                </div>
                @foreach ([['perlu_bimbingan', 'Perlu Bimbingan'], ['cukup', 'Cukup'], ['baik', 'Baik'], ['sangat_baik', 'Sangat Baik']] as [$kolom, $label])
                    <div>
                        <x-input-label for="{{ $kolom }}" value="Rubrik {{ $label }}" />
                        <textarea id="{{ $kolom }}" name="{{ $kolom }}" rows="2" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old($kolom, $tp->kktp?->$kolom) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get($kolom)" />
                    </div>
                @endforeach

                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">TP &amp; KKTP</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>TP = unit terkecil penilaian; bebas format mengacu CP.</li>
                <li>Fase harus masuk rentang tingkat mapel.</li>
                <li>KKTP per TP: ambang + rubrik 4 level, tanpa KKM global.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
