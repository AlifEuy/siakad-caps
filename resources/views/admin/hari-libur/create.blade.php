<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.hari-libur.store') }}" class="space-y-6">
            @csrf
            <div>
                <x-input-label for="keterangan" value="Keterangan" />
                <x-text-input id="keterangan" name="keterangan" type="text" class="mt-1 block w-full" :value="old('keterangan')" placeholder="mis. Classmeeting" required />
                <x-input-error class="mt-2" :messages="$errors->get('keterangan')" />
            </div>
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="tanggal" value="Tanggal" />
                    <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('tanggal')" />
                </div>
                <div>
                    <x-input-label for="tanggal_selesai" value="Sampai tanggal (opsional, untuk rentang)" />
                    <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="old('tanggal_selesai')" />
                    <x-input-error class="mt-2" :messages="$errors->get('tanggal_selesai')" />
                </div>
            </div>
            <p class="text-[13px] text-on-surface-variant">Isi tanggal selesai untuk libur beberapa hari sekaligus (mis. classmeeting). Tanggal yang sudah terdaftar dilewati otomatis.</p>

                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Hari Libur Tanggal</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Satu tanggal untuk libur sehari; rentang untuk beberapa hari.</li>
                <li>Tanggal yang sudah terdaftar dilewati otomatis.</li>
                <li>Tanggal libur memblokir presensi guru dan admin.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
