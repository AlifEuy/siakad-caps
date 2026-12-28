<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Kenaikan</h2>
            </div>

            <div class="px-6 pb-6 grid sm:grid-cols-2 gap-4">
                @php($siapNaikKelas = ($aktif && $aktif->semester === 'genap' && ($finalBelum ?? 0) === 0 && ($adaTahunBerikut ?? false)))
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-5">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[24px]">trending_up</span>
                        <p class="font-bold text-on-surface text-[16px]">Naik Kelas</p>
                    </div>
                    <p class="mt-2 text-[13px] text-on-surface-variant">Sidang per rombel dan eksekusi kolektif: rekomendasi Naik/Pertimbangan/Tinggal, musyawarah kasus Tinggal, pindah rombel, dan status lulus.</p>
                    <ul class="mt-2 space-y-1 text-[13px]">
                        <li class="flex items-center gap-1.5 {{ ($aktif && $aktif->semester === 'genap') ? 'text-on-surface' : 'text-error' }}">
                            <span class="material-symbols-outlined text-[18px]">{{ ($aktif && $aktif->semester === 'genap') ? 'check_circle' : 'cancel' }}</span>
                            Periode aktif Genap
                            @unless ($aktif && $aktif->semester === 'genap')
                                — <a href="{{ route('admin.kenaikan.index') }}" class="text-primary font-semibold hover:underline">naik semester dulu</a>
                            @endunless
                        </li>
                        <li class="flex items-center gap-1.5 {{ ($adaTahunBerikut ?? false) ? 'text-on-surface' : 'text-error' }}">
                            <span class="material-symbols-outlined text-[18px]">{{ ($adaTahunBerikut ?? false) ? 'check_circle' : 'cancel' }}</span>
                            Tahun ajaran berikutnya (Ganjil) tersedia
                            @unless ($adaTahunBerikut ?? false)
                                — <a href="{{ route('admin.tahun-ajaran.create') }}" class="text-primary font-semibold hover:underline">buat dulu</a>
                            @endunless
                        </li>
                    </ul>
                    <form method="get" action="{{ route('admin.kenaikan.kelas') }}" class="mt-3">
                        <button type="submit" @disabled(! ($aktif && $aktif->semester === 'genap' && ($adaTahunBerikut ?? false))) class="w-full py-2.5 rounded-full bg-primary text-on-primary text-sm font-semibold shadow disabled:opacity-50 disabled:cursor-not-allowed">Buka Sidang ›</button>
                    </form>
                </div>

                <div class="ui-soft-card rounded-xl bg-surface-container-low p-5">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[24px]">calendar_month</span>
                        <p class="font-bold text-on-surface text-[16px]">Naik Semester</p>
                    </div>
                    @if (! $aktif)
                        <p class="mt-2 text-[13px] text-on-surface-variant">Belum ada periode aktif.</p>
                    @elseif ($aktif->semester === 'genap')
                        <p class="mt-2 text-[13px] text-on-surface-variant">Semester Genap {{ $aktif->nama }} sedang berjalan. Tidak ada yang dipindahkan.</p>
                    @else
                        <p class="mt-2 text-[13px] text-on-surface-variant">Periode berjalan: {{ $aktif->nama }} Ganjil → Genap. Murid, rombel, jadwal, dan TP tetap; yang berganti hanya periode data semester.</p>
                        <ul class="mt-2 space-y-1 text-[13px]">
                            <li class="flex items-center gap-1.5 {{ $genap ? 'text-on-surface' : 'text-error' }}">
                                <span class="material-symbols-outlined text-[18px]">{{ $genap ? 'check_circle' : 'cancel' }}</span>
                                Baris Genap {{ $aktif->nama }} {{ $genap ? 'tersedia' : '' }}
                                @unless ($genap)
                                    — <a href="{{ route('admin.tahun-ajaran.create') }}" class="text-primary font-semibold hover:underline">buat dulu</a>
                                @endunless
                            </li>
                            <li class="flex items-start gap-1.5 {{ $finalBelum === 0 ? 'text-on-surface' : 'text-error' }}">
                                <span class="material-symbols-outlined text-[18px]">{{ $finalBelum === 0 ? 'check_circle' : 'cancel' }}</span>
                                <span>
                                    @if ($finalBelum === 0)
                                        Semua rombel sudah final
                                    @else
                                        {{ $finalBelum }} rombel belum final: <span class="font-semibold">{{ $rombelBelumFinal->implode(', ') }}</span>.
                                        Finalisasi dilakukan oleh Guru Kelas melalui menu Rapor. Lengkap belum berarti final; rapor harus difinalisasi per rombel.
                                        <a href="{{ route('admin.rapor.index') }}" class="text-primary font-semibold hover:underline">Lihat status rapor</a>
                                    @endif
                                </span>
                            </li>
                        </ul>
                        <form method="post" action="{{ route('admin.kenaikan.naik-semester') }}" class="mt-3" data-konfirmasi="Periode aktif berpindah ke Genap. Data ganjil terkunci sebagai arsip." data-judul="Naik ke semester genap?" data-ya="Ya, Naik" data-varian="utama">
                            @csrf
                            <button type="submit" @disabled(! $genap || $finalBelum > 0) class="w-full py-2.5 rounded-full bg-primary text-on-primary text-sm font-semibold shadow disabled:opacity-50 disabled:cursor-not-allowed">Naik ke Semester Genap</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
