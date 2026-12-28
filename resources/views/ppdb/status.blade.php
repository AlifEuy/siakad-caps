<x-ppdb-layout>
    <div class="max-w-3xl mx-auto">
    <h1 class="text-headline-lg text-on-surface tracking-tight">Cek Status Pendaftaran</h1>
    <p class="mt-1 text-on-surface-variant text-[15px]">Masukkan nomor registrasi dan tanggal lahir calon siswa.</p>

    @if (session('status') === 'berkas-perbaikan-dikirim')
        <div class="mt-4 rounded-xl bg-primary-fixed text-on-primary-fixed-variant px-4 py-3 text-[13px] font-semibold" role="status">
            Berkas perbaikan berhasil dikirim. Tunggu verifikasi ulang panitia.
        </div>
    @elseif (session('status') === 'tidak-ada-perbaikan')
        <div class="ui-soft-card mt-4 rounded-xl bg-surface-container-low text-on-surface-variant px-4 py-3 text-[13px]" role="status">
            Tidak ada berkas yang perlu diperbaiki.
        </div>
    @endif

    <form method="post" action="{{ route('ppdb.status.periksa') }}" class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow space-y-5">
        @csrf
        <div>
            <x-input-label for="no_registrasi" value="Nomor Registrasi PPDB" />
            <x-text-input id="no_registrasi" name="no_registrasi" type="text" class="mt-1 block w-full" :value="old('no_registrasi')" required placeholder="cth: PPDB-2026-SD01-0849" />
            <x-input-error class="mt-2" :messages="$errors->get('no_registrasi')" />
        </div>
        <div>
            <x-input-label for="tanggal_lahir" value="Tanggal Lahir Siswa" />
            <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir')" required />
            <x-input-error class="mt-2" :messages="$errors->get('tanggal_lahir')" />
        </div>
        <button type="submit" class="w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20">Periksa Status</button>
    </form>

    @isset($hasil)
        <div class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow">
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold flex-shrink-0">
                    {{ strtoupper(mb_substr($hasil->nama, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-on-surface text-[15px]">{{ $hasil->nama }}</p>
                    <p class="text-[12px] text-on-surface-variant">{{ $hasil->no_registrasi }}</p>
                </div>
                <span class="ml-auto px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-bold">{{ ucfirst($hasil->jalur) }}</span>
            </div>

            <div class="ui-soft-card mt-4 rounded-xl bg-surface-container-low px-4 py-3 text-[13px] font-semibold text-primary">
                {{ ['menunggu_verifikasi' => 'Menunggu Verifikasi Berkas', 'perlu_perbaikan' => 'Berkas Perlu Diperbaiki', 'terverifikasi' => 'Lolos Verifikasi Berkas — menunggu pengumuman', 'lolos' => 'Dinyatakan Lolos — segera daftar ulang', 'cadangan' => 'Masuk Daftar Cadangan', 'ditolak' => 'Belum Berhasil — lihat catatan', 'daftar_ulang' => 'Sudah Daftar Ulang'][$hasil->status] ?? $hasil->status }}
                @if ($hasil->status === 'ditolak' && $hasil->catatan_verifikasi)
                    <span class="block mt-1 font-normal text-on-surface-variant">{{ $hasil->catatan_verifikasi }}</span>
                @endif
            </div>

            @if ($hasil->status === 'perlu_perbaikan')
                <div class="mt-3 rounded-xl bg-error-container/60 p-4">
                    <p class="text-[13px] font-bold text-on-error-container">Berkas yang perlu diperbaiki</p>
                    <ul class="mt-2 space-y-2 text-[13px] text-on-error-container">
                        @foreach (\App\Models\Pendaftar::BERKAS as $jenis => $kolom)
                            @if ($hasil->statusVerifikasi($jenis) === \App\Models\Pendaftar::VERIF_TIDAK_SESUAI)
                                <li>
                                    <strong>{{ ['kk' => 'Kartu Keluarga', 'akta' => 'Akta Kelahiran', 'foto' => 'Pas Foto'][$jenis] }}</strong>
                                    @if ($hasil->catatanVerifikasiBerkas($jenis))
                                        — {{ $hasil->catatanVerifikasiBerkas($jenis) }}
                                    @endif
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    <a href="{{ route('ppdb.perbaikan') }}" class="mt-4 inline-flex items-center justify-center gap-2 w-full py-3 rounded-full bg-primary-container text-on-primary font-semibold text-[14px]">Perbaiki Berkas Sekarang</a>
                </div>
            @endif

            @isset($peringkat)
                <div class="mt-3 grid grid-cols-2 gap-3 text-center">
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-3">
                        <p class="text-[11px] text-on-surface-variant">Peringkat Sementara</p>
                        <p class="text-[17px] font-bold text-primary">Urutan {{ $peringkat['urutan'] }}</p>
                    </div>
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-3">
                        <p class="text-[11px] text-on-surface-variant">Kuota Jalur</p>
                        <p class="text-[17px] font-bold text-on-surface">{{ $peringkat['kuota'] }}</p>
                    </div>
                </div>
            @endisset

            <div class="mt-5">
                <p class="font-bold text-on-surface text-[15px]">Progres Tahapan Seleksi</p>
                <ol class="mt-3 space-y-0">
                    @foreach ($tahapan as $tahap)
                        <li class="flex gap-3">
                            <div class="flex flex-col items-center">
                                <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-bold flex-shrink-0 {{ $tahap['selesai'] ? 'bg-primary text-on-primary' : ($tahap['aktif'] ? 'bg-primary-fixed text-primary' : 'bg-surface-container-high text-outline') }}">
                                    {{ $tahap['selesai'] ? '✓' : $loop->iteration }}
                                </span>
                                @if (! $loop->last)
                                    <span class="w-0.5 flex-1 {{ $tahap['selesai'] ? 'bg-primary' : 'bg-surface-container-high' }}"></span>
                                @endif
                            </div>
                            <div class="pb-5">
                                <p class="text-sm font-bold {{ $tahap['aktif'] ? 'text-primary' : 'text-on-surface' }}">{{ $tahap['judul'] }}</p>
                                <p class="text-[12px] text-on-surface-variant">{{ $tahap['deskripsi'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    @endisset
    </div>
</x-ppdb-layout>
