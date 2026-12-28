<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.tahun-ajaran.store') }}" class="space-y-6">
                @csrf
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="tahun_awal" value="Tahun Awal" />
                        <x-text-input id="tahun_awal" name="tahun_awal" type="number" min="2000" max="2099" class="mt-1 block w-full" :value="old('tahun_awal', $tahunMulai)" required />
                    </div>
                    <div>
                        <x-input-label for="nama_display" value="Tahun Ajaran" />
                        <x-text-input id="nama_display" type="text" readonly disabled class="mt-1 block w-full bg-surface-container-low" />
                        <input type="hidden" name="nama" id="nama" value="{{ old('nama') }}">
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    </div>
                </div>
                <div>
                    <x-input-label for="semester_display" value="Semester" />
                    <x-text-input id="semester_display" type="text" readonly disabled class="mt-1 block w-full bg-surface-container-low" />
                    <input type="hidden" name="semester" id="semester" value="{{ old('semester') }}">
                    <x-input-error class="mt-2" :messages="$errors->get('semester')" />
                </div>
                <p id="semester_warning" class="hidden rounded-xl bg-tertiary-fixed text-on-tertiary-fixed px-4 py-3 text-[13px]">Semester Ganjil dan Genap untuk tahun ini sudah ada.</p>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                        <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('tanggal_mulai')" />
                    </div>
                    <div>
                        <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                        <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="old('tanggal_selesai')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('tanggal_selesai')" />
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.tahun-ajaran.index') }}" class="px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Batal</a>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Ketentuan</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Satu baris = satu semester berjalan (cth: 2025/2026 Ganjil).</li>
                <li>Semester terisi otomatis bergantian Ganjil → Genap.</li>
                <li>Hanya satu periode yang aktif dalam satu waktu.</li>
                <li>Rombel dan PPDB mengacu ke baris Ganjil sebagai identitas tahun.</li>
            </ul>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            var sudahAda = @json($sudahAda);
            var inputTahun = document.getElementById('tahun_awal');

            function perbarui() {
                var awal = parseInt(inputTahun.value, 10);
                if (!awal || awal < 2000) return;

                var nama = awal + '/' + (awal + 1);
                var ganjilAda = sudahAda.some(function (r) { return r.nama === nama && r.semester === 'ganjil'; });
                var semester = ganjilAda ? 'genap' : 'ganjil';

                document.getElementById('nama_display').value = nama;
                document.getElementById('nama').value = nama;
                document.getElementById('semester_display').value = semester === 'ganjil' ? 'Ganjil' : 'Genap';
                document.getElementById('semester').value = semester;
                document.getElementById('semester_warning').classList.toggle('hidden', !(ganjilAda && sudahAda.some(function (r) { return r.nama === nama && r.semester === 'genap'; })));

                if (semester === 'ganjil') {
                    document.getElementById('tanggal_mulai').value = awal + '-07-01';
                    document.getElementById('tanggal_selesai').value = (awal + 1) + '-12-31';
                } else {
                    document.getElementById('tanggal_mulai').value = (awal + 1) + '-01-01';
                    document.getElementById('tanggal_selesai').value = (awal + 1) + '-06-30';
                }
            }

            inputTahun.addEventListener('input', perbarui);
            perbarui();
        })();
    </script>
    @endpush
</x-app-layout>
