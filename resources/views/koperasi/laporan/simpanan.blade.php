@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<form action="{{ route('laporankoperasi.cetaksimpanan') }}" method="POST" target="_blank" id="formLaporanSimpanan" class="space-y-2.5 v2-validate" novalidate>
    @csrf

    {{-- Tipe Laporan --}}
    <div class="grid grid-cols-2 gap-2">
        <label class="flex items-center gap-2 h-[36px] px-3 rounded-lg border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-100/70 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
            <input type="radio" name="tipe_laporan" value="transaksi" class="accent-emerald-600 radio-tipe-koperasi"
                   data-show="#simpanan_wrap_tanggal" data-hide="#simpanan_wrap_tahun" checked>
            <span class="text-xs font-semibold text-slate-700">Transaksi (Tanggal)</span>
        </label>
        <label class="flex items-center gap-2 h-[36px] px-3 rounded-lg border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-100/70 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
            <input type="radio" name="tipe_laporan" value="tahunan" class="accent-emerald-600 radio-tipe-koperasi"
                   data-show="#simpanan_wrap_tahun" data-hide="#simpanan_wrap_tanggal">
            <span class="text-xs font-semibold text-slate-700">Rekap Tahunan</span>
        </label>
    </div>

    <div class="border-t border-dashed border-slate-200 my-1"></div>

    {{-- Jenis Simpanan --}}
    <div class="field-group">
        <div class="relative">
            <i class="ti ti-database text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <select name="kode_simpanan" id="kode_simpanan" aria-label="Jenis Simpanan"
                    class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                <option value="">Semua Jenis Simpanan</option>
                @foreach ($jenis_simpanan as $d)
                    <option value="{{ $d->kode_simpanan }}">{{ textUpperCase($d->jenis_simpanan) }}</option>
                @endforeach
            </select>
            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        </div>
    </div>

    {{-- Anggota --}}
    <div class="field-group">
        <div class="relative">
            <i class="ti ti-user text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <select name="no_anggota" id="no_anggota" aria-label="Anggota"
                    class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                <option value="">Semua Anggota</option>
                @foreach ($anggota as $d)
                    <option value="{{ $d->no_anggota }}">{{ textUpperCase($d->nama_lengkap) }}</option>
                @endforeach
            </select>
            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        </div>
    </div>

    <div class="border-t border-dashed border-slate-200 my-1"></div>

    {{-- Periode Tanggal --}}
    <div id="simpanan_wrap_tanggal" class="space-y-2.5">
        <div class="field-group">
            <div class="relative flex items-center">
                <i class="ti ti-calendar-time text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                <span class="absolute left-9 text-[11px] font-bold text-slate-400 pointer-events-none z-10">Dari:</span>
                <input type="text" name="dari" value="{{ date('Y-m-01') }}" required data-label="Dari Tanggal" aria-label="Dari Tanggal" placeholder="Pilih Tanggal Mulai"
                       class="flatpickr-date w-full h-[38px] pl-20 pr-3 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all tabular-nums cursor-pointer">
            </div>
        </div>

        <div class="field-group">
            <div class="relative flex items-center">
                <i class="ti ti-calendar-time text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                <span class="absolute left-9 text-[11px] font-bold text-slate-400 pointer-events-none z-10">Sampai:</span>
                <input type="text" name="sampai" value="{{ date('Y-m-t') }}" required data-label="Sampai Tanggal" aria-label="Sampai Tanggal" placeholder="Pilih Tanggal Selesai"
                       class="flatpickr-date w-full h-[38px] pl-24 pr-3 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all tabular-nums cursor-pointer">
            </div>
        </div>
    </div>

    {{-- Periode Tahun (Rekap Tahunan) --}}
    <div id="simpanan_wrap_tahun" class="hidden space-y-2.5">
        <div class="field-group">
            <div class="relative">
                <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="tahun" disabled required data-label="Tahun" aria-label="Tahun"
                        class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg appearance-none cursor-pointer tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    <option value="">Pilih Tahun *</option>
                    @for ($t = ($start_year ?? 2020); $t <= date('Y'); $t++)
                        <option value="{{ $t }}" {{ $t == date('Y') ? 'selected' : '' }}>Tahun {{ $t }}</option>
                    @endfor
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2.5">
        <button type="submit" name="submitButton" value="1"
                class="w-full sm:flex-1 h-[38px] px-4 rounded-lg text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs hover:opacity-90 transition-all cursor-pointer"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-printer text-sm"></i>
            <span>Cetak Laporan Simpanan</span>
        </button>
        <button type="submit" name="exportButton" value="1"
                class="w-full sm:w-auto sm:min-w-[160px] h-[38px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs transition-all cursor-pointer"
                title="Export Excel">
            <i class="ti ti-file-spreadsheet text-sm"></i>
            <span>Export Excel</span>
        </button>
    </div>
</form>
