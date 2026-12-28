<div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6">
    <h3 class="text-[15px] font-bold text-on-surface">Ekspor Laporan Absensi</h3>
    <p class="mt-1 text-[13px] text-on-surface-variant">Unduh laporan PDF atau data CSV/Excel dari absensi yang sudah tersimpan.</p>
    <form method="get" action="{{ $url }}" data-unduh class="mt-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 items-end gap-3">
        <div class="min-w-0">
            <label for="ekspor-rombel" class="block text-[12px] font-semibold text-on-surface-variant mb-1">Rombel</label>
            <select id="ekspor-rombel" name="rombel_id" class="w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                @if (auth()->user()->role === \App\Support\Peran::ADMIN)
                    <option value="">Semua rombel</option>
                @endif
                @foreach ($rombels as $pilihan)
                    <option value="{{ $pilihan->id }}" @selected((string) old('rombel_id', $rombelId) === (string) $pilihan->id)>{{ $pilihan->nama }} &middot; {{ $pilihan->tahunAjaran->label_efektif }}</option>
                @endforeach
            </select>
            @error('rombel_id')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="min-w-0">
            <label for="ekspor-mulai" class="block text-[12px] font-semibold text-on-surface-variant mb-1">Tanggal mulai</label>
            <input id="ekspor-mulai" type="date" name="mulai" value="{{ old('mulai', $tanggal->format('Y-m-d')) }}" required class="w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
            @error('mulai')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="min-w-0">
            <label for="ekspor-selesai" class="block text-[12px] font-semibold text-on-surface-variant mb-1">Tanggal selesai</label>
            <input id="ekspor-selesai" type="date" name="selesai" value="{{ old('selesai', $tanggal->format('Y-m-d')) }}" required class="w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
            @error('selesai')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="min-w-0">
            <label for="ekspor-format" class="block text-[12px] font-semibold text-on-surface-variant mb-1">Format</label>
            <select id="ekspor-format" name="format" class="w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                <optgroup label="Laporan"><option value="pdf" @selected(old('format', 'pdf') === 'pdf')>PDF</option></optgroup>
                <optgroup label="Data">
                    <option value="csv" @selected(old('format') === 'csv')>CSV</option>
                    <option value="xlsx" @selected(old('format') === 'xlsx')>Excel (.xlsx)</option>
                </optgroup>
            </select>
            @error('format')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">
            <span class="material-symbols-outlined text-[20px]">download</span>Unduh
        </button>
    </form>
</div>
