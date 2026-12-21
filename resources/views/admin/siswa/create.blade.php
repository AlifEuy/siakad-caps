<x-app-layout>


        <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
            <div class="lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                <h3 class="text-lg font-medium mb-4">Identitas Siswa</h3>
                <form method="post" action="{{ route('admin.siswa.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="nis" value="NIS" />
                            <x-text-input id="nis" name="nis" type="text" class="mt-1 block w-full" :value="old('nis')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nis')" />
                        </div>
                        <div>
                            <x-input-label for="nisn" value="NISN (10 digit)" />
                            <x-text-input id="nisn" name="nisn" type="text" class="mt-1 block w-full" :value="old('nisn')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nisn')" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="nama" value="Nama Lengkap" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    </div>
                    <div>
                        <x-input-label for="foto" value="Foto Siswa (opsional)" />
                        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:text-[13px] file:font-semibold">
                        <p class="mt-1 text-[12px] text-outline">JPG/PNG/WebP, maks 2 MB. Disimpan sebagai WebP maks 600 px.</p>
                        <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="jk" value="Jenis Kelamin" />
                            <select id="jk" name="jk" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                                <option value="L" @selected(old('jk') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jk') === 'P')>Perempuan</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('jk')" />
                        </div>
                        <div>
                            <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                            <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_lahir')" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="alamat" value="Alamat" />
                        <textarea id="alamat" name="alamat" rows="2" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">{{ old('alamat') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                    </div>
                    <div>
                        <x-input-label for="rombel_id" value="Rombel" />
                        <select id="rombel_id" name="rombel_id" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                            <option value="">— Belum ditempatkan —</option>
                            @foreach ($rombel as $row)
                                <option value="{{ $row->id }}" @selected(old('rombel_id') == $row->id)>{{ $row->nama }} ({{ $row->tahunAjaran->nama }})</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('rombel_id')" />
                    </div>

                    <h3 class="text-lg font-medium pt-2">Orang Tua Tertaut</h3>
                    <div>
                        <x-input-label for="ortu_user_id" value="Pilih Akun Ortu (atau isi baru di bawah)" />
                        <select id="ortu_user_id" name="ortu_user_id" class="mt-1 block w-full border-outline-variant rounded-md shadow-sm">
                            <option value="">— Buat akun baru —</option>
                            @foreach ($ortu as $akun)
                                @forelse ($akun->anak as $anak)
                                    <option value="{{ $akun->id }}" @selected(old('ortu_user_id') == $akun->id)>{{ $akun->name }} - {{ $anak->nama }}</option>
                                @empty
                                    <option value="{{ $akun->id }}" @selected(old('ortu_user_id') == $akun->id)>{{ $akun->name }}</option>
                                @endforelse
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('ortu_user_id')" />
                    </div>
                    <div id="ortu-baru">
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="ortu_nama" value="Nama Ortu Baru" />
                            <x-text-input id="ortu_nama" name="ortu_nama" type="text" class="mt-1 block w-full" :value="old('ortu_nama')" />
                            <x-input-error class="mt-2" :messages="$errors->get('ortu_nama')" />
                        </div>
                        <div>
                            <x-input-label for="ortu_username" value="Username Ortu Baru" />
                            <x-text-input id="ortu_username" name="ortu_username" type="text" class="mt-1 block w-full" :value="old('ortu_username')" />
                            <x-input-error class="mt-2" :messages="$errors->get('ortu_username')" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="ortu_email" value="Email Ortu Baru" />
                        <x-text-input id="ortu_email" name="ortu_email" type="email" class="mt-1 block w-full" :value="old('ortu_email')" />
                        <x-input-error class="mt-2" :messages="$errors->get('ortu_email')" />
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="ortu_password" value="Password Ortu Baru" />
                            <x-text-input id="ortu_password" name="ortu_password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error class="mt-2" :messages="$errors->get('ortu_password')" />
                        </div>
                        <div>
                            <x-input-label for="ortu_password_confirmation" value="Konfirmasi Password" />
                            <x-text-input id="ortu_password_confirmation" name="ortu_password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                        </div>
                    </div>
                    </div>

                    <x-primary-button>Simpan</x-primary-button>
                </form>
            </div>
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Ketentuan Siswa</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li>NIS unik per sekolah; NISN 10 digit, boleh kosong dan dilengkapi belakangan.</li>
                    <li>Pilih akun Ortu yang ada, atau isi data baru untuk membuatkan akunnya sekaligus.</li>
                    <li>Status awal selalu Aktif; Nonaktif via tombol daftar, Lulus via kenaikan kelas 6.</li>
                </ul>
            </div>
        </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var pilih = document.getElementById('ortu_user_id');
            var panel = document.getElementById('ortu-baru');
            if (!pilih || !panel) return;

            function segarkan() {
                panel.classList.toggle('hidden', !!pilih.value);
            }

            pilih.addEventListener('change', segarkan);
            segarkan();
        });
    </script>
    @endpush
</x-app-layout>
