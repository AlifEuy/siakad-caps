<x-guest-layout>
    <div data-ui-login-motion class="w-full min-h-screen flex flex-col lg:flex-row bg-[#f5f8fd]">
        {{-- Panel Kiri: Cool Pearl + Subtle Blue Grid + Interactive Cursor Aura + Floating Brand & Login Cards --}}
        <div id="leftPanel" class="w-full lg:w-[44%] bg-[#f5f8fd] flex flex-col justify-between px-6 py-7 sm:px-10 lg:px-12 relative overflow-hidden z-20" style="--px: 18%; --py: 18%;">
            {{-- Layer 1: Grid Persegi Biru Halus --}}
            <div class="login-grid-base absolute inset-0 pointer-events-none"></div>

            {{-- Layer 2: Soft Blue Corner Wash (Top-Left) --}}
            <div class="absolute -top-28 -left-24 w-[380px] h-[380px] rounded-full bg-blue-300/35 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-20 w-[300px] h-[300px] rounded-full bg-sky-200/30 blur-3xl pointer-events-none"></div>

            {{-- Layer 3: Interactive Cursor Aura + Illuminated Grid --}}
            <div class="login-cursor-aura absolute inset-0 pointer-events-none"></div>
            <div class="login-grid-glow absolute inset-0 pointer-events-none"></div>

            {{-- Layer 4: Watermark Perisai Akademik Tipis di Sudut Kanan Bawah --}}
            <svg class="absolute -bottom-8 -right-6 w-52 h-52 text-blue-600/[0.06] pointer-events-none select-none" viewBox="0 0 200 220" fill="none" aria-hidden="true">
                <path d="M100 12L178 44V104C178 156 144 192 100 208C56 192 22 156 22 104V44L100 12Z" stroke="currentColor" stroke-width="5" />
                <path d="M100 28L164 54V103C164 146 136 177 100 191C64 177 36 146 36 103V54L100 28Z" stroke="currentColor" stroke-width="2.5" />
                <path d="M100 72L58 91L100 110L142 91L100 72Z" stroke="currentColor" stroke-width="4" stroke-linejoin="round" />
                <path d="M74 100V122C74 129 85.6 135 100 135C114.4 135 126 129 126 122V100" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                <path d="M136 94V118" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
            </svg>

            {{-- Floating Brand Header Card --}}
            <div class="relative z-10 w-full max-w-[420px] mx-auto">
                <div class="bg-white/85 backdrop-blur-md rounded-2xl px-4 py-3 shadow-[0_12px_32px_-10px_rgba(37,99,235,0.14),0_2px_8px_-2px_rgba(15,23,42,0.05)] border border-white ring-1 ring-blue-100/70 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if (! empty($pengaturan->logo_path))
                            <img src="{{ Storage::url($pengaturan->logo_path) }}" alt="Logo sekolah" class="w-10 h-10 rounded-xl object-cover shadow-sm ring-2 ring-blue-100 shrink-0">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white flex items-center justify-center shadow-md shadow-blue-600/25 shrink-0">
                                <span class="material-symbols-outlined text-[22px]">school</span>
                            </div>
                        @endif
                        <div class="flex flex-col min-w-0">
                            <span class="font-bold tracking-tight text-slate-900 text-[15px] leading-tight truncate" style="font-family: 'Plus Jakarta Sans', Inter, sans-serif;">SIAKAD SD</span>
                            <span class="text-[11.5px] leading-4 text-slate-500 truncate">{{ $pengaturan->nama_sekolah ?: 'Sistem Informasi Akademik' }}</span>
                        </div>
                    </div>
                    @if ($tahunAktif)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/70 text-[10.5px] font-semibold tracking-wide shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            T.A. {{ $tahunAktif->nama }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Floating Main Login Card --}}
            <div class="relative z-10 w-full max-w-[420px] mx-auto my-auto py-6">
                <div class="neu-login-card backdrop-blur-xl rounded-[26px] p-6 sm:p-7">
                    <div class="mb-5">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full neu-pill text-blue-700 text-[11px] font-semibold tracking-wide mb-3.5">
                            <span class="w-2 h-2 rounded-full bg-blue-600 shadow-[0_0_8px_rgba(37,99,235,0.55)]"></span>
                            <span>Admin • Guru • Orang Tua</span>
                        </div>
                        <h1 data-ui-flap class="text-[25px] sm:text-[27px] leading-tight font-extrabold text-slate-900 tracking-tight mb-1" style="font-family: 'Plus Jakarta Sans', Inter, sans-serif;">
                            Masuk ke SIAKAD SD
                        </h1>
                        <p class="text-slate-500 text-[13.5px] leading-relaxed">
                            Silakan masuk menggunakan akun sekolah Anda.
                        </p>
                    </div>

                    @if ($errors->has('login'))
                        <div class="bg-red-50/90 border border-red-200/80 text-red-800 px-3.5 py-2.5 rounded-xl text-[13px] flex items-start gap-2.5 mb-4 shadow-sm" role="alert">
                            <span class="material-symbols-outlined text-[19px] text-red-600 flex-shrink-0 mt-0.5" style="font-variation-settings: 'FILL' 1;">error</span>
                            <span class="leading-snug font-medium">Username/email atau password salah. Silakan periksa kembali kredensial Anda.</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-slate-700 font-semibold mb-1.5 text-[12.5px]" for="login">Username atau Email</label>
                            <div class="group relative rounded-2xl neu-input-wrap">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors text-[19px] pointer-events-none">badge</span>
                                <input
                                    class="w-full pl-10 pr-4 py-2.5 text-[13.5px] bg-transparent text-slate-900 placeholder:text-slate-400 border-0 focus:ring-0 focus:outline-none rounded-2xl"
                                    id="login"
                                    name="login"
                                    type="text"
                                    placeholder="misal: andiahmad atau email resmi"
                                    value="{{ old('login') }}"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-slate-700 font-semibold mb-1.5 text-[12.5px]" for="password">Password</label>
                            <div class="group relative rounded-2xl neu-input-wrap">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors text-[19px] pointer-events-none">lock</span>
                                <input
                                    class="w-full pl-10 pr-12 py-2.5 text-[13.5px] bg-transparent text-slate-900 placeholder:text-slate-400 border-0 focus:ring-0 focus:outline-none rounded-2xl"
                                    id="password"
                                    name="password"
                                    type="password"
                                    placeholder="••••••••"
                                    required
                                    autocomplete="current-password"
                                >
                                <button
                                    aria-label="Tampilkan password"
                                    aria-pressed="false"
                                    title="Tampilkan password"
                                    class="eye-toggle-btn neu-eye-btn absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl text-slate-500 flex items-center justify-center cursor-pointer"
                                    id="togglePassword"
                                    type="button"
                                >
                                    <svg class="w-[20px] h-[20px] overflow-visible" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <g class="eye-closed-group">
                                            <path d="M3 12C5.2 15.2 8.4 16.8 12 16.8C15.6 16.8 18.8 15.2 21 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M6.2 15.1L4.8 17.1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                            <path d="M10 16.6L9.4 18.9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                            <path d="M14 16.6L14.6 18.9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                            <path d="M17.8 15.1L19.2 17.1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                        </g>
                                        <g class="eye-open-group">
                                            <path d="M2.5 12C4.6 7.8 8 5.75 12 5.75C16 5.75 19.4 7.8 21.5 12C19.4 16.2 16 18.25 12 18.25C8 18.25 4.6 16.2 2.5 12Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                            <g id="eyePupilGroup" class="eye-pupil-group">
                                                <circle cx="12" cy="12" r="3.6" class="eye-iris" />
                                                <circle cx="12" cy="12" r="1.9" class="eye-pupil" />
                                                <circle cx="13.05" cy="10.95" r="0.65" fill="#ffffff" />
                                            </g>
                                        </g>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none group">
                                <input name="remember" type="checkbox" class="neu-checkbox">
                                <span class="text-slate-600 group-hover:text-slate-800 transition-colors text-[12.5px] font-medium">Ingat saya</span>
                            </label>
                            <span class="text-[12px] font-semibold text-blue-600">Lupa? Hubungi Admin</span>
                        </div>

                        <div class="pt-1">
                            <button
                                data-magnetic="6"
                                class="magnetic-pill cta-shimmer w-full py-3 px-6 rounded-2xl bg-gradient-to-r from-blue-600 via-blue-600 to-indigo-600 text-white font-semibold text-[14px] shadow-[0_10px_25px_-6px_rgba(37,99,235,0.5)] hover:shadow-[0_14px_30px_-6px_rgba(37,99,235,0.6)] flex items-center justify-center gap-2 group cursor-pointer"
                                type="submit"
                            >
                                <span>Masuk ke Akun</span>
                                <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-hover:translate-x-1">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                    {{-- Banner PPDB Card (Neumorphism) --}}
                    <div class="neu-divider my-5"></div>
                    <a href="{{ route('ppdb.beranda') }}" class="flex items-center justify-between gap-3 p-3.5 rounded-2xl neu-card-ppdb group">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center shrink-0 shadow-[3px_3px_8px_rgba(37,99,235,0.34),-2px_-2px_6px_rgba(255,255,255,0.9)]">
                                <span class="material-symbols-outlined text-[18px]">campaign</span>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[12.5px] font-bold text-slate-800 leading-tight truncate">Pendaftaran Siswa Baru (PPDB)</div>
                                <div class="text-[11px] text-slate-500 truncate mt-0.5">Daftar online atau cek status seleksi</div>
                            </div>
                        </div>
                        <span class="w-7 h-7 rounded-lg neu-chevron-chip flex items-center justify-center shrink-0 text-blue-600 transition-transform duration-200 group-hover:translate-x-0.5">
                            <span class="material-symbols-outlined text-[17px]">chevron_right</span>
                        </span>
                    </a>
                </div>
            </div>

            {{-- Footer Keamanan Kiri --}}
            <div class="relative z-10 w-full max-w-[420px] mx-auto pt-2 flex items-center justify-center gap-2 text-slate-500 text-[11.5px]">
                <span class="material-symbols-outlined text-[15px] text-blue-600">verified_user</span>
                <span>Enkripsi Keamanan Sistem Informasi Akademik Resmi</span>
            </div>
        </div>

        {{-- Panel Kanan: Opsi 1 Minimalist Glass Dock + Animasi Vektor ala Lottie + Magnetic Hover --}}
        <div id="heroPanel" class="w-full lg:w-[56%] min-h-[540px] lg:min-h-screen relative overflow-hidden flex flex-col justify-between p-8 sm:p-12 lg:p-14 xl:p-16 bg-blue-950">
            {{-- Layer 1: Gambar Sekolah 3D dengan Ken Burns + Subtle Mouse Parallax --}}
            <div id="heroParallax" class="absolute -inset-3 transition-transform duration-700 ease-out will-change-transform pointer-events-none select-none">
                <img
                    src="{{ asset('images/login-school-3d.jpg') }}?v=2"
                    alt="Ilustrasi 3D Gedung Sekolah Dasar Indonesia"
                    decoding="async"
                    class="w-full h-full object-cover object-center animate-ken-burns"
                >
            </div>

            {{-- Layer 2: Efek Cahaya Pagi Cerah Bergerak --}}
            <div class="absolute -top-24 -left-24 w-[420px] h-[420px] rounded-full bg-sky-300/25 blur-3xl animate-sunbeam pointer-events-none"></div>
            <div class="absolute bottom-1/4 -right-20 w-[340px] h-[340px] rounded-full bg-blue-500/20 blur-3xl animate-sunbeam pointer-events-none"></div>

            {{-- Layer 3: Gradient Scrim Biru-Royal (Atas & Bawah Cukup Gelap untuk Kontras Teks, Tengah Tetap Jernih) --}}
            <div class="absolute inset-x-0 top-0 h-60 bg-gradient-to-b from-blue-950/85 via-blue-900/45 to-transparent pointer-events-none"></div>
            <div class="absolute inset-x-0 bottom-0 h-52 bg-gradient-to-t from-blue-950/85 via-blue-900/35 to-transparent pointer-events-none"></div>

            {{-- Konten Atas: Badge & Headline --}}
            <div class="relative z-10 max-w-xl">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-900/50 backdrop-blur-md border border-sky-200/40 text-white shadow-lg mb-5">
                    <svg class="w-4 h-4 text-sky-300 lottie-sparkle" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" />
                    </svg>
                    <span class="font-semibold tracking-wide text-xs drop-shadow-sm">Sistem Informasi Akademik SD Terpadu</span>
                </div>
                <h2 data-ui-flap class="text-[30px] sm:text-[36px] xl:text-[42px] leading-[1.15] text-white tracking-tight font-extrabold mb-3 drop-shadow-[0_2px_18px_rgba(7,26,64,0.75)]" style="font-family: 'Plus Jakarta Sans', Inter, sans-serif;">
                    Satu sistem untuk absensi, nilai, dan rapor.
                </h2>
                <p class="text-white/95 text-[15px] leading-relaxed max-w-md drop-shadow-[0_1px_10px_rgba(7,26,64,0.8)]">
                    Mendukung digitalisasi terintegrasi untuk guru, kepala sekolah, serta orang tua dalam satu lingkungan belajar yang modern.
                </p>
            </div>

            {{-- Bagian Tengah Dibiarkan Lega agar Gedung SD 3D, Bendera, & Halaman Tampil Utuh --}}

            {{-- Konten Bawah: Compact Royal-Blue Glass Dock --}}
            <div class="relative z-10 mt-auto pt-12 space-y-3.5">
                <div class="animate-dock-float inline-block w-full sm:w-auto max-w-full bg-blue-900/55 backdrop-blur-md backdrop-saturate-150 border border-sky-200/40 rounded-2xl p-1.5 shadow-[0_18px_40px_rgba(7,26,64,0.42)]">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                        {{-- Magnetic Pill 1: Absensi Harian --}}
                        <div data-magnetic="9" class="magnetic-pill group rounded-xl px-3 py-2 bg-blue-950/25 hover:bg-blue-700/45 border border-white/10 hover:border-sky-200/50 hover:shadow-[0_10px_24px_rgba(7,26,64,0.38)] cursor-default select-none">
                            <div class="relative z-10 flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/35 border border-sky-200/35 flex items-center justify-center shrink-0 relative">
                                    <svg class="w-5 h-5 text-white overflow-visible" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <circle cx="14" cy="14" r="10" stroke="currentColor" stroke-width="1.6" class="lottie-ring-pulse opacity-70" />
                                        <circle cx="14" cy="14" r="9.5" stroke="currentColor" stroke-width="1.6" stroke-opacity="0.4" />
                                        <path d="M9.5 14.3L12.6 17.4L18.8 11.2" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lottie-check-path" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-white font-bold text-[12px] leading-tight whitespace-nowrap [text-shadow:0_1px_6px_rgba(7,26,64,0.75)]">Absensi Harian</div>
                                    <div class="text-blue-100 font-medium text-[10.5px] whitespace-nowrap [text-shadow:0_1px_4px_rgba(7,26,64,0.7)]">Rekap real-time</div>
                                </div>
                            </div>
                        </div>

                        {{-- Magnetic Pill 2: Nilai & KKTP --}}
                        <div data-magnetic="9" class="magnetic-pill group rounded-xl px-3 py-2 bg-blue-950/25 hover:bg-blue-700/45 border border-white/10 hover:border-sky-200/50 hover:shadow-[0_10px_24px_rgba(7,26,64,0.38)] cursor-default select-none">
                            <div class="relative z-10 flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/35 border border-sky-200/35 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <rect x="6" y="13" width="3.8" height="9" rx="1.5" fill="#bae6fd" class="lottie-bar-1" />
                                        <rect x="12.1" y="8" width="3.8" height="14" rx="1.5" fill="#ffffff" class="lottie-bar-2" />
                                        <rect x="18.2" y="10.5" width="3.8" height="11.5" rx="1.5" fill="#7dd3fc" class="lottie-bar-3" />
                                        <circle cx="20.5" cy="6" r="1.6" fill="#ffffff" class="lottie-sparkle" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-white font-bold text-[12px] leading-tight whitespace-nowrap [text-shadow:0_1px_6px_rgba(7,26,64,0.75)]">Nilai &amp; KKTP</div>
                                    <div class="text-blue-100 font-medium text-[10.5px] whitespace-nowrap [text-shadow:0_1px_4px_rgba(7,26,64,0.7)]">Kurikulum Merdeka</div>
                                </div>
                            </div>
                        </div>

                        {{-- Magnetic Pill 3: Rapor Digital --}}
                        <div data-magnetic="9" class="magnetic-pill group rounded-xl px-3 py-2 bg-blue-950/25 hover:bg-blue-700/45 border border-white/10 hover:border-sky-200/50 hover:shadow-[0_10px_24px_rgba(7,26,64,0.38)] cursor-default select-none">
                            <div class="relative z-10 flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/35 border border-sky-200/35 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white lottie-doc-float" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <rect x="6.5" y="4.5" width="15" height="19" rx="3" stroke="#ffffff" stroke-width="1.8" fill="rgba(255,255,255,0.14)" />
                                        <path d="M10 10.5H18" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                                        <path d="M10 14.5H16" stroke="#bae6fd" stroke-width="1.8" stroke-linecap="round" />
                                        <path d="M10 18.5H13.5" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-opacity="0.85" />
                                        <circle cx="17.5" cy="18.5" r="2" fill="#34d399" class="lottie-sparkle" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-white font-bold text-[12px] leading-tight whitespace-nowrap [text-shadow:0_1px_6px_rgba(7,26,64,0.75)]">Rapor Digital</div>
                                    <div class="text-blue-100 font-medium text-[10.5px] whitespace-nowrap [text-shadow:0_1px_4px_rgba(7,26,64,0.7)]">Siap cetak PDF</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Kanan --}}
                <div class="pt-1 flex flex-col sm:flex-row items-center justify-between text-white/90 text-[12px] gap-2 px-1 [text-shadow:0_1px_6px_rgba(7,26,64,0.8)]">
                    <p>&copy; {{ date('Y') }} {{ $pengaturan->nama_sekolah ?: 'SIAKAD SD' }}. Seluruh Hak Cipta Dilindungi.</p>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-900/50 backdrop-blur-md border border-sky-200/35">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-white font-medium text-[11.5px]">Server Aktif &amp; Sinkron</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyePupilGroup = document.getElementById('eyePupilGroup');
            let isPasswordRevealed = false;

            const resetEyePupil = function() {
                if (eyePupilGroup) {
                    eyePupilGroup.style.transform = 'translate3d(0px, 0px, 0)';
                }
            };

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function() {
                    isPasswordRevealed = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPasswordRevealed ? 'text' : 'password');
                    toggleBtn.classList.toggle('is-revealed', isPasswordRevealed);
                    toggleBtn.setAttribute('aria-pressed', isPasswordRevealed ? 'true' : 'false');
                    const label = isPasswordRevealed ? 'Sembunyikan password' : 'Tampilkan password';
                    toggleBtn.setAttribute('aria-label', label);
                    toggleBtn.setAttribute('title', label);

                    if (!isPasswordRevealed) {
                        resetEyePupil();
                    }
                });
            }

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const finePointer = window.matchMedia('(pointer: fine)').matches;

            if (!reduceMotion && finePointer) {
                // Cursor-Tracking Pupil untuk Ikon Mata Password (aktif saat password ditampilkan)
                if (toggleBtn && eyePupilGroup) {
                    document.addEventListener('mousemove', function(e) {
                        if (!isPasswordRevealed) {
                            return;
                        }
                        const rect = toggleBtn.getBoundingClientRect();
                        const centerX = rect.left + rect.width / 2;
                        const centerY = rect.top + rect.height / 2;
                        const dx = e.clientX - centerX;
                        const dy = e.clientY - centerY;
                        const distance = Math.hypot(dx, dy);
                        const angle = Math.atan2(dy, dx);
                        const intensity = Math.min(distance / 110, 1);
                        const moveX = Math.cos(angle) * 2.6 * intensity;
                        const moveY = Math.sin(angle) * 1.6 * intensity;

                        eyePupilGroup.style.transform = `translate3d(${moveX.toFixed(2)}px, ${moveY.toFixed(2)}px, 0)`;
                    });

                    document.addEventListener('mouseleave', resetEyePupil);
                }

                // Interactive Cursor Aura & Illuminated Grid di Panel Kiri
                const leftPanel = document.getElementById('leftPanel');
                if (leftPanel) {
                    leftPanel.addEventListener('mousemove', function(e) {
                        const rect = leftPanel.getBoundingClientRect();
                        leftPanel.style.setProperty('--px', (e.clientX - rect.left) + 'px');
                        leftPanel.style.setProperty('--py', (e.clientY - rect.top) + 'px');
                    });
                }

                // Magnetic Hover + Floating Lift + Spotlight untuk Glass Pills & CTA Button
                document.querySelectorAll('[data-magnetic]').forEach(function(el) {
                    const strength = parseFloat(el.getAttribute('data-magnetic')) || 8;

                    el.addEventListener('mousemove', function(e) {
                        const rect = el.getBoundingClientRect();
                        const relX = (e.clientX - rect.left) / rect.width - 0.5;
                        const relY = (e.clientY - rect.top) / rect.height - 0.5;
                        const moveX = relX * strength * 2;
                        const moveY = relY * strength * 1.5 - 3;

                        el.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                        el.style.setProperty('--my', (e.clientY - rect.top) + 'px');
                        el.style.transform = `translate3d(${moveX.toFixed(2)}px, ${moveY.toFixed(2)}px, 0) scale(1.015)`;
                    });

                    el.addEventListener('mouseleave', function() {
                        el.style.transform = 'translate3d(0px, 0px, 0) scale(1)';
                    });
                });

                // Subtle Mouse Parallax pada Background Gedung SD 3D
                const heroPanel = document.getElementById('heroPanel');
                const heroParallax = document.getElementById('heroParallax');
                if (heroPanel && heroParallax) {
                    heroPanel.addEventListener('mousemove', function(e) {
                        const rect = heroPanel.getBoundingClientRect();
                        const x = ((e.clientX - rect.left) / rect.width - 0.5) * -14;
                        const y = ((e.clientY - rect.top) / rect.height - 0.5) * -10;
                        heroParallax.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0)`;
                    });

                    heroPanel.addEventListener('mouseleave', function() {
                        heroParallax.style.transform = 'translate3d(0px, 0px, 0)';
                    });
                }
            }
        })();
    </script>
</x-guest-layout>
