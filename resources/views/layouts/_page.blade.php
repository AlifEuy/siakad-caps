            <main id="isi-halaman" data-ui-shell="{{ Auth::id() }}:{{ Auth::user()->role }}:v2:{{ \Illuminate\Support\Facades\Vite::asset('resources/js/app.js') }}" data-ui-title="{{ $judulHalaman }}" data-ui-document-title="{{ config('app.name', 'SIAKAD SD') }}" data-ui-csrf="{{ csrf_token() }}" tabindex="-1" class="ui-content flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 py-6">
                @if (request()->header('X-Siakad-Navigation') !== '1')<x-ui-skeleton />@endif
                @isset($header)
                    <div class="mb-6">{{ $header }}</div>
                @endisset
                <nav aria-label="Breadcrumb" class="ui-breadcrumb mb-3 flex items-center gap-1.5 text-[13px] text-on-surface-variant">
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
                @php($periodeSekolah = \App\Models\TahunAjaran::aktif())
                <p class="mb-4 text-[13px] text-on-surface-variant" data-periode-aktif>
                    Periode aktif: {{ $periodeSekolah ? $periodeSekolah->nama.' · Semester '.ucfirst($periodeSekolah->semester) : 'Belum ditetapkan' }}
                </p>
                {{ $slot }}
            </main>
