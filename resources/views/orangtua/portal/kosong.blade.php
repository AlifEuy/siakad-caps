<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Portal Orang Tua</h2>
                <div class="mt-3">
                    @include('orangtua.portal._nav')
                </div>
            </div>

            <div class="px-6 pb-6">
                <p class="text-sm text-on-surface-variant py-8 text-center">{{ $pesan ?? 'Belum ada data anak tertaut pada akun ini.' }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
