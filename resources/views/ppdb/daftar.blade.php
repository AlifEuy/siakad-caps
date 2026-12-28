<x-ppdb-layout>
    @section('lebar', 'max-w-4xl lg:max-w-6xl')
    <h1 class="text-headline-lg text-on-surface tracking-tight">Formulir Pendaftaran</h1>
    <p class="mt-1 text-on-surface-variant text-[15px]">{{ $periode->nama }} &middot; T.A. {{ $periode->tahunAjaran->nama }}</p>

    <div class="mt-6 grid lg:grid-cols-5 gap-4 items-start">
        <div class="lg:col-span-3">
    <div class="mx-auto flex max-w-sm items-start justify-center gap-1 sm:max-w-md sm:gap-2">
        @foreach ([1 => 'Data Anak', 2 => 'Orang Tua', 3 => 'Dokumen'] as $nomor => $label)
            <div class="flex flex-1 flex-col items-center gap-1.5 text-center">
                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-[13px] font-bold {{ $nomor <= $langkah ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant' }}">{{ $nomor }}</span>
                <span class="text-[10px] font-semibold leading-tight sm:text-[12px] {{ $nomor <= $langkah ? 'text-on-surface' : 'text-outline' }}">{{ $label }}</span>
            </div>
        @endforeach
    </div>

    @if ($errors->any())
        <div class="mt-4 rounded-xl bg-error-container text-on-error-container px-4 py-3 text-[13px]" role="alert">
            Periksa kembali isian yang bertanda merah.
        </div>
    @endif

    @if ($langkah === 1)
        <form method="post" action="{{ route('ppdb.daftar.1') }}" class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow space-y-5">
            @csrf
            <div>
                <x-input-label for="nama" value="Nama Lengkap Calon Siswa" />
                <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $draf?->nama)" required placeholder="cth: Andi Ahmad" />
                <x-input-error class="mt-2" :messages="$errors->get('nama')" />
            </div>
            <div>
                <x-input-label for="nik" value="Nomor Induk Kependudukan (NIK, 16 digit)" />
                <x-text-input id="nik" name="nik" type="text" inputmode="numeric" class="mt-1 block w-full" :value="old('nik', $draf?->nik)" required placeholder="16 digit angka sesuai KK" />
                <x-input-error class="mt-2" :messages="$errors->get('nik')" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="tempat_lahir" value="Tempat Lahir" />
                    <x-text-input id="tempat_lahir" name="tempat_lahir" type="text" class="mt-1 block w-full" :value="old('tempat_lahir', $draf?->tempat_lahir)" required placeholder="cth: Probolinggo" />
                    <x-input-error class="mt-2" :messages="$errors->get('tempat_lahir')" />
                </div>
                <div>
                    <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                    <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir', $draf?->tanggal_lahir?->format('Y-m-d'))" required />
                    <x-input-error class="mt-2" :messages="$errors->get('tanggal_lahir')" />
                </div>
            </div>
            <div>
                <x-input-label for="jk" value="Jenis Kelamin" />
                <div class="mt-1 grid grid-cols-2 gap-3">
                    @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $nilai => $label)
                        <label class="flex items-center gap-2 rounded-xl bg-surface-container-low px-4 py-3 text-sm cursor-pointer">
                            <input type="radio" name="jk" value="{{ $nilai }}" @checked(old('jk', $draf?->jk) === $nilai) class="text-primary">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('jk')" />
            </div>
            <div>
                <x-input-label for="agama" value="Agama" />
                <select id="agama" name="agama" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                    @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                        <option value="{{ $agama }}" @selected(old('agama', $draf?->agama) === $agama)>{{ $agama }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('agama')" />
            </div>
            <div>
                <x-input-label value="Pilihan Jalur Pendaftaran" />
                <div class="mt-1 space-y-3">
                    @foreach (['zonasi' => ['Jalur Zonasi Domisili', "Berdasarkan jarak rumah ke sekolah ({$periode->kuota_zonasi} kursi)"], 'afirmasi' => ['Jalur Afirmasi', "KIP/PKH/disabilitas inklusif ({$periode->kuota_afirmasi} kursi)"], 'pindah' => ['Perpindahan Tugas Orang Tua', "Surat penugasan resmi ({$periode->kuota_pindah} kursi)"]] as $nilai => [$judul, $desc])
                        <label class="flex gap-3 rounded-xl bg-surface-container-low px-4 py-3 cursor-pointer">
                            <input type="radio" name="jalur" value="{{ $nilai }}" @checked(old('jalur', $draf?->jalur ?? 'zonasi') === $nilai) class="mt-1 text-primary">
                            <span>
                                <span class="block text-sm font-bold text-on-surface">{{ $judul }}</span>
                                <span class="block text-[12px] text-on-surface-variant">{{ $desc }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('jalur')" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="jarak_meter" value="Jarak Rumah–Sekolah (meter)" />
                    <x-text-input id="jarak_meter" name="jarak_meter" type="number" min="0" class="mt-1 block w-full" :value="old('jarak_meter', $draf?->jarak_meter)" placeholder="cth: 800" />
                    <x-input-error class="mt-2" :messages="$errors->get('jarak_meter')" />
                </div>
                <div>
                    <x-input-label for="alamat" value="Alamat" />
                    <x-text-input id="alamat" name="alamat" type="text" class="mt-1 block w-full" :value="old('alamat', $draf?->alamat)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                </div>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20">Lanjut ke Data Orang Tua</button>
        </form>
    @elseif ($langkah === 2)
        <form method="post" action="{{ route('ppdb.daftar.2') }}" class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow space-y-5">
            @csrf
            <div>
                <x-input-label for="ortu_nama" value="Nama Orang Tua / Wali" />
                <x-text-input id="ortu_nama" name="ortu_nama" type="text" class="mt-1 block w-full" :value="old('ortu_nama', $draf?->ortu_nama)" required />
                <x-input-error class="mt-2" :messages="$errors->get('ortu_nama')" />
            </div>
            <div>
                <x-input-label for="ortu_nik" value="NIK Orang Tua (opsional)" />
                <x-text-input id="ortu_nik" name="ortu_nik" type="text" inputmode="numeric" class="mt-1 block w-full" :value="old('ortu_nik', $draf?->ortu_nik)" />
                <x-input-error class="mt-2" :messages="$errors->get('ortu_nik')" />
            </div>
            <div>
                <x-input-label for="ortu_pekerjaan" value="Pekerjaan (opsional)" />
                <x-text-input id="ortu_pekerjaan" name="ortu_pekerjaan" type="text" class="mt-1 block w-full" :value="old('ortu_pekerjaan', $draf?->ortu_pekerjaan)" />
                <x-input-error class="mt-2" :messages="$errors->get('ortu_pekerjaan')" />
            </div>
            <div>
                <x-input-label for="ortu_kontak" value="Nomor Kontak Aktif" />
                <x-text-input id="ortu_kontak" name="ortu_kontak" type="text" class="mt-1 block w-full" :value="old('ortu_kontak', $draf?->ortu_kontak)" required placeholder="cth: 0812-3456-7890" />
                <x-input-error class="mt-2" :messages="$errors->get('ortu_kontak')" />
            </div>
            <div>
                <x-input-label for="ortu_alamat" value="Alamat Sesuai KTP (opsional)" />
                <textarea id="ortu_alamat" name="ortu_alamat" rows="2" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('ortu_alamat', $draf?->ortu_alamat) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('ortu_alamat')" />
            </div>
            <button type="submit" class="w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20">Lanjut ke Unggah Berkas</button>
        </form>
    @else
        <form method="post" action="{{ route('ppdb.daftar.3') }}" enctype="multipart/form-data" class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow space-y-5">
            @csrf
            @foreach ([['dok_kk', 'Scan Kartu Keluarga (PDF/gambar, maks 4 MB)', '.pdf,.jpg,.jpeg,.png'], ['dok_akta', 'Akta Kelahiran (PDF/gambar, maks 4 MB)', '.pdf,.jpg,.jpeg,.png'], ['dok_foto', 'Pas Foto 3×4 (gambar, maks 2 MB)', '.jpg,.jpeg,.png,.webp']] as [$kolom, $label, $terima])
                <div>
                    <x-input-label for="{{ $kolom }}" value="{{ $label }}" />
                    @if ($draf?->$kolom)
                        <p class="mt-1 text-[12px] text-primary font-semibold">Sudah terunggah — pilih lagi untuk mengganti.</p>
                    @endif
                    <input id="{{ $kolom }}" name="{{ $kolom }}" type="file" accept="{{ $terima }}" class="mt-1 block w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:text-[13px] file:font-semibold">
                    @if ($kolom === 'dok_foto')
                        <p class="mt-1 text-[12px] text-outline">Foto otomatis dikompres ke WebP maksimal 800 px.</p>
                    @endif
                    <x-input-error class="mt-2" :messages="$errors->get($kolom)" />
                </div>
            @endforeach
            <button type="submit" class="w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20">Simpan Berkas</button>
        </form>

        @if (request('lengkap') && $draf?->dok_kk && $draf?->dok_akta && $draf?->dok_foto)
            <form method="post" action="{{ route('ppdb.daftar.kirim') }}" class="mt-4">
                @csrf
                <button type="submit" class="w-full py-3.5 rounded-full bg-primary text-on-primary font-semibold text-[15px] shadow-lg">Kirim Pendaftaran</button>
            </form>
        @endif
    @endif
        </div>
        <aside class="lg:col-span-2 rounded-xl bg-surface-container-lowest p-6 shadow lg:sticky lg:top-20">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Syarat &amp; Bantuan</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Isi data sesuai KK dan akta lahir.</li>
                <li>NIK 16 digit; satu anak satu pendaftaran per periode.</li>
                <li>Usia minimal 6 tahun per 1 Juli tahun masuk.</li>
                <li>Berkas: KK, akta (PDF/gambar), pas foto 3×4.</li>
                <li>Simpan nomor registrasi untuk cek status.</li>
            </ul>
        </aside>
    </div>
</x-ppdb-layout>
