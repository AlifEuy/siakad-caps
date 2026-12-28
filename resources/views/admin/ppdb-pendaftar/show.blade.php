<x-app-layout>
    @php
        $bisaVerifikasi = in_array($pendaftar->status, [\App\Models\Pendaftar::STATUS_MENUNGGU, \App\Models\Pendaftar::STATUS_PERLU_PERBAIKAN], true);
        $daftarBerkas = [
            ['kk', 'Kartu Keluarga', 'dok_kk', 'badge'],
            ['akta', 'Akta Kelahiran', 'dok_akta', 'description'],
            ['foto', 'Pas Foto', 'dok_foto', 'photo_camera'],
        ];
    @endphp

    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="lg:col-span-3 space-y-4">
            @if (session('kredensial'))
                <div class="rounded-xl bg-secondary-container text-on-secondary-container p-6 shadow">
                    <p class="font-bold text-[15px]">Akun Orang Tua diterbitkan — teruskan manual ke wali murid:</p>
                    <p class="mt-2 text-sm">Username: <strong>{{ session('kredensial')['username'] }}</strong></p>
                    <p class="text-sm">Password: <strong>{{ session('kredensial')['password'] }}</strong></p>
                </div>
            @endif

            <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[20px] font-bold text-on-surface">{{ $pendaftar->nama }}</p>
                        <p class="text-[13px] text-on-surface-variant">{{ $pendaftar->no_registrasi ?? 'Draf' }} &middot; Jalur {{ ucfirst($pendaftar->jalur) }} &middot; {{ $pendaftar->periode->nama }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-[11px] font-bold whitespace-nowrap">{{ $pendaftar->labelStatus() }}</span>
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

            <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
                <h3 class="font-bold text-on-surface text-[15px]">Berkas Pendaftar</h3>
                <div class="mt-4 space-y-3">
                    @foreach ($daftarBerkas as [$jenis, $judul, $kolom, $ikon])
                        @php
                            $status = $pendaftar->statusVerifikasi($jenis);
                            $warna = match ($status) {
                                \App\Models\Pendaftar::VERIF_SESUAI => 'bg-green-100 text-green-800',
                                \App\Models\Pendaftar::VERIF_TIDAK_SESUAI => 'bg-error-container text-on-error-container',
                                default => 'bg-surface-container-high text-on-surface-variant',
                            };
                        @endphp
                        <div class="rounded-xl border border-surface-variant/70 p-4">
                            <div class="flex items-start gap-3">
                                <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-[21px]">{{ $ikon }}</span>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-semibold text-on-surface text-sm">{{ $judul }}</p>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $warna }}">{{ $pendaftar->labelVerifikasi($jenis) }}</span>
                                    </div>
                                    @if ($pendaftar->{$kolom})
                                        <a href="{{ route('admin.ppdb-pendaftar.berkas.lihat', [$pendaftar, $jenis]) }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1 text-[13px] font-semibold text-primary">
                                            <span class="material-symbols-outlined text-[17px]">open_in_new</span>
                                            Lihat berkas
                                        </a>
                                    @else
                                        <p class="mt-1 text-[13px] text-on-surface-variant">Belum diunggah.</p>
                                    @endif
                                    @if ($pendaftar->catatanVerifikasiBerkas($jenis))
                                        <p class="mt-2 rounded-lg bg-error-container/60 px-3 py-2 text-[12px] text-on-error-container">{{ $pendaftar->catatanVerifikasiBerkas($jenis) }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            @if ($bisaVerifikasi)
                <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6">
                    <h3 class="font-bold text-on-surface text-[15px]">Verifikasi per Berkas</h3>
                    <p class="mt-1 text-[12px] text-on-surface-variant">Tandai tiap berkas. Berkas tidak sesuai wajib diberi catatan untuk pendaftar.</p>
                    <form method="post" action="{{ route('admin.ppdb-pendaftar.berkas.simpan', $pendaftar) }}" class="mt-4 space-y-4">
                        @csrf
                        @method('patch')
                        @foreach ($daftarBerkas as [$jenis, $judul])
                            <div class="ui-soft-card rounded-xl bg-surface-container-low p-3">
                                <label for="verif-{{ $jenis }}" class="text-[13px] font-semibold text-on-surface">{{ $judul }}</label>
                                <select id="verif-{{ $jenis }}" name="verif[{{ $jenis }}]" class="mt-1 block w-full border-outline-variant rounded-lg shadow-sm text-sm focus:border-primary focus:ring-primary">
                                    @foreach ([\App\Models\Pendaftar::VERIF_MENUNGGU => 'Menunggu', \App\Models\Pendaftar::VERIF_SESUAI => 'Sesuai', \App\Models\Pendaftar::VERIF_TIDAK_SESUAI => 'Tidak sesuai'] as $nilai => $label)
                                        <option value="{{ $nilai }}" @selected(old('verif.'.$jenis, $pendaftar->statusVerifikasi($jenis)) === $nilai)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('verif.'.$jenis)" />
                                <textarea name="catatan[{{ $jenis }}]" rows="2" placeholder="Catatan untuk berkas ini (wajib bila tidak sesuai)" class="mt-2 block w-full border-outline-variant rounded-lg shadow-sm text-sm focus:border-primary focus:ring-primary">{{ old('catatan.'.$jenis, $pendaftar->catatanVerifikasiBerkas($jenis)) }}</textarea>
                                <x-input-error class="mt-1" :messages="$errors->get('catatan.'.$jenis)" />
                            </div>
                        @endforeach
                        <x-primary-button>Simpan Status Berkas</x-primary-button>
                    </form>
                </div>

                <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6">
                    <h3 class="font-bold text-on-surface text-[15px]">Keputusan Verifikasi</h3>
                    <form method="post" action="{{ route('admin.ppdb-pendaftar.verifikasi', $pendaftar) }}" class="mt-4 space-y-4">
                        @csrf
                        @method('patch')
                        <div class="space-y-2 text-sm">
                            <label class="flex items-start gap-2"><input type="radio" name="hasil" value="terverifikasi" checked class="mt-0.5 text-primary"> <span><strong>Terima</strong><br><span class="text-[12px] text-on-surface-variant">Semua berkas harus sudah ditandai sesuai.</span></span></label>
                            <label class="flex items-start gap-2"><input type="radio" name="hasil" value="perlu_perbaikan" class="mt-0.5 text-primary"> <span><strong>Minta Perbaikan</strong><br><span class="text-[12px] text-on-surface-variant">Minimal satu berkas ditandai tidak sesuai.</span></span></label>
                            <label class="flex items-start gap-2"><input type="radio" name="hasil" value="ditolak" class="mt-0.5 text-primary"> <span><strong>Tolak</strong><br><span class="text-[12px] text-on-surface-variant">Pendaftaran tidak bisa dilanjutkan.</span></span></label>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('hasil')" />
                        <div>
                            <x-input-label for="catatan_verifikasi" value="Catatan umum (wajib bila menolak)" />
                            <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('catatan_verifikasi', $pendaftar->catatan_verifikasi) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('catatan_verifikasi')" />
                        </div>
                        <x-primary-button>Simpan Keputusan</x-primary-button>
                    </form>
                </div>
            @endif

            @if ($pendaftar->status === 'lolos' && ! $pendaftar->siswa_id)
                <a href="{{ route('admin.ppdb-pendaftar.daftar-ulang.form', $pendaftar) }}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px]">Daftar Ulang</a>
            @endif

            @if ($pendaftar->status === 'cadangan')
                <form method="post" action="{{ route('admin.ppdb-pendaftar.promosi', $pendaftar) }}" data-konfirmasi="Kuota jalur {{ ucfirst($pendaftar->jalur) }} tersisa {{ $sisaKuota }} kursi." data-judul="Promosikan ke lolos?" data-ya="Ya, Promosikan" data-varian="utama">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px]">Promosikan ke Lolos</button>
                </form>
            @endif

            <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                    <p class="font-bold text-on-surface text-[14px]">Alur Berikutnya</p>
                </div>
                <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                    <li>Menunggu &rarr; verifikasi tiap berkas di halaman ini.</li>
                    <li>Perlu perbaikan &rarr; pendaftar mengunggah ulang berkas yang ditolak.</li>
                    <li>Terverifikasi &rarr; ikut pengumuman per kuota jalur.</li>
                    <li>Lolos &rarr; daftar ulang (NIS, Rombel, akun Ortu).</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
