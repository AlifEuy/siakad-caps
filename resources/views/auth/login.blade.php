<x-guest-layout>
    <div class="w-full min-h-screen flex flex-col lg:flex-row bg-surface">
        <div class="w-full lg:w-1/2 bg-surface-container-lowest flex flex-col justify-between px-8 py-10 lg:px-16 lg:py-12 relative z-10 shadow-sm">
            <div class="flex items-center justify-between w-full max-w-[420px] mx-auto">
                <div class="flex items-center gap-3">
                    @if (! empty($pengaturan->logo_path))
                        <img src="{{ Storage::url($pengaturan->logo_path) }}" alt="Logo sekolah" class="w-10 h-10 rounded-xl object-cover shadow-sm">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[24px]">school</span>
                        </div>
                    @endif
                    <div class="flex flex-col">
                        <span class="font-body-md font-bold tracking-tight text-on-surface">SIAKAD SD</span>
                        <span class="text-[12px] leading-4 text-on-surface-variant">{{ $pengaturan->nama_sekolah ?: 'Sistem Informasi Akademik' }}</span>
                    </div>
                </div>
                @if ($tahunAktif)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface text-[11px] font-semibold tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        T.A. {{ $tahunAktif->nama }}
                    </span>
                @endif
            </div>

            <div class="w-full max-w-[420px] mx-auto my-auto py-8">
                <div class="mb-6">
                    <h1 class="text-headline-lg text-on-surface tracking-tight mb-1.5">Masuk ke SIAKAD SD</h1>
                    <p class="text-on-surface-variant text-[15px]">Gunakan akun yang diberikan oleh sekolah</p>
                </div>

                @if ($errors->has('login'))
                    <div class="bg-error-container text-on-error-container px-4 py-3 rounded-xl text-label-md flex items-start gap-3 mb-6 shadow-sm" role="alert">
                        <span class="material-symbols-outlined text-[20px] text-error flex-shrink-0 mt-0.5" style="font-variation-settings: 'FILL' 1;">error</span>
                        <span class="leading-snug">Username/email atau password salah. Silakan periksa kembali kredensial Anda.</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-on-surface font-semibold mb-1.5 text-[13px]" for="login">Username atau Email</label>
                        <div class="relative rounded-xl bg-surface-container-low transition-all focus-within:bg-surface-container-lowest focus-within:shadow-md">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">badge</span>
                            <input class="w-full pl-11 pr-4 py-3.5 text-[14px] bg-transparent text-on-surface placeholder:text-outline-variant focus:outline-none rounded-xl" id="login" name="login" type="text" placeholder="misal: nip.19850120... atau email resmi" value="{{ old('login') }}" required autofocus>
                        </div>
                    </div>
                    <div>
                        <label class="block text-on-surface font-semibold mb-1.5 text-[13px]" for="password">Password</label>
                        <div class="relative rounded-xl bg-surface-container-low transition-all focus-within:bg-surface-container-lowest focus-within:shadow-md">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">lock</span>
                            <input class="w-full pl-11 pr-12 py-3.5 text-[14px] bg-transparent text-on-surface placeholder:text-outline-variant focus:outline-none rounded-xl" id="password" name="password" type="password" placeholder="••••••••" required autocomplete="current-password">
                            <button aria-label="Tampilkan atau sembunyikan password" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors p-1 flex items-center justify-center rounded-lg" id="togglePassword" type="button">
                                <span class="material-symbols-outlined text-[20px]" id="eyeIcon">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input name="remember" type="checkbox" class="w-4 h-4 rounded text-primary bg-surface-container accent-primary focus:ring-0 focus:outline-none cursor-pointer">
                            <span class="text-on-surface-variant text-[13px]">Ingat saya di perangkat ini</span>
                        </label>
                    </div>
                    <div class="pt-2">
                        <button class="w-full py-3.5 px-6 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20 hover:bg-primary transition-all duration-200 flex items-center justify-center gap-2 group cursor-pointer" type="submit">
                            <span>Masuk ke Akun</span>
                            <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                        </button>
                    </div>
                    <div class="text-center pt-2">
                        <p class="text-on-surface-variant text-[13px]">Lupa password? <span class="text-primary font-semibold ml-0.5">Hubungi Admin/TU sekolah</span>.</p>
                    </div>
                </form>
            </div>

            <div class="w-full max-w-[420px] mx-auto pt-6 flex items-center justify-center gap-2 text-outline text-[12px]">
                <span class="material-symbols-outlined text-[15px]">verified_user</span>
                <span>Enkripsi Keamanan Sistem Informasi Akademik Resmi</span>
            </div>
        </div>

        <div class="w-full lg:w-1/2 bg-surface-container-low min-h-[500px] lg:min-h-screen relative overflow-hidden flex flex-col justify-between p-8 sm:p-12 lg:p-16">
            <div class="absolute -right-20 -top-20 w-96 h-96 rounded-full bg-secondary-container/40 blur-3xl pointer-events-none"></div>
            <div class="absolute left-10 bottom-20 w-80 h-80 rounded-full bg-primary-fixed/30 blur-2xl pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-tr from-surface-container-low via-surface-container to-secondary-container/20 opacity-70 pointer-events-none"></div>

            <div class="relative z-10 max-w-xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface-container-lowest text-primary shadow-sm mb-6">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                    <span class="font-semibold tracking-wide text-xs">Sistem Informasi Akademik SD Terpadu</span>
                </div>
                <h2 class="text-headline-lg lg:text-[40px] lg:leading-[48px] text-on-surface tracking-tight font-bold mb-3">Satu sistem untuk absensi, nilai, dan rapor.</h2>
                <p class="text-on-surface-variant text-[15px] leading-relaxed max-w-md">Mendukung digitalisasi terintegrasi untuk guru, wali kelas, kepala sekolah, serta orang tua murid.</p>
            </div>

            <div class="relative z-10 my-8 py-4 w-full max-w-lg mx-auto">
                <div class="bg-surface-container-lowest rounded-xl p-5 shadow-xl relative z-20 -rotate-1 border border-surface-variant/40">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-on-surface text-[14px]">Kehadiran Harian</h3>
                                <span class="text-outline text-[11px]">Semester berjalan • Kurikulum Merdeka</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-bold text-[12px]">Tepat Waktu</span>
                    </div>
                    <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                        <div class="bg-primary-container h-full rounded-full" style="width: 96.4%;"></div>
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-xl p-4 shadow-xl -mt-6 ml-8 relative z-30 border border-surface-variant/40">
                    <div class="flex items-center justify-between pb-3 mb-2.5 bg-surface-container-high/30 -mx-4 -mt-4 px-4 pt-3.5 rounded-t-xl">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                            <span class="font-bold text-[13px] text-on-surface">Validasi Capaian Rapor Siswa</span>
                        </div>
                        <span class="text-[11px] text-outline font-medium">Fase B • Kurikulum Merdeka</span>
                    </div>
                    <div class="flex items-center justify-between text-xs py-1.5 px-2 rounded-lg bg-surface-container-low">
                        <span class="font-semibold text-on-surface">Sumatif-only • KKTP per TP</span>
                        <span class="text-[10px] font-semibold text-primary">Sesuai PPA</span>
                    </div>
                </div>

                <div class="bg-surface-container-lowest/90 backdrop-blur-md rounded-xl p-3.5 shadow-lg -mt-4 mr-6 relative z-10 border border-surface-variant/40">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-outline text-[16px]">picture_as_pdf</span>
                            <span class="text-xs font-semibold text-on-surface">Rapor Digital Siap Cetak</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-[10px] font-bold">PDF A4/F4</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-4 flex flex-col sm:flex-row items-center justify-between text-outline text-[12px] gap-2">
                <p>&copy; {{ date('Y') }} {{ $pengaturan->nama_sekolah ?: 'SIAKAD SD' }}. Seluruh Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-3">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-primary"></span>
                    <span>Server Aktif &amp; Sinkron</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (toggleBtn && passwordInput && eyeIcon) {
                toggleBtn.addEventListener('click', function() {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
                });
            }
        })();
    </script>
</x-guest-layout>
