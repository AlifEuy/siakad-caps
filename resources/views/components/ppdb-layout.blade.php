<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>PPDB &middot; SIAKAD SD</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-surface font-body-md text-body-md text-on-surface antialiased">
        <header class="sticky top-0 z-40 bg-surface-container-lowest/90 backdrop-blur border-b border-surface-variant/50">
            <div class="max-w-xl mx-auto px-4 py-3 flex items-center justify-between">
                <a href="{{ route('ppdb.beranda') }}" class="flex items-center gap-2">
                    <span class="w-9 h-9 rounded-xl bg-primary-container text-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">school</span>
                    </span>
                    <span class="font-bold text-on-surface">PPDB Online</span>
                </a>
                <a href="{{ route('ppdb.status') }}" class="text-[13px] font-semibold text-primary">Cek Status</a>
            </div>
        </header>

        <main class="mx-auto px-4 pb-28 pt-6 @yield('lebar', 'max-w-xl')">
            {{ $slot }}
        </main>

        <nav class="fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-surface-variant/60">
            <div class="max-w-xl mx-auto grid grid-cols-5 px-2 py-2">
                @foreach ([['Beranda', 'home', 'ppdb.beranda'], ['Alur', 'route', 'ppdb.alur'], ['Daftar', 'edit_square', 'ppdb.daftar'], ['Status', 'fact_check', 'ppdb.status'], ['Bantuan', 'support_agent', 'ppdb.bantuan']] as [$label, $ikon, $rute])
                    <a href="{{ route($rute) }}" class="flex flex-col items-center gap-1 py-1.5 rounded-lg text-[11px] font-semibold {{ request()->routeIs($rute) ? 'text-primary' : 'text-on-surface-variant' }}">
                        <span class="material-symbols-outlined text-[22px]">{{ $ikon }}</span>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </nav>
    </body>
</html>
