@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('lk.cetakrekaptagihan') }}" method="POST" target="_blank" id="formRekapTagihan" class="space-y-3.5" novalidate>
    @csrf

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- 1. Unit Sekolah -->
        <div class="field-group">
            <label for="kode_unit_rekap" class="block text-[11px] font-bold text-slate-700 mb-1">
                Unit Sekolah <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-building text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="kode_unit" id="kode_unit_rekap"
                    class="select-kode-unit w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors appearance-none cursor-pointer">
                    <option value="">-- Pilih Unit Sekolah --</option>
                    @foreach ($unit as $d)
                        <option value="{{ $d->kode_unit }}">{{ textUpperCase($d->nama_unit) }}</option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <!-- 2. Tingkat / Jenjang Kelas -->
        <div class="field-group">
            <label for="tingkat_rekap" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tingkat / Jenjang <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-stairs text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="tingkat" id="tingkat_rekap"
                    class="select-tingkat w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors appearance-none cursor-pointer">
                    <option value="">-- Pilih Tingkat --</option>
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
    </div>

    <!-- 3. Tahun Ajaran -->
    <div class="field-group">
        <label for="kode_ta_rekap" class="block text-[11px] font-bold text-slate-700 mb-1">
            Tahun Ajaran <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-calendar-time text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <select name="kode_ta" id="kode_ta_rekap"
                class="w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors appearance-none cursor-pointer">
                <option value="">-- Pilih Tahun Ajaran --</option>
                @foreach ($tahunajaran as $d)
                    <option value="{{ $d->kode_ta }}"
                        @if (Request('kode_ta') == $d->kode_ta) selected @elseif ($tahun_ajaran && $tahun_ajaran->kode_ta == $d->kode_ta) selected @endif>
                        {{ $d->tahun_ajaran }}
                    </option>
                @endforeach
            </select>
            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        </div>
    </div>

    <!-- Info Banner Inside Form -->
    <div class="rounded-lg border border-emerald-200/80 bg-emerald-50/70 px-3 py-2.5 text-xs flex items-start gap-2.5 text-emerald-800">
        <i class="ti ti-info-circle text-sm shrink-0 mt-0.5 text-emerald-700"></i>
        <div class="text-[11px] leading-relaxed">
            <span class="font-bold text-emerald-950">Rekapitulasi Tagihan Lengkap:</span> Laporan ini akan merinci seluruh komponen tagihan biaya santri, potongan/beasiswa, mutasi, dan total saldo tagihan berjalan.
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-12 gap-2.5">
        <div class="sm:col-span-8">
            <button type="submit" name="submitButton" value="1"
                class="w-full h-[36px] inline-flex items-center justify-center gap-2 px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition-all active:scale-95 cursor-pointer"
                style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-printer text-sm"></i>
                <span>Cetak Laporan Tagihan</span>
            </button>
        </div>
        <div class="sm:col-span-4">
            <button type="submit" name="exportButton" value="1"
                class="w-full h-[36px] inline-flex items-center justify-center gap-2 px-4 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold rounded-lg text-xs transition-all active:scale-95 cursor-pointer shadow-2xs">
                <i class="ti ti-file-spreadsheet text-sm text-emerald-600"></i>
                <span>Export Excel</span>
            </button>
        </div>
    </div>
</form>
