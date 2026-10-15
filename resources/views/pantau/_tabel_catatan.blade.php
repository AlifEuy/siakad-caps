@if (! $rombel)
    <p class="text-sm text-on-surface-variant py-8 text-center">Pilih rombel dulu.</p>
@else
    <div class="lg:col-span-3">
        @if ($mode === 'pantau')
            <p class="mb-3 rounded-xl bg-surface-container-low px-4 py-2.5 text-[12px] text-on-surface-variant">Mode pantau: catatan ditulis oleh wali kelas rombel bersangkutan.</p>
        @else
            <form method="post" action="{{ route($ruteSimpan) }}">
                @csrf
                <input type="hidden" name="rombel_id" value="{{ $rombel->id }}" class="sinkron-rombel">
        @endif
        <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
            <table class="w-full text-sm border-collapse">
                <thead class="bg-surface-container-low">
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Siswa</th>
                        <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">Status</th>
                        <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Catatan Wali</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($baris as $row)
                        <tr class="hover:bg-surface-container-low/60">
                            <td class="px-4 py-3 border-b border-surface-container">
                                <p class="font-semibold text-on-surface">{{ $row['siswa']->nama }}</p>
                                <p class="text-[11px] text-on-surface-variant">NIS {{ $row['siswa']->nis }}</p>
                            </td>
                            <td class="px-4 py-3 border-b border-surface-container text-center">
                                @if (trim((string) ($row['catatan']->teks ?? '')) !== '')
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Sudah</span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-error-container text-on-error-container">Belum</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border-b border-surface-container text-[13px]">
                                @if ($mode === 'input')
                                    <textarea name="catatan[{{ $row['siswa']->id }}]" rows="2" placeholder="Tulis catatan…" class="block w-full text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">{{ old('catatan.'.$row['siswa']->id, $row['catatan']->teks ?? '') }}</textarea>
                                @else
                                    {{ $row['catatan']->teks ?? '—' }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($mode === 'input')
                <button type="submit" class="mt-4 w-full py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Simpan Catatan</button>
            </form>
        @endif
    </div>
@endif
