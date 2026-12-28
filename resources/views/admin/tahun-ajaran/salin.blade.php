<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.tahun-ajaran.tempel') }}" class="space-y-6" data-konfirmasi="Struktur rombel, wali, dan jadwal akan disalin. Rombel yang sudah ada dilewati." data-judul="Salin struktur tahun?" data-ya="Ya, Salin" data-varian="utama">
                @csrf
                <div>
                    <x-input-label for="tahun_sumber_id" value="Tahun ajaran sumber" />
                    <select id="tahun_sumber_id" name="tahun_sumber_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                        @foreach ($tahuns as $tahun)
                            <option value="{{ $tahun->id }}" @selected(old('tahun_sumber_id', $tahunAktif?->identitas()->id) == $tahun->id)>{{ $tahun->label_efektif }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('tahun_sumber_id')" />
                </div>
                <div>
                    <x-input-label for="tahun_tujuan_id" value="Tahun ajaran tujuan" />
                    <select id="tahun_tujuan_id" name="tahun_tujuan_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                        @foreach ($tahuns as $tahun)
                            <option value="{{ $tahun->id }}" @selected(old('tahun_tujuan_id') == $tahun->id)>{{ $tahun->label_efektif }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('tahun_tujuan_id')" />
                </div>

                <x-primary-button>Salin Struktur</x-primary-button>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Salin Struktur Tahun</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Menyalin rombel, wali, dan jadwal ke tahun ajaran tujuan.</li>
                <li>Semester Genap memakai struktur tahun yang sama, jadi tidak perlu disalin Ganjil ke Genap.</li>
                <li>Rombel yang sudah ada dilewati, bukan ditimpa.</li>
                <li>Nilai dan data lama tidak berubah.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
