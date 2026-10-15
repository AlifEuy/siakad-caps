<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="lg:col-span-3 space-y-4">
            @if (session('kredensial'))
                <div class="rounded-xl bg-secondary-container text-on-secondary-container p-6 shadow">
                    <p class="font-bold text-[15px]">Akun Orang Tua diterbitkan — teruskan manual ke wali murid:</p>
                    <p class="mt-2 text-sm">Username: <strong>{{ session('kredensial')['username'] }}</strong></p>
                    <p class="text-sm">Password: <strong>{{ session('kredensial')['password'] }}</strong></p>
                </div>
            @endif

            <div class="bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[20px] font-bold text-on-surface">{{ $pendaftar->nama }}</p>
                        <p class="text-[13px] text-on-surface-variant">{{ $pendaftar->no_registrasi ?? 'Draf' }} &middot; Jalur {{ ucfirst($pendaftar->jalur) }} &middot; {{ $pendaftar->periode->nama }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-[11px] font-bold">{{ $pendaftar->status }}</span>
                </div>

                <dl class="mt-4 grid sm:grid-cols-2 gap-x-6 gap-y-2 text-[13px]">
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">NIK</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->nik }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Lahir</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->tempat_lahir }}, {{ $pendaftar->tanggal_lahir->format('d/m/Y') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Usia per 1 Juli</dt><dd class="font-semibold text-on-surface">{{ floor($pendaftar->usiaBulanPerJuli() / 12) }} th {{ $pendaftar->usiaBulanPerJuli() % 12 }} bl ({{ $pendaftar->labelPrioritas() }})</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Jarak</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->jarak_meter !== null ? number_format($pendaftar->jarak_meter).' m' : '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Orang Tua</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->ortu_nama }} ({{ $pendaftar->ortu_kontak }})</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Berkas</dt><dd class="font-semibold text-on-surface">{{ collect([$pendaftar->dok_kk, $pendaftar->dok_akta, $pendaftar->dok_foto])->filter()->count() }} / 3</dd></div>
                </dl>
                @if ($pendaftar->catatan_verifikasi)
                    <p class="mt-3 rounded-xl bg-surface-container-low px-4 py-3 text-[13px]"><strong>Catatan:</strong> {{ $pendaftar->catatan_verifikasi }}</p>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            @if ($pendaftar->status === 'menunggu_verifikasi')
                <div class="bg-surface-container-lowest rounded-xl shadow p-6">
                    <h3 class="font-bold text-on-surface text-[15px]">Verifikasi Berkas</h3>
                    <form method="post" action="{{ route('admin.ppdb-pendaftar.verifikasi', $pendaftar) }}" class="mt-4 space-y-4">
                        @csrf
                        @method('patch')
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 text-sm"><input type="radio" name="hasil" value="terverifikasi" checked class="text-primary"> Terima</label>
                            <label class="flex items-center gap-2 text-sm"><input type="radio" name="hasil" value="ditolak" class="text-primary"> Tolak</label>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('hasil')" />
                        <div>
                            <x-input-label for="catatan_verifikasi" value="Catatan (wajib bila menolak)" />
                            <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('catatan_verifikasi') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('catatan_verifikasi')" />
                        </div>
                        <x-primary-button>Simpan Verifikasi</x-primary-button>
                    </form>
                </div>
            @endif

            @if ($pendaftar->status === 'lolos' && ! $pendaftar->siswa_id)
                <a href="{{ route('admin.ppdb-pendaftar.daftar-ulang.form', $pendaftar) }}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px]">Daftar Ulang</a>
            @endif

            <div class="bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Alur Berikutnya</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li>Menunggu → verifikasi berkas di sini.</li>
                    <li>Terverifikasi → ikut pengumuman per kuota jalur.</li>
                    <li>Lolos → daftar ulang (NIS, Rombel, akun Ortu).</li>
                    <li>Cadangan → naik bila ada kursi kosong.</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
