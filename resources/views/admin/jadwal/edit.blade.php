<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.jadwal.update', $jadwal) }}" class="space-y-6">
                @csrf
                @method('put')
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="rombel_id" value="Rombel" />
                        <select id="rombel_id" name="rombel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach ($rombels as $row)
                                <option value="{{ $row->id }}" @selected(old('rombel_id', $jadwal->rombel_id) == $row->id)>{{ $row->nama }} &middot; {{ $row->tahunAjaran->nama }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('rombel_id')" />
                    </div>
                    <div>
                        <x-input-label for="tahun_ajaran_id" value="Periode" />
                        <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            <option value="{{ $jadwal->tahun_ajaran_id }}">{{ $jadwal->tahunAjaran->label }}</option>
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
                            @foreach (['mapel' => 'Mapel', 'ngaji' => 'Ngaji', 'upacara' => 'Upacara', 'istirahat' => 'Istirahat'] as $nilai => $label)
                                <option value="{{ $nilai }}" @selected(old('jenis', $jadwal->jenis) === $nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('jenis')" />
                    </div>
                    <div>
                        <x-input-label for="mapel_id" value="Mata Pelajaran (khusus Mapel)" />
                        <select id="mapel_id" name="mapel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            <option value="">— Tidak ada —</option>
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}" @selected(old('mapel_id', $jadwal->mapel_id) == $mapel->id)>{{ $mapel->kode }} — {{ $mapel->nama }} ({{ $mapel->tingkat_dari }}–{{ $mapel->tingkat_sampai }})</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('mapel_id')" />
                    </div>
                    <div>
                        <x-input-label for="pengajar_user_id" value="Pengajar (kosongkan untuk Istirahat)" />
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
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Ketentuan Jadwal</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Rentang waktu tidak boleh tumpang tindih dalam satu rombel.</li>
                <li>Satu guru tidak bisa mengajar dua rombel di waktu yang sama.</li>
                <li>Hari libur mingguan tidak bisa dijadwalkan.</li>
                <li>Mapel mengikuti tingkat rombel (cth: tanpa IPAS di kelas I–II).</li>
            </ul>
        </div>
    </div>
</x-app-layout>
