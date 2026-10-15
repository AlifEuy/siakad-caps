<x-app-layout>
    <div class="w-full">
        <h1 class="text-headline-lg text-on-surface tracking-tight">Halo, {{ Auth::user()->name }}</h1>
        <p class="mt-2 text-on-surface-variant text-[15px]">Pantau perkembangan belajar anak Anda melalui portal orang tua.</p>
        <div class="mt-6">
            <a href="{{ route('orang-tua.beranda') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Buka Portal Anak</a>
        </div>
    </div>
</x-app-layout>
