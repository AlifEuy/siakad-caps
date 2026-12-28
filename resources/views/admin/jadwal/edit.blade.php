<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.jadwal.update', $jadwal) }}" class="space-y-6">
                @csrf
                @method('put')
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="rombel_id" value="Rombel" />
                        <select id="rombel_id" name="rombel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach ($rombels as $row)
                                <option value="{{ $row->id }}" data-tingkat="{{ $row->tingkat }}" @selected(old('rombel_id', $jadwal->rombel_id) == $row->id)>{{ $row->nama }} &middot; {{ $row->tahunAjaran->label_efektif }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('rombel_id')" />
                    </div>
                    <div>
                        <x-input-label for="tahun_ajaran_id" value="Periode" />
                        <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            <option value="{{ $jadwal->tahun_ajaran_id }}">{{ $jadwal->tahunAjaran->label_efektif }}</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('tahun_ajaran_id')" />
                    </div>
                    <div>
                        <x-input-label for="hari" value="Hari" />
                        <select id="hari" name="hari" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach ($hariAktif as $hari)
                                <option value="{{ $hari }}" @selected(old('hari', $jadwal->hari) === $hari) class="capitalize">{{ ucfirst($hari) }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('hari')" />
                    </div>
                    <div>
                        <x-input-label for="jam_mulai" value="Jam Mulai" />
                        <x-text-input id="jam_mulai" name="jam_mulai" type="time" class="mt-1 block w-full" :value="old('jam_mulai', substr($jadwal->jam_mulai, 0, 5))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('jam_mulai')" />
                    </div>
                    <div>
                        <x-input-label for="jam_selesai" value="Jam Selesai" />
                        <x-text-input id="jam_selesai" name="jam_selesai" type="time" class="mt-1 block w-full" :value="old('jam_selesai', substr($jadwal->jam_selesai, 0, 5))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('jam_selesai')" />
                    </div>
                    <div>
                        <x-input-label for="jenis" value="Jenis Kegiatan" />
                        <select id="jenis" name="jenis" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach (\App\Models\Jadwal::LABEL_JENIS as $nilai => $label)
                                <option value="{{ $nilai }}" @selected(old('jenis', $jadwal->jenis) === $nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('jenis')" />
                    </div>
                    <div id="bungkus_mapel" @if(old('jenis', $jadwal->jenis) === 'custom') hidden @endif>
                        <x-input-label for="mapel_id" value="Mata Pelajaran (khusus Mapel)" />
                        <select id="mapel_id" name="mapel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            <option value="">— Tidak ada —</option>
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}" data-dari="{{ $mapel->tingkat_dari }}" data-sampai="{{ $mapel->tingkat_sampai }}" @selected(old('mapel_id', $jadwal->mapel_id) == $mapel->id)>{{ $mapel->kode }} — {{ $mapel->nama }} ({{ $mapel->tingkat_dari }}–{{ $mapel->tingkat_sampai }})</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('mapel_id')" />
                    </div>
                    <div id="bungkus_kegiatan" @unless(old('jenis', $jadwal->jenis) === 'custom') hidden @endunless>
                        <x-input-label for="kegiatan" value="Nama Kegiatan (cth: Upacara, Ngaji)" />
                        <x-text-input id="kegiatan" name="kegiatan" type="text" maxlength="50" class="mt-1 block w-full" :value="old('kegiatan', $jadwal->kegiatan)" />
                        <x-input-error class="mt-2" :messages="$errors->get('kegiatan')" />
                    </div>
                    <div>
                        <x-input-label for="pengajar_user_id" value="Pengajar (kosongkan untuk Istirahat/Custom)" />
                        <select id="pengajar_user_id" name="pengajar_user_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            <option value="">— Tidak ada —</option>
                            @foreach ($pengajars as $guru)
                                <option value="{{ $guru->id }}" @selected(old('pengajar_user_id', $jadwal->pengajar_user_id) == $guru->id)>{{ $guru->name }} ({{ \App\Support\Peran::label($guru->role) }})</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('pengajar_user_id')" />
                    </div>
                </div>
                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Ketentuan Jadwal</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Rentang waktu tidak boleh tumpang tindih dalam satu rombel.</li>
                <li>Satu guru tidak bisa mengajar dua rombel di waktu yang sama.</li>
                <li>Hari libur mingguan tidak bisa dijadwalkan.</li>
                <li>Mapel mengikuti tingkat rombel (cth: tanpa Coding di kelas 3).</li>
                <li>Custom untuk kegiatan bebas (cth: Upacara, Ngaji); pengajar boleh dikosongkan.</li>
            </ul>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var rombel = document.getElementById('rombel_id');
            var jenis = document.getElementById('jenis');
            var bungkusMapel = document.getElementById('bungkus_mapel');
            var mapel = document.getElementById('mapel_id');
            var bungkusKegiatan = document.getElementById('bungkus_kegiatan');
            var muatAwal = true;

            function saringMapel() {
                var tingkat = rombel && rombel.selectedOptions.length
                    ? parseInt(rombel.selectedOptions[0].dataset.tingkat, 10)
                    : NaN;

                Array.prototype.forEach.call(mapel.options, function (opsi) {
                    if (!opsi.value) return;
                    var cocok = !isNaN(tingkat)
                        && tingkat >= parseInt(opsi.dataset.dari, 10)
                        && tingkat <= parseInt(opsi.dataset.sampai, 10);
                    opsi.hidden = !cocok;
                });

                var terpilih = mapel.selectedOptions.length ? mapel.selectedOptions[0] : null;
                if (terpilih && terpilih.hidden) {
                    if (muatAwal) terpilih.hidden = false;
                    else mapel.value = '';
                }
                muatAwal = false;
            }

            function alihJenis() {
                var custom = jenis.value === 'custom';
                bungkusMapel.hidden = custom;
                bungkusKegiatan.hidden = !custom;
            }

            if (rombel) rombel.addEventListener('change', saringMapel);
            if (jenis) jenis.addEventListener('change', alihJenis);
            saringMapel();
            alihJenis();
        });
    </script>
    @endpush
</x-app-layout>
