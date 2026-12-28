<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
            <form method="post" action="{{ route('admin.hari-libur.update', $libur) }}" class="space-y-6">
            @csrf
            @method('put')
            <div>
                <x-input-label for="keterangan" value="Keterangan" />
                <x-text-input id="keterangan" name="keterangan" type="text" class="mt-1 block w-full" :value="old('keterangan', $libur->keterangan)" required />
                <x-input-error class="mt-2" :messages="$errors->get('keterangan')" />
            </div>
            <div>
                <x-input-label for="tanggal" value="Tanggal" />
                <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal', $libur->tanggal->format('Y-m-d'))" required />
                <x-input-error class="mt-2" :messages="$errors->get('tanggal')" />
            </div>

            <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
        <div class="ui-card lg:col-span-2 bg-surface-container-lowest rounded-xl shadow p-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">info</span>
                <p class="font-bold text-on-surface text-[14px]">Hari Libur Tanggal</p>
            </div>
            <ul class="mt-3 space-y-2 text-[13px] text-on-surface-variant list-disc pl-5">
                <li>Ubah satu tanggal per baris.</li>
                <li>Tanggal libur memblokir presensi guru dan admin.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
