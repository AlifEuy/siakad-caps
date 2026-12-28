<x-app-layout>
    <div class="w-full max-w-4xl">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-[20px] font-bold text-on-surface">Detail Siswa</h2>
                <p class="text-[13px] text-on-surface-variant">{{ $siswa->nis }} &middot; {{ $siswa->nama }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.siswa.index') }}" class="ui-soft-card inline-flex items-center gap-1.5 px-4 py-2.5 border border-outline-variant text-on-surface text-sm font-semibold rounded-lg hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Kembali
                </a>
                <a href="{{ route('admin.siswa.edit', $siswa) }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    Ubah
                </a>
            </div>
        </div>

        <div class="grid md:grid-cols-5 gap-4 items-start">
            <div class="ui-card md:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6 text-center">
                @if ($siswa->foto)
                    <img src="{{ Storage::url($siswa->foto) }}" alt="Foto {{ $siswa->nama }}" class="mx-auto w-32 h-32 rounded-2xl object-cover shadow">
                @else
                    <div class="mx-auto w-32 h-32 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center text-[42px] font-bold">
                        {{ strtoupper(mb_substr($siswa->nama, 0, 1)) }}
                    </div>
                @endif
                <p class="mt-4 text-[17px] font-bold text-on-surface">{{ $siswa->nama }}</p>
                <p class="text-[13px] text-on-surface-variant">{{ $siswa->rombel?->nama ?? 'Belum ditempatkan' }}</p>
                @php
                    $warnaStatus = match ($siswa->status) {
                        \App\Models\Siswa::AKTIF => 'bg-green-100 text-green-800',
                        \App\Models\Siswa::LULUS => 'bg-primary-fixed text-on-primary-fixed-variant',
                        default => 'bg-surface-container-high text-on-surface-variant',
                    };
                @endphp
                <span class="mt-3 inline-block px-2.5 py-1 rounded-full text-[11px] font-bold {{ $warnaStatus }}">{{ ucfirst($siswa->status) }}</span>
            </div>

            <div class="ui-card md:col-span-3 bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
                <h3 class="font-bold text-on-surface text-[15px]">Identitas</h3>
                <dl class="mt-4 space-y-3 text-[13px]">
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">NIS</dt><dd class="font-semibold text-on-surface text-right">{{ $siswa->nis }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">NISN</dt><dd class="font-semibold text-on-surface text-right">{{ $siswa->nisn ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Jenis Kelamin</dt><dd class="font-semibold text-on-surface text-right">{{ $siswa->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Tanggal Lahir</dt><dd class="font-semibold text-on-surface text-right">{{ $siswa->tanggal_lahir->format('d/m/Y') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Rombel</dt><dd class="font-semibold text-on-surface text-right">{{ $siswa->rombel ? $siswa->rombel->nama.' ('.$siswa->rombel->tahunAjaran->label_efektif.')' : '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Orang Tua</dt><dd class="font-semibold text-on-surface text-right">{{ $siswa->orangTua?->name ?? '-' }}</dd></div>
                </dl>
                <div class="mt-4 border-t border-surface-variant pt-4">
                    <p class="text-[12px] font-semibold text-on-surface-variant">Alamat</p>
                    <p class="mt-1 text-[13px] text-on-surface">{{ $siswa->alamat ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
