<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.siswa.proses') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div>
                    <x-input-label for="berkas" value="Berkas XLSX (maks 2 MB)" />
                    <label for="berkas" class="mt-1 flex cursor-pointer items-center gap-3 rounded-xl border border-dashed border-outline-variant bg-surface-container-low px-4 py-3 hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-primary text-[24px]">upload_file</span>
                        <span class="min-w-0">
                            <span id="nama-berkas" class="block truncate text-sm font-semibold text-on-surface">Pilih berkas…</span>
                            <span class="block text-[12px] text-on-surface-variant">Gunakan template XLSX agar kolom terbaca benar</span>
                        </span>
                    </label>
                    <input id="berkas" name="berkas" type="file" accept=".xlsx" required class="sr-only">
                    <x-input-error class="mt-2" :messages="$errors->get('berkas')" />
                </div>

                <x-primary-button>Impor</x-primary-button>
            </form>

            @if ($hasil)
                <div class="ui-soft-card mt-6 rounded-xl bg-surface-container-low p-4">
                    <p class="font-bold text-on-surface text-[15px]">Hasil impor: {{ $hasil['dibuat'] }} dibuat, {{ count($hasil['gagal']) }} gagal</p>
                    @if ($hasil['kredensial'] !== [])
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <p class="text-[13px] font-semibold text-on-surface">Akun ortu baru (minta ortu mengganti sandi):</p>
                            <a href="{{ route('admin.siswa.kredensial') }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-primary text-on-primary text-[12px] font-semibold"><span class="material-symbols-outlined text-[16px]">download</span>Unduh Kredensial</a>
                        </div>
                        <ul class="mt-1 space-y-1 text-[13px] text-on-surface list-disc pl-5">
                            @foreach ($hasil['kredensial'] as $akun)
                                <li>{{ $akun['nama'] }} — {{ $akun['username'] }} / {{ $akun['sandi'] }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($hasil['gagal'] !== [])
                        <p class="mt-2 text-[13px] font-semibold text-on-surface">Baris gagal:</p>
                        <ul class="mt-1 space-y-1 text-[13px] text-error list-disc pl-5">
                            @foreach ($hasil['gagal'] as $baris)
                                <li>Baris {{ $baris['baris'] }} ({{ $baris['nama'] }}): {{ $baris['alasan'] }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            @if ($riwayat->isNotEmpty())
                <div class="mt-6">
                    <p class="font-bold text-on-surface text-[15px]">Riwayat impor</p>
                    <ul class="mt-2 space-y-1 text-[13px] text-on-surface-variant">
                        @foreach ($riwayat as $log)
                            <li>{{ $log->created_at->locale('id')->isoFormat('D MMM YYYY HH:mm') }} — {{ $log->dibuat }} dibuat, {{ $log->gagal }} gagal ({{ $log->user?->name ?? '—' }})</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Impor Siswa</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Unduh <a href="{{ route('admin.siswa.contoh') }}" class="text-primary font-semibold hover:underline">template XLSX</a> lalu isi datanya.</li>
                <li>Kolom: nis (kosong = otomatis), nisn, nama, jk (L/P), tanggal_lahir, alamat, rombel (nama di tahun aktif), ortu_username, ortu_nama.</li>
                <li>ortu_username terisi → ditautkan; kosong + ortu_nama terisi → dibuatkan akun.</li>
                <li>Baris gagal dilaporkan tanpa membatalkan yang berhasil.</li>
            </ul>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var masukan = document.getElementById('berkas');
            var label = document.getElementById('nama-berkas');
            if (!masukan || !label) return;
            masukan.addEventListener('change', function () {
                label.textContent = masukan.files.length > 0 ? masukan.files[0].name : 'Pilih berkas…';
            });
        });
    </script>
    @endpush
</x-app-layout>
