<x-app-layout>

    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="lg:col-span-3 bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
            <form method="post" action="{{ route('admin.ppdb-periode.update', $periode) }}" class="space-y-6">
                @csrf
                @method('put')
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="tahun_ajaran_id" value="Tahun Ajaran Tujuan" />
                        <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                            @foreach ($tahun as $row)
                                <option value="{{ $row->id }}" @selected(old('tahun_ajaran_id', $periode->tahun_ajaran_id) == $row->id)>{{ $row->label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('tahun_ajaran_id')" />
                    </div>
                    <div>
                        <x-input-label for="nama" value="Nama (contoh: Gelombang 1)" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $periode->nama)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                        <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai', $periode->tanggal_mulai->format('Y-m-d'))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('tanggal_mulai')" />
                    </div>
                    <div>
                        <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                        <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="old('tanggal_selesai', $periode->tanggal_selesai->format('Y-m-d'))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('tanggal_selesai')" />
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <x-input-label for="kuota" value="Kuota Total" />
                        <x-text-input id="kuota" name="kuota" type="number" min="1" class="mt-1 block w-full" :value="old('kuota', $periode->kuota)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('kuota')" />
                    </div>
                    <div>
                        <x-input-label for="kuota_zonasi" value="Zonasi" />
                        <x-text-input id="kuota_zonasi" name="kuota_zonasi" type="number" min="0" class="mt-1 block w-full" :value="old('kuota_zonasi', $periode->kuota_zonasi)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('kuota_zonasi')" />
                    </div>
                    <div>
                        <x-input-label for="kuota_afirmasi" value="Afirmasi" />
                        <x-text-input id="kuota_afirmasi" name="kuota_afirmasi" type="number" min="0" class="mt-1 block w-full" :value="old('kuota_afirmasi', $periode->kuota_afirmasi)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('kuota_afirmasi')" />
                    </div>
                    <div>
                        <x-input-label for="kuota_pindah" value="Pindah" />
                        <x-text-input id="kuota_pindah" name="kuota_pindah" type="number" min="0" class="mt-1 block w-full" :value="old('kuota_pindah', $periode->kuota_pindah)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('kuota_pindah')" />
                    </div>
                </div>
                <p id="sisa-kuota" class="text-[13px] text-on-surface-variant"></p>
                <div>
                    <x-input-label for="usia_minimal_tahun" value="Usia Minimal (tahun, per 1 Juli)" />
                    <x-text-input id="usia_minimal_tahun" name="usia_minimal_tahun" type="number" min="4" max="10" class="mt-1 block w-full" :value="old('usia_minimal_tahun', $periode->usia_minimal_tahun)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('usia_minimal_tahun')" />
                </div>
                    <x-primary-button>Simpan</x-primary-button>
                </form>
            </div>
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Ketentuan Periode</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li>Jumlah kuota jalur tidak boleh melebihi kuota total.</li>
                    <li>Usia minimal dihitung per 1 Juli tahun masuk.</li>
                    <li>Periode berisi pendaftar tidak bisa dihapus.</li>
                    <li>Seleksi: usia lalu jarak dalam kuota jalur, tanpa tes akademik.</li>
                </ul>
            </div>
        </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var total = document.getElementById('kuota');
            var jalur = ['kuota_zonasi', 'kuota_afirmasi', 'kuota_pindah'].map(function (id) {
                return document.getElementById(id);
            });
            var info = document.getElementById('sisa-kuota');

            function angka(el) {
                var n = parseInt(el && el.value, 10);
                return isNaN(n) ? 0 : n;
            }

            function perbarui() {
                var maks = angka(total);
                var jumlah = 0;
                jalur.forEach(function (el) { jumlah += angka(el); });
                var sisa = maks - jumlah;

                info.textContent = 'Sisa kuota: ' + sisa + ' dari ' + maks;
                info.classList.toggle('text-error', sisa < 0);
                info.classList.toggle('text-on-surface-variant', sisa >= 0);

                jalur.forEach(function (el) {
                    el.max = Math.max(0, maks - (jumlah - angka(el)));
                });
            }

            [total].concat(jalur).forEach(function (el) {
                if (el) el.addEventListener('input', perbarui);
            });
            perbarui();
        });
    </script>
    @endpush
</x-app-layout>
