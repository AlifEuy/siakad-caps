<x-app-layout>


        <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
            <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <form method="post" action="{{ route('admin.siswa.update', $siswa) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('put')
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="nis" value="NIS" />
                            <x-text-input id="nis" name="nis" type="text" class="mt-1 block w-full" :value="old('nis', $siswa->nis)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nis')" />
                        </div>
                        <div>
                            <x-input-label for="nisn" value="NISN (10 digit)" />
                            <x-text-input id="nisn" name="nisn" type="text" class="mt-1 block w-full" :value="old('nisn', $siswa->nisn)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nisn')" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="nama" value="Nama Lengkap" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $siswa->nama)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    </div>
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <x-input-label for="foto" value="Foto Siswa" />
                        <div class="mt-2 flex flex-wrap items-center gap-4">
                            @if ($siswa->foto)
                                <img src="{{ Storage::url($siswa->foto) }}" alt="Foto {{ $siswa->nama }}" class="w-16 h-16 rounded-xl object-cover shadow-sm">
                            @else
                                <div class="w-16 h-16 rounded-xl bg-primary-fixed text-primary flex items-center justify-center text-[22px] font-bold">
                                    {{ strtoupper(mb_substr($siswa->nama, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:text-[13px] file:font-semibold">
                                <p class="mt-1 text-[12px] text-outline">Ganti foto dengan JPG/PNG/WebP maks 2 MB. Disimpan sebagai WebP maks 600 px.</p>
                                @if ($siswa->foto)
                                    <label class="mt-2 inline-flex items-center gap-2 text-[13px] text-error">
                                        <input type="checkbox" name="hapus_foto" value="1" @checked(old('hapus_foto')) class="rounded text-error">
                                        Hapus foto saat menyimpan
                                    </label>
                                @endif
                                <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                            </div>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="jk" value="Jenis Kelamin" />
                            <select id="jk" name="jk" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                                <option value="L" @selected(old('jk', $siswa->jk) === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jk', $siswa->jk) === 'P')>Perempuan</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('jk')" />
                        </div>
                        <div>
                            <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                            <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir', $siswa->tanggal_lahir->format('Y-m-d'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_lahir')" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="alamat" value="Alamat" />
                        <textarea id="alamat" name="alamat" rows="2" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">{{ old('alamat', $siswa->alamat) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="rombel_id" value="Rombel" />
                            <select id="rombel_id" name="rombel_id" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                                <option value="">— Belum ditempatkan —</option>
                                @foreach ($rombel as $row)
                                    <option value="{{ $row->id }}" @selected(old('rombel_id', $siswa->rombel_id) == $row->id)>{{ $row->nama }} ({{ $row->tahunAjaran->label_efektif }})</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('rombel_id')" />
                        </div>
                        <div>
                            <x-input-label for="status" value="Status" />
                            <select id="status" name="status" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                                @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected(old('status', $siswa->status) === $nilai)>{{ $label }}</option>
                                @endforeach
                                @if ($siswa->status === 'lulus')
                                    <option value="lulus" @selected(old('status', $siswa->status) === 'lulus')>Lulus (riwayat)</option>
                                @endif
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="ortu_user_id" value="Orang Tua Tertaut" />
                        <select id="ortu_user_id" name="ortu_user_id" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                            <option value="">— Tanpa tautan —</option>
                            @foreach ($ortu as $akun)
                                @forelse ($akun->anak as $anak)
                                    <option value="{{ $akun->id }}" @selected(old('ortu_user_id', $siswa->ortu_user_id) == $akun->id)>{{ $akun->name }} - {{ $anak->nama }}</option>
                                @empty
                                    <option value="{{ $akun->id }}" @selected(old('ortu_user_id', $siswa->ortu_user_id) == $akun->id)>{{ $akun->name }}</option>
                                @endforelse
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('ortu_user_id')" />
                    </div>
                    <x-primary-button>Simpan</x-primary-button>
                </form>
            </div>
            <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Ketentuan Siswa</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li>NIS unik per sekolah; NISN 10 digit, boleh kosong dan dilengkapi belakangan.</li>
                    <li>Mengganti tautan Ortu tidak membuat akun baru — pilih dari daftar.</li>
                    <li>Status pindah/keluar/lulus diisi lewat Kenaikan &amp; Kelulusan.</li>
                </ul>
            </div>
        </div>
</x-app-layout>
