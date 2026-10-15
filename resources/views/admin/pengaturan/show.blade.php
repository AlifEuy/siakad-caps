<x-app-layout>

    <div class="w-full">
        <form method="post" action="{{ route('admin.pengaturan.update') }}" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="grid xl:grid-cols-5 gap-4 items-start">
                <div class="xl:col-span-3 bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
                    <div class="flex items-center gap-2.5 mb-6">
                        <span class="material-symbols-outlined text-primary text-[22px]">location_city</span>
                        <h3 class="font-bold text-on-surface text-[17px]">Profil Sekolah</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="sm:col-span-2">
                                <x-input-label for="nama_sekolah" value="Nama Sekolah" />
                                <x-text-input id="nama_sekolah" name="nama_sekolah" type="text" class="mt-1 block w-full" :value="old('nama_sekolah', $pengaturan->nama_sekolah)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('nama_sekolah')" />
                            </div>
                            <div>
                                <x-input-label for="npsn" value="NPSN (8 digit)" />
                                <x-text-input id="npsn" name="npsn" type="text" inputmode="numeric" class="mt-1 block w-full" :value="old('npsn', $pengaturan->npsn)" placeholder="cth: 20104521" />
                                <x-input-error class="mt-2" :messages="$errors->get('npsn')" />
                            </div>
                            <div>
                                <x-input-label for="kepala_sekolah" value="Kepala Sekolah" />
                                <x-text-input id="kepala_sekolah" name="kepala_sekolah" type="text" class="mt-1 block w-full" :value="old('kepala_sekolah', $pengaturan->kepala_sekolah)" />
                                <x-input-error class="mt-2" :messages="$errors->get('kepala_sekolah')" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="alamat" value="Alamat" />
                            <textarea id="alamat" name="alamat" rows="3" placeholder="Jalan, nomor, kelurahan, kecamatan, kota" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('alamat', $pengaturan->alamat) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                        </div>
                        <div>
                            <x-input-label for="logo" value="Logo Sekolah" />
                            <div class="mt-1 flex items-center gap-4 rounded-xl bg-surface-container-low p-4">
                                @if ($pengaturan->logo_path)
                                    <img src="{{ Storage::url($pengaturan->logo_path) }}" alt="Logo sekolah" class="h-16 w-16 rounded-xl object-cover shadow-sm flex-shrink-0">
                                @else
                                    <div class="h-16 w-16 rounded-xl bg-primary-fixed text-primary flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-[28px]">school</span>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <input id="logo" name="logo" type="file" accept="image/*" class="block w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:text-[13px] file:font-semibold hover:file:bg-secondary-fixed">
                                    <p class="mt-1 text-[12px] text-outline">Gambar, maks 2 MB. Tampil di login dan kop rapor.</p>
                                </div>
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('logo')" />
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-2 space-y-4">
                    <div class="bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
                        <div class="flex items-center gap-2.5 mb-6">
                            <span class="material-symbols-outlined text-primary text-[22px]">schedule</span>
                            <h3 class="font-bold text-on-surface text-[17px]">Hari &amp; Jam</h3>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <x-input-label for="hari_libur" value="Hari Libur Mingguan" />
                                <select id="hari_libur" name="hari_libur" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                                    @foreach (['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat (madrasah)', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu'] as $nilai => $label)
                                        <option value="{{ $nilai }}" @selected(old('hari_libur', $pengaturan->hari_libur) === $nilai)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-[12px] text-outline">Jadwal dan absensi tidak bisa dibuat di hari ini.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('hari_libur')" />
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="jam_masuk" value="Jam Masuk" />
                                    <x-text-input id="jam_masuk" name="jam_masuk" type="time" class="mt-1 block w-full" :value="old('jam_masuk', $pengaturan->jam_masuk)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('jam_masuk')" />
                                </div>
                                <div>
                                    <x-input-label for="jam_pulang" value="Jam Pulang" />
                                    <x-text-input id="jam_pulang" name="jam_pulang" type="time" class="mt-1 block w-full" :value="old('jam_pulang', $pengaturan->jam_pulang)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('jam_pulang')" />
                                </div>
                            </div>
                            <p class="rounded-xl bg-surface-container-low px-4 py-3 text-[13px] text-on-surface-variant">Lewat jam pulang, presensi harian terkunci otomatis dan hanya Admin yang bisa membukanya.</p>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl shadow p-6 flex items-center gap-4">
                        <button type="submit" class="flex-1 py-3 px-6 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20 hover:bg-primary transition-all">Simpan Pengaturan</button>
                        @if (session('status') === 'pengaturan-disimpan')
                            <p class="text-sm text-on-surface-variant flex-shrink-0">Tersimpan.</p>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
