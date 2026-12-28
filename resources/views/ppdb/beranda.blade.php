<x-ppdb-layout>
    <section class="ui-page-hero ui-ppdb-hero !p-2">
        <div class="ui-ppdb-intro">
            <div><span class="ui-hero-kicker"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">school</span>Penerimaan Peserta Didik Baru</span></div>
            <h1 data-ui-flap>Langkah kecil hari ini,<br>masa depan yang berarti.</h1>
            <p>Selamat datang di {{ $pengaturan->nama_sekolah ?: 'SD Negeri' }}. Mulai perjalanan belajar anak Anda melalui pendaftaran yang mudah dan terarah.</p>
            <div class="ui-hero-actions mt-6">
                @if ($periode)
                    <a href="{{ route('ppdb.daftar') }}" class="ui-hero-action">Daftar Sekarang<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                @else
                    <a href="{{ route('ppdb.alur') }}" class="ui-hero-action">Pelajari Alur Pendaftaran<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                @endif
                <a href="{{ route('ppdb.status') }}" class="inline-flex items-center gap-2 text-white font-semibold text-sm px-3 py-3">Cek Status<span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="ui-ppdb-image">
            <img src="{{ asset('images/login-school-3d.jpg') }}?v=2" alt="Ilustrasi lingkungan Sekolah Dasar yang ramah dan cerah" fetchpriority="high" decoding="async">
            <div class="ui-ppdb-image-caption"><span class="block text-[11px] uppercase tracking-widest text-blue-100 mb-1">Bersama tumbuh dan belajar</span>Awal cerita hebat anak Anda.</div>
        </div>
    </section>

    <div class="grid lg:grid-cols-[1.6fr_1fr] gap-6 items-start">
        <div class="space-y-6">
            <section class="ui-card p-6 sm:p-7">
                <div class="ui-ppdb-section-title"><span class="material-symbols-outlined" aria-hidden="true">how_to_reg</span><div><h2 class="font-extrabold text-[20px]">Informasi Pendaftaran</h2><p class="text-sm text-on-surface-variant">Catat periodenya, siapkan berkasnya.</p></div></div>
                @if ($periode)
                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="inline-flex items-center gap-2 rounded-full bg-green-100 text-green-800 px-3 py-1.5 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-green-600" aria-hidden="true"></span>Pendaftaran Dibuka</span>
                        <span class="rounded-full bg-blue-50 text-blue-700 px-3 py-1.5 text-xs font-semibold">T.A. {{ $periode->tahunAjaran?->nama ?? '-' }} · {{ $periode->nama }}</span>
                    </div>
                    <dl class="grid sm:grid-cols-2 gap-4">
                        <div class="ui-soft-card p-4"><dt class="text-xs text-on-surface-variant">Mulai pendaftaran</dt><dd class="mt-1 text-sm font-bold text-on-surface">{{ $periode->tanggal_mulai->locale('id')->isoFormat('D MMMM YYYY') }}</dd></div>
                        <div class="ui-soft-card p-4"><dt class="text-xs text-on-surface-variant">Batas pendaftaran</dt><dd class="mt-1 text-sm font-bold text-on-surface">{{ $periode->tanggal_selesai->locale('id')->isoFormat('D MMMM YYYY') }}</dd></div>
                    </dl>
                    <div class="mt-5 flex items-end justify-between gap-3"><span class="text-sm text-on-surface-variant">Pendaftar masuk</span><span class="font-bold text-primary">{{ $terisi }} pendaftar</span></div>
                    <p class="mt-1 text-xs text-on-surface-variant">Kuota penerimaan {{ $periode->kuota }} siswa. Hasil seleksi diumumkan setelah verifikasi.</p>
                @else
                    <div class="ui-soft-card p-5"><p class="font-bold text-on-surface">Pendaftaran ditutup</p><p class="mt-2 text-sm text-on-surface-variant">Belum ada periode PPDB yang dibuka. Sambil menunggu, pelajari alur dan siapkan dokumen anak Anda.</p></div>
                @endif
            </section>
            <section>
                <div class="ui-ppdb-section-title"><span class="material-symbols-outlined" aria-hidden="true">alt_route</span><div><h2 class="text-[20px] font-extrabold">Jalur Penerimaan</h2><p class="text-sm text-on-surface-variant">Pilih jalur sesuai kondisi keluarga.</p></div></div>
                <div class="grid sm:grid-cols-3 gap-3">
                    @foreach ([['near_me', 'Zonasi', $periode?->kuota_zonasi ?? 0, 'Berdasarkan domisili'], ['volunteer_activism', 'Afirmasi', $periode?->kuota_afirmasi ?? 0, 'Sesuai ketentuan afirmasi'], ['moving', 'Pindah', $periode?->kuota_pindah ?? 0, 'Perpindahan tugas orang tua']] as [$ikon, $jalur, $kuota, $deskripsi])
                        <article class="ui-card ui-exploded ui-admission-card">
                            <div class="ui-admission-heading"><span class="ui-stat-icon"><x-motion-icon :name="$ikon" /></span><h3 class="font-bold text-on-surface">{{ $jalur }}</h3></div>
                            <p class="ui-admission-description text-on-surface-variant">{{ $deskripsi }}</p>
                            <div class="ui-admission-capacity"><span class="ui-admission-caption">Kuota jalur</span><p><span data-ui-number>{{ $kuota }}</span><span class="ui-admission-unit">kursi</span></p></div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
        <aside class="ui-card p-6 space-y-5">
            <div class="ui-ppdb-section-title"><span class="material-symbols-outlined" aria-hidden="true">task_alt</span><h2 class="font-extrabold text-[19px]">Sebelum Mendaftar</h2></div>
            <ul class="space-y-4 text-sm text-on-surface-variant">
                @foreach ([['badge', 'Data identitas anak', 'Siapkan NIK dan tanggal lahir sesuai dokumen.'], ['folder_open', 'Dokumen pendukung', 'KK, akta kelahiran, serta pas foto yang jelas.'], ['family_restroom', 'Data orang tua', 'Gunakan nomor kontak yang dapat dihubungi.']] as [$ikon, $judul, $teks])
                    <li class="flex gap-3"><span class="material-symbols-outlined text-primary mt-0.5" aria-hidden="true">{{ $ikon }}</span><div><strong class="block text-on-surface mb-1">{{ $judul }}</strong>{{ $teks }}</div></li>
                @endforeach
            </ul>
            <div class="ui-soft-card p-4"><p class="text-sm font-bold text-on-surface">Sudah mengirim formulir?</p><p class="mt-1 text-xs text-on-surface-variant">Gunakan nomor registrasi dan tanggal lahir untuk melihat perkembangan pendaftaran.</p><a href="{{ route('ppdb.status') }}" class="inline-flex items-center gap-2 mt-3 font-semibold text-primary text-sm">Periksa status pendaftaran<span aria-hidden="true">→</span></a></div>
        </aside>
    </div>

    <section class="mt-10">
        <div class="flex flex-wrap justify-between items-end gap-4 mb-5"><div><p class="text-xs font-bold tracking-widest uppercase text-primary mb-2">Alurnya sederhana</p><h2 class="font-extrabold text-[24px]">Empat langkah menuju sekolah.</h2></div><a href="{{ route('ppdb.alur') }}" class="text-sm text-primary font-semibold">Lihat panduan lengkap <span aria-hidden="true">↗</span></a></div>
        <ol class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ([['Isi Formulir', 'Lengkapi data anak, orang tua, dan berkas.'], ['Verifikasi Berkas', 'Panitia memeriksa dokumen yang dikirim.'], ['Lihat Hasil', 'Pantau hasil seleksi melalui menu Status.'], ['Daftar Ulang', 'Ikuti petunjuk sekolah jika dinyatakan lolos.']] as [$judul, $teks])
                <li class="ui-card ui-ppdb-step"><div class="ui-ppdb-step-number">0{{ $loop->iteration }}</div><h3 class="font-bold text-on-surface">{{ $judul }}</h3><p class="mt-2 text-sm text-on-surface-variant">{{ $teks }}</p></li>
            @endforeach
        </ol>
    </section>
</x-ppdb-layout>
