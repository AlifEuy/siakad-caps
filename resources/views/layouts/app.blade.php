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
                'admin.jadwal.*' => ['Jadwal', 'admin.jadwal.index'],
                'admin.tp.*' => ['TP & KKTP', 'admin.tp.index'],
                'admin.nilai.*' => ['Nilai', 'admin.nilai.index'],
                'admin.cp.*' => ['Acuan CP', 'admin.cp.index'],
                'admin.absensi.*' => ['Monitoring Absensi', 'admin.absensi.index'],
            ];
            $namaRute = request()->route()?->getName() ?? 'dashboard';
            $judulHalaman = 'Beranda';
            $ruteInduk = 'dashboard';
            foreach ($petaHalaman as $pola => [$label, $induk]) {
                if (request()->routeIs($pola)) {
                    $judulHalaman = $label;
                    $ruteInduk = $induk;
                    break;
                }
            }
            $aksiHalaman = ['create' => 'Tambah', 'edit' => 'Ubah', 'show' => 'Detail'][Str::afterLast($namaRute, '.')] ?? null;
            $jejak = [['Beranda', 'dashboard']];
            if ($namaRute !== 'dashboard') {
                if ($aksiHalaman && $ruteInduk) {
                    $jejak[] = [$judulHalaman, $ruteInduk];
                    $jejak[] = ["{$aksiHalaman} {$judulHalaman}", null];
                    $judulHalaman = "{$aksiHalaman} {$judulHalaman}";
                } else {
                    $jejak[] = [$judulHalaman, null];
                }
            }
        @endphp
        @php
            $tautan = [['label' => 'Beranda', 'ikon' => 'grid_view', 'href' => route('dashboard'), 'aktif' => request()->routeIs('dashboard')]];
            if (in_array(Auth::user()->role, ['guru_kelas', 'guru_mapel'], true)) {
                $tautan[] = ['label' => 'Jadwal', 'ikon' => 'calendar_month', 'href' => route('guru.jadwal.index'), 'aktif' => request()->routeIs('guru.jadwal.*')];
                $tautan[] = ['label' => 'Absensi', 'ikon' => 'fact_check', 'href' => route('guru.absensi.index'), 'aktif' => request()->routeIs('guru.absensi.*')];
                $tautan[] = ['label' => 'TP & KKTP', 'ikon' => 'target', 'href' => route('guru.tp.index'), 'aktif' => request()->routeIs('guru.tp.*')];
                $tautan[] = ['label' => 'Nilai', 'ikon' => 'grade', 'href' => route('guru.nilai.index'), 'aktif' => request()->routeIs('guru.nilai.*')];
            }
            if (Auth::user()->role === 'admin') {
                $tautan = array_merge($tautan, [
                    ['label' => 'Pengguna', 'ikon' => 'group', 'href' => route('admin.pengguna.index'), 'aktif' => request()->routeIs('admin.pengguna.*')],
                    ['label' => 'Tahun Ajaran', 'ikon' => 'date_range', 'href' => route('admin.tahun-ajaran.index'), 'aktif' => request()->routeIs('admin.tahun-ajaran.*')],
                    ['label' => 'Mapel', 'ikon' => 'book', 'href' => route('admin.mapel.index'), 'aktif' => request()->routeIs('admin.mapel.*')],
                    ['label' => 'Rombel', 'ikon' => 'meeting_room', 'href' => route('admin.rombel.index'), 'aktif' => request()->routeIs('admin.rombel.*')],
                    ['label' => 'Guru', 'ikon' => 'person', 'href' => route('admin.guru.index'), 'aktif' => request()->routeIs('admin.guru.*')],
                    ['label' => 'Siswa', 'ikon' => 'school', 'href' => route('admin.siswa.index'), 'aktif' => request()->routeIs('admin.siswa.*')],
                    ['label' => 'PPDB', 'ikon' => 'how_to_reg', 'href' => route('admin.ppdb-periode.index'), 'aktif' => request()->routeIs('admin.ppdb-periode.*') || request()->routeIs('admin.ppdb-pendaftar.*')],
                    ['label' => 'Jadwal', 'ikon' => 'calendar_month', 'href' => route('admin.jadwal.index'), 'aktif' => request()->routeIs('admin.jadwal.*')],
                    ['label' => 'Absensi', 'ikon' => 'fact_check', 'href' => route('admin.absensi.index'), 'aktif' => request()->routeIs('admin.absensi.*')],
                    ['label' => 'TP & KKTP', 'ikon' => 'target', 'href' => route('admin.tp.index'), 'aktif' => request()->routeIs('admin.tp.*')],
                    ['label' => 'Nilai', 'ikon' => 'grade', 'href' => route('admin.nilai.index'), 'aktif' => request()->routeIs('admin.nilai.*')],
                    ['label' => 'Pengaturan', 'ikon' => 'settings', 'href' => route('admin.pengaturan.show'), 'aktif' => request()->routeIs('admin.pengaturan.*')],
                ]);
            }
        @endphp

        <aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-low z-50 hidden lg:flex flex-col justify-between">
            <div class="flex flex-col flex-1 overflow-y-auto">
                <div class="flex items-center gap-space-md px-margin py-space-lg">
                    <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm flex-shrink-0">
                        <span class="material-symbols-outlined text-[24px]">school</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-label-md font-bold tracking-tight text-on-surface truncate">SIAKAD SD</span>
                        <span class="text-[11px] text-on-surface-variant uppercase tracking-wider">{{ \App\Support\Peran::label(Auth::user()->role) }}</span>
                    </div>
                </div>
                <nav class="flex flex-col gap-space-xs px-space-md mt-space-sm">
                    @foreach ($tautan as $item)
                        <a href="{{ $item['href'] }}" @if ($item['aktif']) aria-current="page" @endif class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-all {{ $item['aktif'] ? 'bg-primary text-on-primary font-medium shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['ikon'] }}</span>
                            <span class="text-label-md">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
            <div class="p-space-md">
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

        <div class="lg:pl-72 min-h-screen flex flex-col">
            <header class="sticky top-0 z-40 bg-surface/80 backdrop-blur border-b border-surface-variant/50">
                <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="material-symbols-outlined text-primary lg:hidden">school</span>
                        <span class="text-label-md font-bold text-on-surface truncate">{{ $judulHalaman }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant text-[12px]">
                            <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                        </span>
                        <a href="{{ route('profile.edit') }}" class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </a>
                    </div>
                </div>
                <nav class="lg:hidden flex gap-2 overflow-x-auto px-4 pb-3">
                    @foreach ($tautan as $item)
                        <a href="{{ $item['href'] }}" class="flex-shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[12px] font-semibold {{ $item['aktif'] ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">
                            <span class="material-symbols-outlined text-[16px]">{{ $item['ikon'] }}</span>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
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

        @stack('scripts')
    </body>
</html>
