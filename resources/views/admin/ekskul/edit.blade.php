<x-app-layout>
    <div class="ui-card w-full max-w-2xl p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
        <form method="post" action="{{ route('admin.ekskul.update', $ekskul) }}" class="space-y-6">
            @csrf
            @method('put')
            <div>
                <x-input-label for="nama" value="Nama Kegiatan" />
                <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $ekskul->nama)" required />
                <x-input-error class="mt-2" :messages="$errors->get('nama')" />
            </div>
            <div>
                <x-input-label for="jenis" value="Jenis" />
                <select id="jenis" name="jenis" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                    @foreach (\App\Models\Ekskul::JENIS as $nilai)
                        <option value="{{ $nilai }}" @selected(old('jenis', $ekskul->jenis) === $nilai)>{{ ucfirst($nilai) }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('jenis')" />
            </div>
            <div>
                <x-input-label for="pembina_user_id" value="Pembina (opsional)" />
                <select id="pembina_user_id" name="pembina_user_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm focus:border-primary focus:ring-primary">
                    <option value="">— Tanpa pembina khusus —</option>
                    @foreach ($pembinas as $guru)
                        <option value="{{ $guru->id }}" @selected(old('pembina_user_id', $ekskul->pembina_user_id) == $guru->id)>{{ $guru->name }} ({{ \App\Support\Peran::label($guru->role) }})</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('pembina_user_id')" />
            </div>

            <x-primary-button>Simpan</x-primary-button>
        </form>
    </div>
</x-app-layout>
