<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.tahun-ajaran.update', $tahun) }}" class="space-y-6">
                @csrf
                @method('put')
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="nama_display" value="Tahun" />
                        <x-text-input id="nama_display" type="text" readonly disabled class="mt-1 block w-full bg-surface-container-low" :value="$tahun->nama" />
                    </div>
                    <div>
                        <x-input-label for="semester_display" value="Semester" />
                        <x-text-input id="semester_display" type="text" readonly disabled class="mt-1 block w-full bg-surface-container-low" :value="ucfirst($tahun->semester)" />
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                        <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai', $tahun->tanggal_mulai?->format('Y-m-d'))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('tanggal_mulai')" />
                    </div>
                    <div>
                        <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                        <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="old('tanggal_selesai', $tahun->tanggal_selesai?->format('Y-m-d'))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('tanggal_selesai')" />
                    </div>
                </div>
                <div>
                    <x-input-label for="kunci_nilai" value="Kunci Nilai Per Tanggal (opsional — guru terkunci setelahnya)" />
                    <x-text-input id="kunci_nilai" name="kunci_nilai" type="date" class="mt-1 block w-full" :value="old('kunci_nilai', $tahun->kunci_nilai?->format('Y-m-d'))" />
                    <x-input-error class="mt-2" :messages="$errors->get('kunci_nilai')" />
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.tahun-ajaran.index') }}" class="px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Batal</a>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Ketentuan</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Satu baris = satu semester berjalan.</li>
                <li>Tahun + Semester terkunci setelah dibuat.</li>
                <li>Hanya satu periode yang aktif dalam satu waktu.</li>
                <li>Rombel dan PPDB mengacu ke baris Ganjil sebagai identitas tahun.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
