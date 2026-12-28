<x-app-layout>
    <div class="ui-card w-full max-w-2xl p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
        <form method="post" action="{{ route('admin.pengumuman.store') }}" class="space-y-6">
            @csrf
            <div>
                <x-input-label for="judul" value="Judul" />
                <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul')" required />
                <x-input-error class="mt-2" :messages="$errors->get('judul')" />
            </div>
            <div>
                <x-input-label for="isi" value="Isi" />
                <textarea id="isi" name="isi" rows="5" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">{{ old('isi') }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('isi')" />
            </div>
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="target" value="Target" />
                    <select id="target" name="target" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                        <option value="semua" @selected(old('target', 'semua') === 'semua')>Semua</option>
                        <option value="guru" @selected(old('target') === 'guru')>Guru</option>
                        <option value="orang_tua" @selected(old('target') === 'orang_tua')>Orang Tua</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('target')" />
                </div>
                <div>
                    <x-input-label for="tayang_at" value="Tayang pada (opsional)" />
                    <x-text-input id="tayang_at" name="tayang_at" type="datetime-local" class="mt-1 block w-full" :value="old('tayang_at')" />
                    <x-input-error class="mt-2" :messages="$errors->get('tayang_at')" />
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input id="pin" name="pin" type="checkbox" value="1" @checked(old('pin')) class="rounded border-outline-variant">
                <x-input-label for="pin" value="Sematkan di paling atas" />
            </div>

            <x-primary-button>Simpan</x-primary-button>
        </form>
    </div>
</x-app-layout>
