<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.cp.update', $cp) }}" class="space-y-6">
                @csrf
                @method('put')
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="mapel_id" value="Mata Pelajaran" />
                        <select id="mapel_id" name="mapel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}" @selected(old('mapel_id', $cp->mapel_id) == $mapel->id)>{{ $mapel->kode }} — {{ $mapel->nama }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('mapel_id')" />
                    </div>
                    <div>
                        <x-input-label for="fase" value="Fase" />
                        <select id="fase" name="fase" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach (['A' => 'A (kls 1–2)', 'B' => 'B (kls 3–4)', 'C' => 'C (kls 5–6)'] as $nilai => $label)
                                <option value="{{ $nilai }}" @selected(old('fase', $cp->fase) === $nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('fase')" />
                    </div>
                </div>
                <div>
                    <x-input-label for="teks" value="Teks Capaian Pembelajaran" />
                    <textarea id="teks" name="teks" rows="4" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('teks', $cp->teks) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('teks')" />
                </div>
                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">CP BSKAP</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Disalin dari dokumen CP BSKAP 032/2024 per mapel per fase.</li>
                <li>Hanya referensi penulisan TP; tidak dinilai langsung.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
