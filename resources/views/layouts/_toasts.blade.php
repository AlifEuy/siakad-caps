        <div id="toast-tumpuk" class="fixed bottom-4 right-4 left-4 sm:left-auto z-[110] flex flex-col gap-2 sm:w-96">
            @php($pesanSukses = \App\Support\StatusPesan::untuk(session('status')))
            @if ($pesanSukses)
                <div x-data="{ tampil: true }" x-init="setTimeout(() => tampil = false, 4000)" x-show="tampil" x-transition class="flex items-start gap-3 rounded-xl bg-inverse-surface text-inverse-on-surface p-4 shadow-xl">
                    <span class="material-symbols-outlined text-[20px] text-green-300 shrink-0">check_circle</span>
                    <p class="flex-1 text-[13px] font-medium">{{ $pesanSukses }}</p>
                    <button type="button" @click="tampil = false" class="text-inverse-on-surface/70 hover:text-inverse-on-surface shrink-0" aria-label="Tutup notifikasi">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif
            @if ($errors->any())
                <div x-data="{ tampil: true }" x-init="setTimeout(() => tampil = false, 6000)" x-show="tampil" x-transition class="flex items-start gap-3 rounded-xl bg-error text-on-error p-4 shadow-xl">
                    <span class="material-symbols-outlined text-[20px] shrink-0">warning</span>
                    <div class="flex-1 text-[13px] font-medium">
                        <p>Periksa kembali isian berikut:</p>
                        <ul class="mt-1 list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $galat)
                                <li>{{ $galat }}</li>
                                @if ($loop->iteration >= 3)
                                    @break
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" @click="tampil = false" class="opacity-80 hover:opacity-100 shrink-0" aria-label="Tutup notifikasi">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif
        </div>

