<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIAKAD SD') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background font-body-md text-body-md text-on-surface antialiased">
        <script>
            try {
                if (localStorage.getItem('sidebar-lipat') === 'ya') document.body.classList.add('nav-lipat');
            } catch (e) {}
        </script>
        @php
            $petaHalaman = [
                'dashboard' => ['Beranda', 'dashboard'],
                'profile.edit' => ['Profil', null],
                'admin.pengguna.*' => ['Pengguna', 'admin.pengguna.index'],
                'admin.tahun-ajaran.*' => ['Tahun Ajaran', 'admin.tahun-ajaran.index'],
                'admin.mapel.*' => ['Mata Pelajaran', 'admin.mapel.index'],
                'admin.rombel.*' => ['Rombel', 'admin.rombel.index'],
                'admin.guru.*' => ['Guru', 'admin.guru.index'],
                'admin.siswa.*' => ['Siswa', 'admin.siswa.index'],
                'admin.pengaturan.*' => ['Pengaturan', null],
                'admin.ppdb-periode.*' => ['Periode PPDB', 'admin.ppdb-periode.index'],
                'admin.ppdb-pendaftar.*' => ['Pendaftar PPDB', 'admin.ppdb-pendaftar.index'],
                'guru.jadwal.*' => ['Jadwal', 'guru.jadwal.index'],
                'guru.absensi.*' => ['Absensi', 'guru.absensi.index'],
                'guru.tp.*' => ['TP & KKTP', 'guru.tp.index'],
                'guru.nilai.*' => ['Nilai', 'guru.nilai.index'],
                'guru.p5.*' => ['Nilai P5', 'guru.p5.index'],
                'guru.ekskul.*' => ['Ekstrakurikuler', 'guru.ekskul.index'],
                'guru.rapor.show-p5' => ['Rapor P5', 'guru.rapor.index', 'Rapor'],
                'guru.rapor.*' => ['Rapor', 'guru.rapor.index'],
                'guru.kenaikan.sidang' => ['Kenaikan', null],
                'guru.kenaikan.*' => ['Kenaikan', 'guru.kenaikan.index'],
                'admin.jadwal.*' => ['Jadwal', 'admin.jadwal.index'],
                'admin.tp.*' => ['TP & KKTP', 'admin.tp.index'],
                'admin.nilai.*' => ['Nilai', 'admin.nilai.index'],
                'admin.p5.*' => ['Projek P5', 'admin.p5.index'],
                'admin.p5-nilai.*' => ['Nilai P5', 'admin.p5-nilai.index'],
                'admin.ekskul.*' => ['Ekstrakurikuler', 'admin.ekskul.index'],
                'admin.ekskul-nilai.*' => ['Nilai Ekskul', 'admin.ekskul-nilai.index'],
                'admin.rapor.show-p5' => ['Rapor P5', 'admin.rapor.index', 'Rapor'],
                'admin.rapor.*' => ['Rapor', 'admin.rapor.index'],
                'admin.hari-libur.*' => ['Hari Libur', 'admin.hari-libur.index'],
                'admin.kenaikan.kelas' => ['Naik Kelas', 'admin.kenaikan.index'],
                'admin.kenaikan.sidang' => ['Sidang', 'admin.kenaikan.index'],
                'admin.kenaikan.*' => ['Kenaikan', 'admin.kenaikan.index'],
                'admin.pengumuman.*' => ['Pengumuman', 'admin.pengumuman.index'],
                'guru.pengumuman.*' => ['Pengumuman', 'guru.pengumuman.index'],
                'orang-tua.pengumuman.*' => ['Pengumuman', 'orang-tua.pengumuman.index'],
                'orang-tua.beranda' => ['Portal Anak', 'orang-tua.beranda'],
                'orang-tua.nilai.*' => ['Nilai Anak', 'orang-tua.beranda'],
                'orang-tua.kehadiran.*' => ['Kehadiran Anak', 'orang-tua.beranda'],
                'orang-tua.buku-rapor.*' => ['Buku Rapor', 'orang-tua.beranda'],
                'orang-tua.rapor.*' => ['Rapor Anak', 'orang-tua.rapor.index'],
                'admin.cp.*' => ['Acuan CP', 'admin.cp.index'],
                'admin.absensi.*' => ['Monitoring Absensi', 'admin.absensi.index'],
            ];
            $namaRute = request()->route()?->getName() ?? 'dashboard';
            $judulHalaman = 'Beranda';
            $ruteInduk = 'dashboard';
            foreach ($petaHalaman as $pola => $halaman) {
                [$label, $induk] = $halaman;
                $labelIndukKhusus = $halaman[2] ?? null;
                if (request()->routeIs($pola)) {
                    $judulHalaman = $label;
                    $ruteInduk = $induk;
                    break;
                }
            }
            $aksiHalaman = ['create' => 'Tambah', 'edit' => 'Ubah', 'show' => 'Detail', 'show-p5' => 'Detail', 'impor' => 'Impor', 'salin' => 'Salin', 'ganti-wali' => 'Ganti Wali'][Str::afterLast($namaRute, '.')] ?? null;
            $jejak = Auth::user()?->role === 'orang_tua' ? [] : [['Beranda', 'dashboard']];
            if ($namaRute !== 'dashboard') {
                if ($aksiHalaman && $ruteInduk) {
                    $jejak[] = [$labelIndukKhusus ?? $judulHalaman, $ruteInduk];
                    $jejak[] = ["{$aksiHalaman} {$judulHalaman}", null];
                    $judulHalaman = "{$aksiHalaman} {$judulHalaman}";
            } else {
                $labelInduk = null;
                if ($ruteInduk && $ruteInduk !== 'dashboard') {
                    foreach ($petaHalaman as $pola => [$lbl, $induk]) {
                        if (\Illuminate\Support\Str::is($pola, $ruteInduk)) {
                            $labelInduk = $lbl;
                            break;
                        }
                    }
                }
                if ($labelInduk && $labelInduk !== $judulHalaman) {
                    $jejak[] = [$labelInduk, $ruteInduk];
                }
                $jejak[] = [$judulHalaman, null];
            }
            }
        @endphp
        @php
            $beranda = ['label' => 'Beranda', 'ikon' => 'grid_view', 'href' => route('dashboard'), 'aktif' => request()->routeIs('dashboard')];
            $grupTautan = [];
            $tautanDatar = [];
            if (in_array(Auth::user()->role, ['guru_kelas', 'guru_mapel'], true)) {
                $isWali = Auth::user()->role === 'guru_kelas';
                $grupTautan[] = ['judul' => $isWali ? 'Ruang Kelas' : 'Mengajar', 'items' => array_values(array_filter([
                    ['label' => 'Jadwal', 'ikon' => 'calendar_month', 'href' => route('guru.jadwal.index'), 'aktif' => request()->routeIs('guru.jadwal.*')],
                    $isWali ? ['label' => 'Absensi', 'ikon' => 'fact_check', 'href' => route('guru.absensi.index'), 'aktif' => request()->routeIs('guru.absensi.*')] : null,
                    ['label' => 'Nilai', 'ikon' => 'grade', 'href' => route('guru.nilai.index'), 'aktif' => request()->routeIs('guru.nilai.*')],
                    (Auth::user()->role === 'guru_kelas' || \App\Models\ProjekP5::where('pembina_user_id', Auth::id())->exists())
                        ? ['label' => 'Nilai P5', 'ikon' => 'diversity_3', 'href' => route('guru.p5.index'), 'aktif' => request()->routeIs('guru.p5.*')]
                        : null,
                    (Auth::user()->role === 'guru_kelas' || \App\Models\Ekskul::where('pembina_user_id', Auth::id())->exists())
                        ? ['label' => 'Ekstrakurikuler', 'ikon' => 'hiking', 'href' => route('guru.ekskul.index'), 'aktif' => request()->routeIs('guru.ekskul.*')]
                        : null,
                    $isWali ? ['label' => 'Rapor', 'ikon' => 'workspace_premium', 'href' => route('guru.rapor.index'), 'aktif' => request()->routeIs('guru.rapor.*')] : null,
                    $isWali ? ['label' => 'Kenaikan', 'ikon' => 'trending_up', 'href' => route('guru.kenaikan.index'), 'aktif' => request()->routeIs('guru.kenaikan.*')] : null,
                ]))];
                $grupTautan[] = ['judul' => 'Acuan', 'items' => [
                    ['label' => 'TP & KKTP', 'ikon' => 'target', 'href' => route('guru.tp.index'), 'aktif' => request()->routeIs('guru.tp.*')],
                ]];
                $grupTautan[] = ['judul' => 'Informasi', 'items' => [
                    ['label' => 'Pengumuman', 'ikon' => 'campaign', 'href' => route('guru.pengumuman.index'), 'aktif' => request()->routeIs('guru.pengumuman.*')],
                ]];
            }
            if (Auth::user()->role === 'admin') {
                $grupTautan = array_merge($grupTautan, [
                    ['judul' => 'Data Master', 'items' => [
                        ['label' => 'Tahun Ajaran', 'ikon' => 'date_range', 'href' => route('admin.tahun-ajaran.index'), 'aktif' => request()->routeIs('admin.tahun-ajaran.*')],
                        ['label' => 'Hari Libur', 'ikon' => 'event_busy', 'href' => route('admin.hari-libur.index'), 'aktif' => request()->routeIs('admin.hari-libur.*')],
                        ['label' => 'Mapel', 'ikon' => 'book', 'href' => route('admin.mapel.index'), 'aktif' => request()->routeIs('admin.mapel.*')],
                        ['label' => 'Rombel', 'ikon' => 'meeting_room', 'href' => route('admin.rombel.index'), 'aktif' => request()->routeIs('admin.rombel.*')],
                        ['label' => 'Guru', 'ikon' => 'person', 'href' => route('admin.guru.index'), 'aktif' => request()->routeIs('admin.guru.*')],
                        ['label' => 'Siswa', 'ikon' => 'school', 'href' => route('admin.siswa.index'), 'aktif' => request()->routeIs('admin.siswa.*')],
                        ['label' => 'PPDB', 'ikon' => 'how_to_reg', 'href' => route('admin.ppdb-periode.index'), 'aktif' => request()->routeIs('admin.ppdb-periode.*') || request()->routeIs('admin.ppdb-pendaftar.*')],
                    ]],
                    ['judul' => 'Akademik', 'items' => [
                        ['label' => 'Jadwal', 'ikon' => 'calendar_month', 'href' => route('admin.jadwal.index'), 'aktif' => request()->routeIs('admin.jadwal.*')],
                        ['label' => 'Monitoring Absensi', 'ikon' => 'fact_check', 'href' => route('admin.absensi.index'), 'aktif' => request()->routeIs('admin.absensi.*')],
                        ['label' => 'TP & KKTP', 'ikon' => 'target', 'href' => route('admin.tp.index'), 'aktif' => request()->routeIs('admin.tp.*')],
                        ['label' => 'Nilai', 'ikon' => 'grade', 'href' => route('admin.nilai.index'), 'aktif' => request()->routeIs('admin.nilai.*')],
                        ['label' => 'Projek P5', 'ikon' => 'diversity_3', 'href' => route('admin.p5.index'), 'aktif' => request()->routeIs('admin.p5.*')],
                        ['label' => 'Nilai P5', 'ikon' => 'stars', 'href' => route('admin.p5-nilai.index'), 'aktif' => request()->routeIs('admin.p5-nilai.*')],
                        ['label' => 'Ekstrakurikuler', 'ikon' => 'hiking', 'href' => route('admin.ekskul.index'), 'aktif' => request()->routeIs('admin.ekskul.*') || request()->routeIs('admin.ekskul-nilai.*')],
                        ['label' => 'Rapor', 'ikon' => 'workspace_premium', 'href' => route('admin.rapor.index'), 'aktif' => request()->routeIs('admin.rapor.*')],
                        ['label' => 'Kenaikan', 'ikon' => 'trending_up', 'href' => route('admin.kenaikan.index'), 'aktif' => request()->routeIs('admin.kenaikan.*')],
                    ]],
                    ['judul' => 'Informasi', 'items' => [
                        ['label' => 'Pengumuman', 'ikon' => 'campaign', 'href' => route('admin.pengumuman.index'), 'aktif' => request()->routeIs('admin.pengumuman.*')],
                    ]],
                    ['judul' => 'Akun & Pengaturan', 'items' => [
                        ['label' => 'Pengguna', 'ikon' => 'group', 'href' => route('admin.pengguna.index'), 'aktif' => request()->routeIs('admin.pengguna.*')],
                        ['label' => 'Pengaturan', 'ikon' => 'settings', 'href' => route('admin.pengaturan.show'), 'aktif' => request()->routeIs('admin.pengaturan.*')],
                    ]],
                ]);
            }
            if (Auth::user()->role === 'orang_tua') {
                $beranda = null;
                $tautanDatar = [
                    ['label' => 'Portal Anak', 'ikon' => 'family_restroom', 'href' => route('orang-tua.beranda'), 'aktif' => request()->routeIs('orang-tua.beranda') || request()->routeIs('orang-tua.nilai.*') || request()->routeIs('orang-tua.kehadiran.*') || request()->routeIs('orang-tua.buku-rapor.*') || request()->routeIs('orang-tua.rapor.*')],
                    ['label' => 'Pengumuman', 'ikon' => 'campaign', 'href' => route('orang-tua.pengumuman.index'), 'aktif' => request()->routeIs('orang-tua.pengumuman.*')],
                ];
            }
        @endphp

        <aside id="sidebar" class="fixed left-0 top-0 h-full w-72 bg-surface-container-low z-50 hidden lg:flex flex-col justify-between transition-all duration-200">
            <div class="flex items-center gap-space-md px-margin py-space-lg shrink-0">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm flex-shrink-0">
                    <span class="material-symbols-outlined text-[24px]">school</span>
                </div>
                <div class="flex-col min-w-0 nav-teks flex">
                    <span class="text-label-md font-bold tracking-tight text-on-surface truncate">SIAKAD SD</span>
                    <span class="text-[11px] text-on-surface-variant uppercase tracking-wider">{{ \App\Support\Peran::label(Auth::user()->role) }}</span>
                </div>
                <button type="button" id="tombol-lipat" class="ml-auto hidden lg:inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors shrink-0" title="Lipatkan sidebar" aria-label="Lipatkan sidebar">
                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                </button>
            </div>
            <nav class="flex flex-col gap-space-xs px-space-md overflow-y-auto tanpa-scrollbar flex-1">
                @include('layouts._nav')
            </nav>
            <div class="p-space-md shrink-0">
                <div class="flex items-center gap-3 rounded-xl bg-surface-container-lowest p-3 shadow-sm">
                    <div class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs flex-shrink-0">
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-col min-w-0 flex-1 nav-teks flex">
                        <span class="text-[13px] font-semibold text-on-surface truncate">{{ Auth::user()->name }}</span>
                        <a href="{{ route('profile.edit') }}" class="text-[11px] text-primary hover:underline">Profil</a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="tombol-keluar-kaki">
                        @csrf
                        <button type="submit" class="text-outline hover:text-error transition-colors" aria-label="Keluar">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div id="drawer-latar" class="fixed inset-0 z-[80] hidden bg-on-surface/40 backdrop-blur-sm lg:hidden"></div>
        <aside id="drawer" class="fixed left-0 top-0 h-full w-72 max-w-[85vw] bg-surface-container-low z-[90] flex lg:hidden flex-col justify-between -translate-x-full transition-transform duration-200" aria-hidden="true">
            <div class="flex items-center gap-space-md px-margin py-space-lg shrink-0">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm flex-shrink-0">
                    <span class="material-symbols-outlined text-[24px]">school</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-label-md font-bold tracking-tight text-on-surface truncate">SIAKAD SD</span>
                    <span class="text-[11px] text-on-surface-variant uppercase tracking-wider">{{ \App\Support\Peran::label(Auth::user()->role) }}</span>
                </div>
                <button type="button" id="tombol-tutup-drawer" class="ml-auto inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" aria-label="Tutup menu">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <nav class="flex flex-col gap-space-xs px-space-md overflow-y-auto tanpa-scrollbar flex-1">
                @include('layouts._nav')
            </nav>
            <div class="p-space-md shrink-0">
                <div class="flex items-center gap-3 rounded-xl bg-surface-container-lowest p-3 shadow-sm">
                    <div class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs flex-shrink-0">
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex flex-col min-w-0 flex-1">
                        <span class="text-[13px] font-semibold text-on-surface truncate">{{ Auth::user()->name }}</span>
                        <a href="{{ route('profile.edit') }}" class="text-[11px] text-primary hover:underline">Profil</a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-outline hover:text-error transition-colors" aria-label="Keluar">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div id="konten-utama" class="lg:pl-72 min-h-screen flex flex-col transition-all duration-200">
            <header class="sticky top-0 z-40 bg-surface/80 backdrop-blur border-b border-surface-variant/50">
                <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3">
                    <div class="flex items-center gap-2 min-w-0">
                        <button type="button" id="tombol-drawer" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" aria-label="Buka menu">
                            <span class="material-symbols-outlined text-[22px]">menu</span>
                        </button>
                        <span class="text-label-md font-bold text-on-surface truncate">{{ $judulHalaman }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant text-[12px]">
                            <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                        </span>
                        <div class="relative" x-data="{ buka: false }" @keydown.escape.window="buka = false">
                            <button type="button" id="tombol-akun" @click="buka = ! buka" class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs" aria-label="Menu akun" :aria-expanded="buka">
                                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                            </button>
                            <div id="menu-akun" x-show="buka" @click.outside="buka = false" x-transition class="absolute right-0 mt-2 w-56 rounded-xl bg-surface-container-lowest shadow-xl border border-surface-variant/60 overflow-hidden z-50" style="display: none;">
                                <div class="px-4 py-3 border-b border-surface-variant/60">
                                    <p class="text-[13px] font-semibold text-on-surface truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-on-surface-variant truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-[13px] font-semibold text-on-surface hover:bg-surface-container-low transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">person</span>
                                    Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-[13px] font-semibold text-error hover:bg-error-container hover:text-on-error-container transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">logout</span>
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 py-6">
                @isset($header)
                    <div class="mb-6">{{ $header }}</div>
                @endisset
                <nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-1.5 text-[13px] text-on-surface-variant">
                    @foreach ($jejak as [$label, $rute])
                        @if (! $loop->first)
                            <span class="text-outline">/</span>
                        @endif
                        @if ($rute && ! $loop->last)
                            <a href="{{ route($rute) }}" class="hover:text-primary hover:underline">{{ $label }}</a>
                        @else
                            <span class="{{ $loop->last ? 'font-semibold text-on-surface' : '' }}">{{ $label }}</span>
                        @endif
                    @endforeach
                </nav>
                {{ $slot }}
            </main>

            <footer class="w-full max-w-7xl mx-auto px-4 sm:px-6 pb-6 text-[12px] text-outline">
                &copy; {{ date('Y') }} SIAKAD SD. Seluruh Hak Cipta Dilindungi.
            </footer>
        </div>

        <div id="toast-tumpuk" class="fixed bottom-4 right-4 left-4 sm:left-auto z-[110] flex flex-col gap-2 sm:w-96">
            @php($pesanSukses = \App\Support\StatusPesan::untuk(session('status')))
            @if ($pesanSukses)
                <div x-data="{ tampil: true }" x-init="setTimeout(() => tampil = false, 4000)" x-show="tampil" x-transition class="flex items-start gap-3 rounded-xl bg-inverse-surface text-inverse-on-surface p-4 shadow-xl">
                    <span class="material-symbols-outlined text-[20px] text-green-300 shrink-0">check_circle</span>
                    <p class="flex-1 text-[13px] font-medium">{{ $pesanSukses }}</p>
                    <button type="button" @click="tampil = false" class="text-inverse-on-surface/70 hover:text-inverse-on-surface shrink-0" aria-label="Tutup notifikasi">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif
            @if ($errors->any())
                <div x-data="{ tampil: true }" x-init="setTimeout(() => tampil = false, 6000)" x-show="tampil" x-transition class="flex items-start gap-3 rounded-xl bg-error text-on-error p-4 shadow-xl">
                    <span class="material-symbols-outlined text-[20px] shrink-0">warning</span>
                    <div class="flex-1 text-[13px] font-medium">
                        <p>Periksa kembali isian berikut:</p>
                        <ul class="mt-1 list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $galat)
                                <li>{{ $galat }}</li>
                                @if ($loop->iteration >= 3)
                                    @break
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" @click="tampil = false" class="opacity-80 hover:opacity-100 shrink-0" aria-label="Tutup notifikasi">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif
        </div>

        <div id="modal-konfirmasi" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true">
            <div id="modal-latar" class="absolute inset-0 bg-on-surface/40 backdrop-blur-sm opacity-0 transition-opacity duration-200"></div>
            <div id="modal-kartu" class="relative bg-surface-container-lowest rounded-xl shadow-xl max-w-sm w-full p-6 text-center opacity-0 scale-95 transition-all duration-200">
                <div id="modal-bungkus-ikon" class="mx-auto w-14 h-14 rounded-full flex items-center justify-center bg-error-container text-error">
                    <span id="modal-ikon" class="material-symbols-outlined text-[30px]">warning</span>
                </div>
                <h3 id="modal-judul" class="mt-4 font-bold text-on-surface text-[17px]">Yakin?</h3>
                <p id="modal-pesan" class="mt-1 text-[13px] text-on-surface-variant"></p>
                <div class="mt-6 flex gap-3">
                    <button type="button" id="modal-batal" class="flex-1 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Batal</button>
                    <button type="button" id="modal-ya" class="flex-1 py-2.5 rounded-full font-semibold text-sm shadow">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var lipat = document.getElementById('tombol-lipat');
                if (lipat) {
                    lipat.addEventListener('click', function () {
                        var aktif = document.body.classList.toggle('nav-lipat');
                        try {
                            localStorage.setItem('sidebar-lipat', aktif ? 'ya' : 'tidak');
                        } catch (e) {}
                    });
                }

                var drawer = document.getElementById('drawer');
                var latar = document.getElementById('drawer-latar');
                var buka = document.getElementById('tombol-drawer');
                var tutup = document.getElementById('tombol-tutup-drawer');

                function bukaDrawer() {
                    if (!drawer || !latar) return;
                    drawer.classList.remove('-translate-x-full');
                    drawer.setAttribute('aria-hidden', 'false');
                    latar.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }

                function tutupDrawer() {
                    if (!drawer || !latar) return;
                    drawer.classList.add('-translate-x-full');
                    drawer.setAttribute('aria-hidden', 'true');
                    latar.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }

                if (buka) buka.addEventListener('click', bukaDrawer);
                if (tutup) tutup.addEventListener('click', tutupDrawer);
                if (latar) latar.addEventListener('click', tutupDrawer);
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') tutupDrawer();
                });
            });
        </script>

        @stack('scripts')
    </body>
</html>
