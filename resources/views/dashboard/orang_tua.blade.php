<x-app-layout>
    <div class="w-full">
        <x-page-hero :title="'Halo, '.Auth::user()->name" description="Pantau perkembangan belajar anak Anda melalui portal orang tua." eyebrow="Ruang Orang Tua" icon="family_restroom" />
        <div class="mt-6">
            <a href="{{ route('orang-tua.beranda') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Buka Portal Anak</a>
        </div>
    </div>
</x-app-layout>
