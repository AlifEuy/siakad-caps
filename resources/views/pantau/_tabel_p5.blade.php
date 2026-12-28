@if (! $projek || ! $rombel)
    <p class="text-sm text-on-surface-variant py-8 text-center">Pilih projek dan rombel dulu.</p>
@else
    <div class="grid lg:grid-cols-5 gap-4 items-start">
        <div class="lg:col-span-3">
            @if ($mode === 'pantau')
                <p class="mb-3 rounded-xl bg-surface-container-low px-4 py-2.5 text-[12px] text-on-surface-variant">Mode pantau: admin tidak menginput nilai. Penginputan dilakukan pembina projek / wali kelas.</p>
            @else
                <form method="post" action="{{ route($ruteSimpan) }}">
                    @csrf
                    <input type="hidden" name="projek_id" value="{{ $projek->id }}" class="sinkron-projek">
                    <input type="hidden" name="rombel_id" value="{{ $rombel->id }}" class="sinkron-rombel">
            @endif
            <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-surface-container-low">
                        <tr>
                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Siswa</th>
                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">Predikat</th>
                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Deskripsi</th>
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
                                    @if ($mode === 'input')
                                        <select name="nilai[{{ $row['siswa']->id }}][predikat]" class="block w-28 mx-auto text-sm border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                            <option value="">—</option>
                                            @foreach (\App\Models\NilaiP5::PREDIKAT as $nilai => $label)
                                                <option value="{{ $nilai }}" @selected(old('nilai.'.$row['siswa']->id.'.predikat', $row['nilai']->predikat ?? '') === $nilai) title="{{ $label }}">{{ $nilai }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-surface-container text-on-surface">{{ $row['nilai']->predikat ?? '—' }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 border-b border-surface-container text-[13px]">
                                    @if ($mode === 'input')
                                        <input type="text" name="nilai[{{ $row['siswa']->id }}][deskripsi]" value="{{ old('nilai.'.$row['siswa']->id.'.deskripsi', $row['nilai']->deskripsi ?? '') }}" placeholder="Deskripsi singkat" class="block w-full text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                    @else
                                        {{ $row['nilai']->deskripsi ?? '—' }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($mode === 'input')
                    <button type="submit" class="mt-4 w-full py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Simpan Nilai P5</button>
                </form>
            @endif
        </div>

        <div class="lg:col-span-2 space-y-4">
            <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                <div class="flex items-center justify-between">
                    <p class="font-bold text-on-surface text-[15px]">Keterisian</p>
                    <span class="text-[12px] text-on-surface-variant">{{ $keterisian['terisi'] }}/{{ $keterisian['total'] }}</span>
                </div>
                <div class="mt-2 h-2 rounded-full bg-surface-container overflow-hidden">
                    <div class="h-full bg-primary-container rounded-full" style="width: {{ $keterisian['total'] > 0 ? round($keterisian['terisi'] / $keterisian['total'] * 100) : 0 }}%;"></div>
                </div>
                <p class="mt-2 text-[12px] text-on-surface-variant">{{ \App\Models\ProjekP5::labelTema($projek->tema) }} &middot; {{ $projek->tahunAjaran->nama }} {{ ucfirst($projek->tahunAjaran->semester) }}</p>
            </div>
            <div class="ui-soft-card rounded-xl bg-surface-container-low p-4 text-[12px] text-on-surface-variant">
                Predikat perkembangan: MB (Mulai Berkembang), SB (Sedang Berkembang), BSH (Berkembang Sesuai Harapan), SAB (Sangat Berkembang).
            </div>
        </div>
    </div>
@endif
