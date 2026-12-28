<x-ppdb-layout>
    <div class="max-w-lg mx-auto">
        <h1 class="text-headline-lg text-on-surface tracking-tight">Perbaiki Berkas PPDB</h1>
        <p class="mt-1 text-on-surface-variant text-[15px]">Masukkan data pendaftar untuk mengunggah ulang berkas yang ditandai tidak sesuai.</p>

        <div class="mt-4 rounded-xl bg-secondary-container text-on-secondary-container px-4 py-3 text-[13px]">
            Gunakan NIK dan tanggal lahir yang sama dengan saat mendaftar. Hanya berkas yang ditolak yang perlu diunggah ulang.
        </div>

        <form method="post" action="{{ route('ppdb.perbaikan.periksa') }}" class="ui-card mt-6 rounded-xl bg-surface-container-lowest p-6 shadow space-y-5">
            @csrf
            <div>
                <x-input-label for="nik" value="NIK Calon Siswa (16 digit)" />
                <x-text-input id="nik" name="nik" type="text" inputmode="numeric" class="mt-1 block w-full" :value="old('nik')" required placeholder="16 digit angka sesuai KK" />
                <x-input-error class="mt-2" :messages="$errors->get('nik')" />
            </div>
            <div>
                <x-input-label for="tanggal_lahir" value="Tanggal Lahir Siswa" />
                <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir')" required />
                <x-input-error class="mt-2" :messages="$errors->get('tanggal_lahir')" />
            </div>
            <button type="submit" class="w-full py-3.5 rounded-full bg-primary-container text-on-primary font-semibold text-[15px] shadow-lg shadow-primary/20">Lanjut Perbaiki Berkas</button>
        </form>
    </div>
</x-ppdb-layout>
