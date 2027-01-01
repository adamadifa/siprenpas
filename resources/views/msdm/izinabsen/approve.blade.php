@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $lama = hitungHari($izinabsen->dari, $izinabsen->sampai);
@endphp
<form action="{{ route('izinabsen.storeapprove', Crypt::encrypt($izinabsen->kode_izin)) }}" method="POST" id="formApproveizin" class="space-y-3">
    @csrf

    <!-- Employee Information Header Card -->
    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs"
             style="background-color: {{ $themeColor1 }};">
            {{ strtoupper(substr($izinabsen->nama_lengkap, 0, 1)) }}
        </div>
        <div class="min-w-0 flex-1">
            <h4 class="text-xs sm:text-sm font-bold text-slate-900 truncate mb-0.5">
                {{ $izinabsen->nama_lengkap }}
            </h4>
            <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500">
                <span class="font-semibold text-slate-700 tabular-nums">{{ $izinabsen->npp }}</span>
                <span>&bull;</span>
                <span>{{ $izinabsen->nama_jabatan ?? '-' }}</span>
                <span>&bull;</span>
                <span class="font-semibold" style="color: {{ $themeColor1 }};">{{ $izinabsen->nama_unit ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Request Details Grid -->
    <div class="rounded-xl border border-slate-200/90 overflow-hidden divide-y divide-slate-100 text-xs">
        <div class="flex items-center justify-between px-3.5 py-2 bg-white">
            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                <i class="ti ti-barcode text-slate-400"></i> Kode Izin
            </span>
            <span class="font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded text-[11px] tabular-nums">
                {{ $izinabsen->kode_izin }}
            </span>
        </div>
        <div class="flex items-center justify-between px-3.5 py-2 bg-white">
            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                <i class="ti ti-calendar text-slate-400"></i> Tanggal Pengajuan
            </span>
            <span class="font-semibold text-slate-800 tabular-nums">
                {{ DateToIndo($izinabsen->tanggal) }}
            </span>
        </div>
        <div class="flex items-center justify-between px-3.5 py-2 bg-white">
            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                <i class="ti ti-calendar-event text-slate-400"></i> Periode Izin
            </span>
            <div class="text-right tabular-nums">
                <span class="font-bold" style="color: {{ $themeColor1 }};">{{ DateToIndo($izinabsen->dari) }}</span>
                <span class="text-slate-400 mx-1">s/d</span>
                <span class="font-bold" style="color: {{ $themeColor1 }};">{{ DateToIndo($izinabsen->sampai) }}</span>
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $lama }} Hari
                </span>
            </div>
        </div>
        <div class="flex flex-col px-3.5 py-2 bg-white gap-1">
            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                <i class="ti ti-notes text-slate-400"></i> Alasan / Keterangan
            </span>
            <p class="text-slate-800 font-medium bg-slate-50 p-2.5 rounded-lg border border-slate-200/60 mt-0.5 mb-0 whitespace-pre-line leading-relaxed">
                {{ $izinabsen->keterangan }}
            </p>
        </div>
    </div>

    <!-- Catatan Persetujuan (Optional) -->
    <div class="field-group">
        <label for="catatan_approve" class="block text-[11px] font-bold text-slate-700 mb-1">
            Catatan Persetujuan <span class="text-slate-400 font-normal">(Opsional)</span>
        </label>
        <div class="relative">
            <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                <i class="ti ti-message text-sm"></i>
            </div>
            <textarea name="catatan"
                      id="catatan_approve"
                      rows="2"
                      placeholder="Tambahkan catatan jika diperlukan..."
                      class="w-full pl-9 pr-3 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition"></textarea>
        </div>
    </div>

    <!-- Approval Action Buttons -->
    <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-slate-100">
        <button type="submit"
                name="tolak"
                value="tolak"
                id="btnSubmitTolak"
                class="w-full h-[36px] px-4 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-lg shadow-xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-circle-x text-sm"></i>
            <span>Tolak Pengajuan</span>
        </button>
        <button type="submit"
                name="approve"
                value="approve"
                id="btnSubmitApprove"
                style="background-color: {{ $themeColor1 }};"
                class="w-full h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-circle-check text-sm"></i>
            <span>Setujui Izin</span>
        </button>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('#formApproveizin button[type="submit"]').on('click', function() {
            const btn = $(this);
            const isApprove = btn.val() === 'approve';

            if (isApprove) {
                $('#btnSubmitTolak').prop('disabled', true).addClass('opacity-50');
            } else {
                $('#btnSubmitApprove').prop('disabled', true).addClass('opacity-50');
            }
            btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Memproses...</span>
            `);
        });
    });
</script>
