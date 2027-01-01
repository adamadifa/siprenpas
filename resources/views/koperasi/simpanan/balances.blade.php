@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $atmColors = ['#0f172a', '#0c4a6e', '#312e81', '#134e4a', '#3f3f46'];
@endphp
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
    <!-- Master ATM Card: Total Simpanan -->
    <div class="relative overflow-hidden rounded-xl p-4 text-white shadow-sm flex flex-col justify-between min-h-[136px]" style="background-color: {{ $themeColor1 }};">
        <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/[0.07] pointer-events-none"></div>
        <div class="absolute -right-2 -bottom-8 w-28 h-28 rounded-full bg-white/[0.05] pointer-events-none"></div>

        <!-- Top Row: Chip & Contactless -->
        <div class="relative z-10 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-5 rounded bg-amber-300 border border-amber-200/80 grid grid-cols-2 gap-px p-0.5">
                    <span class="border border-amber-600/30 rounded-[1px]"></span>
                    <span class="border border-amber-600/30 rounded-[1px]"></span>
                </div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-white/80">Total Simpanan</span>
            </div>
            <i class="ti ti-wifi rotate-90 text-sm text-white/70"></i>
        </div>

        <!-- Middle: Balance -->
        <div class="relative z-10 my-2.5">
            <div class="text-xl font-black tracking-tight tabular-nums text-white">Rp {{ formatRupiah($total) }}</div>
        </div>

        <!-- Bottom Row: Card Number & Emblem -->
        <div class="relative z-10 flex items-center justify-between text-[10px] text-white/75">
            <span class="font-semibold tracking-widest tabular-nums">&bull;&bull;&bull;&bull; &bull;&bull;&bull;&bull; ALL</span>
            <div class="flex items-center">
                <span class="w-4 h-4 rounded-full bg-rose-500/90 inline-block"></span>
                <span class="w-4 h-4 rounded-full bg-amber-400/90 inline-block -ml-1.5"></span>
            </div>
        </div>
    </div>

    <!-- Per-Jenis Simpanan ATM Cards -->
    @forelse($saldo_simpanan as $s)
        @php
            $cardBg = $atmColors[$loop->index % count($atmColors)];
        @endphp
        <div class="relative overflow-hidden rounded-xl p-4 text-white shadow-sm flex flex-col justify-between min-h-[136px]" style="background-color: {{ $cardBg }};">
            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/[0.06] pointer-events-none"></div>

            <!-- Top Row: Chip & Kode -->
            <div class="relative z-10 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-7 h-5 rounded bg-slate-200/90 border border-white/60 grid grid-cols-2 gap-px p-0.5 shrink-0">
                        <span class="border border-slate-400/40 rounded-[1px]"></span>
                        <span class="border border-slate-400/40 rounded-[1px]"></span>
                    </div>
                    <h3 class="text-[11px] font-bold text-white/85 truncate m-0">{{ $s->jenis_simpanan }}</h3>
                </div>
                <span class="px-1.5 py-0.5 rounded bg-white/15 text-white font-bold text-[10px] border border-white/20 shrink-0 tabular-nums">{{ $s->kode_simpanan }}</span>
            </div>

            <!-- Middle: Balance -->
            <div class="relative z-10 my-2.5">
                <div class="text-lg font-extrabold tracking-tight tabular-nums text-white">Rp {{ formatRupiah($s->jumlah) }}</div>
            </div>

            <!-- Bottom Row -->
            <div class="relative z-10 flex items-center justify-between gap-2 text-[10px] text-white/75">
                <span class="font-semibold tracking-widest tabular-nums">&bull;&bull;&bull;&bull; &bull;&bull;&bull;&bull; {{ $s->kode_simpanan }}</span>
                @if(request()->routeIs('simpanan.simpanansaya'))
                    <button type="button"
                        class="h-[24px] px-2.5 rounded-md bg-white/15 hover:bg-white/25 text-white border border-white/20 font-bold text-[10px] inline-flex items-center gap-1 transition cursor-pointer"
                        data-dialog-title="Mutasi {{ $s->jenis_simpanan }}"
                        data-url="{{ route('simpanan.mutasisimpanan', $s->kode_simpanan) }}">
                        <span>Mutasi</span>
                        <i class="ti ti-chevron-right text-xs"></i>
                    </button>
                @else
                    <i class="ti ti-wifi rotate-90 text-xs text-white/65"></i>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white border border-slate-200/90 rounded-xl p-4 text-xs text-slate-400 flex items-center justify-center min-h-[136px]">
            Belum ada saldo simpanan.
        </div>
    @endforelse
</section>
