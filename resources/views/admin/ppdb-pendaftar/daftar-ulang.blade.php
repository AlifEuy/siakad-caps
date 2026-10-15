<x-app-layout>

    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="lg:col-span-3 bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
            <p class="font-bold text-on-surface text-[15px]">{{ $pendaftar->nama }}</p>
            <p class="text-[13px] text-on-surface-variant">{{ $pendaftar->no_registrasi }} &middot; Jalur {{ ucfirst($pendaftar->jalur) }}</p>
            <p class="mt-3 rounded-xl bg-surface-container-low px-4 py-3 text-[13px] text-on-surface-variant">Sistem menerbitkan NIS, menempatkan ke Rombel kelas 1, dan membuat akun Orang Tua. Kredensial ditampilkan sekali untuk diteruskan manual.</p>

            <form method="post" action="{{ route('admin.ppdb-pendaftar.daftar-ulang', $pendaftar) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <x-input-label for="rombel_id" value="Rombel Kelas 1 Tujuan" />
                    <select id="rombel_id" name="rombel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                        @foreach ($rombel as $row)
                            <option value="{{ $row->id }}" @selected(old('rombel_id') == $row->id)>Kelas {{ $row->tingkat }}{{ $row->nama }} — terisi {{ $row->siswa_count }}/{{ $row->kapasitas }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('rombel_id')" />
                    <x-input-error class="mt-2" :messages="$errors->get('status')" />
                </div>
                <button type="submit" class="w-full py-3.5 rounded-full bg-primary text-on-primary font-semibold text-[15px]">Eksekusi Daftar Ulang</button>
            </form>
        </div>
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Yang Terjadi</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>NIS diterbitkan otomatis (tahun masuk + nomor urut).</li>
                <li>Siswa ditempatkan ke Rombel kelas 1 yang dipilih, bila belum penuh.</li>
                <li>Akun Orang Tua dibuat; kredensial tampil sekali untuk diteruskan manual.</li>
                <li>Status pendaftar menjadi daftar ulang dan terkunci.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
