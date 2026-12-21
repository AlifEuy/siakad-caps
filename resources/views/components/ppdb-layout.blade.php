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
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body x-data="{ buka: false }" :class="{ 'overflow-hidden': buka }" class="bg-surface font-body-md text-body-md text-on-surface antialiased">
        <header class="sticky top-0 z-40 bg-surface-container-lowest/90 backdrop-blur border-b border-surface-variant/50">
            <div class="mx-auto px-4 py-3 flex items-center justify-between gap-4 max-w-xl md:max-w-3xl lg:max-w-6xl">
                <a href="{{ route('ppdb.beranda') }}" class="flex items-center gap-2 flex-shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-primary-container text-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">school</span>
                    </span>
                    <span class="font-bold text-on-surface">PPDB Online</span>
                </a>

                <nav class="hidden md:flex items-center gap-1">
                    @foreach ([['Beranda', 'home', 'ppdb.beranda'], ['Alur', 'route', 'ppdb.alur'], ['Daftar', 'edit_square', 'ppdb.daftar'], ['Status', 'fact_check', 'ppdb.status'], ['Bantuan', 'support_agent', 'ppdb.bantuan']] as [$label, $ikon, $rute])
                        <a href="{{ route($rute) }}" class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-[13px] font-semibold transition-colors {{ request()->routeIs($rute) ? 'bg-primary-fixed text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                            <span class="material-symbols-outlined text-[18px]">{{ $ikon }}</span>
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ route('ppdb.status') }}" class="hidden sm:inline-flex md:hidden text-[13px] font-semibold text-primary">Cek Status</a>
                    <button type="button" @click="buka = true" :aria-expanded="buka" aria-controls="menu-mobile" aria-label="Buka menu" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl text-on-surface-variant hover:bg-surface-container-low transition-colors">
                        <span class="material-symbols-outlined" x-text="buka ? 'close' : 'menu'">menu</span>
                    </button>
                </div>
            </div>

        </header>

        <div x-show="buka" x-cloak @click="buka = false" aria-hidden="true"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm md:hidden"></div>

        <aside id="menu-mobile" x-show="buka" x-cloak @keydown.escape.window="buka = false"
            x-transition:enter="transition ease-out duration-300 motion-reduce:transition-none"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200 motion-reduce:transition-none"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            role="dialog" aria-modal="true" aria-label="Menu utama"
            class="fixed inset-y-0 right-0 z-50 flex w-72 max-w-[85vw] flex-col bg-surface-container-lowest shadow-2xl md:hidden">
            <div class="flex items-center justify-between gap-3 border-b border-surface-variant/60 px-4 py-3">
                <a href="{{ route('ppdb.beranda') }}" class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-container text-on-primary">
                        <span class="material-symbols-outlined text-[20px]">school</span>
                    </span>
                    <span class="font-bold text-on-surface">PPDB Online</span>
                </a>
                <button type="button" @click="buka = false" aria-label="Tutup menu" class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-on-surface-variant transition-colors hover:bg-surface-container-low">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <nav class="flex flex-1 flex-col gap-1 overflow-y-auto p-4">
                @foreach ([['Beranda', 'home', 'ppdb.beranda'], ['Alur', 'route', 'ppdb.alur'], ['Daftar', 'edit_square', 'ppdb.daftar'], ['Status', 'fact_check', 'ppdb.status'], ['Bantuan', 'support_agent', 'ppdb.bantuan']] as [$label, $ikon, $rute])
                    <a href="{{ route($rute) }}" @click="buka = false" class="flex items-center gap-3 rounded-xl px-3 py-3 text-[14px] font-semibold transition-colors {{ request()->routeIs($rute) ? 'bg-primary-fixed text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[21px]">{{ $ikon }}</span>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <main class="mx-auto px-4 pb-12 pt-6 @yield('lebar', 'max-w-xl md:max-w-3xl lg:max-w-6xl')">
            {{ $slot }}
        </main>
    </body>
</html>
