@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-3">
    <!-- Employee Info Box -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-9 h-9 rounded-lg text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs"
                 style="background-color: {{ $themeColor1 }};">
                {{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <div class="font-bold text-slate-900 text-xs sm:text-sm truncate">{{ $karyawan->nama_lengkap }}</div>
                <div class="text-[11px] text-slate-500 flex items-center gap-1.5 mt-0.5 tabular-nums">
                    <span class="font-semibold text-slate-700">NPP: {{ $karyawan->npp }}</span>
                    <span>&bull;</span>
                    <span>{{ DateToIndo($tanggal) }}</span>
                </div>
            </div>
        </div>
        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold text-white shrink-0"
              style="background-color: {{ $themeColor1 }};">
            Koreksi Presensi
        </span>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('presensi.update') }}" method="POST" id="formEditPresensi" class="space-y-3 v2-validate" novalidate>
        @csrf
        <input type="hidden" value="{{ Crypt::encrypt($karyawan->npp) }}" name="npp">
        <input type="hidden" value="{{ $tanggal }}" name="tanggal">

        <!-- Status Kehadiran -->
        <div class="field-group">
            <label for="status_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Status Kehadiran <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-circle-check text-sm"></i>
                </div>
                <select name="status" id="status_edit"
                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    <option value="">-- Pilih Status --</option>
                    <option value="h" {{ $presensi != null && $presensi->status == 'h' ? 'selected' : '' }}>Hadir</option>
                    <option value="i" {{ $presensi != null && $presensi->status == 'i' ? 'selected' : '' }}>Izin</option>
                    <option value="s" {{ $presensi != null && $presensi->status == 's' ? 'selected' : '' }}>Sakit</option>
                    <option value="c" {{ $presensi != null && $presensi->status == 'c' ? 'selected' : '' }}>Cuti</option>
                    <option value="a" {{ $presensi != null && $presensi->status == 'a' ? 'selected' : '' }}>Alpha</option>
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <!-- Jam Kerja -->
        <div class="field-group">
            <label for="kode_jam_kerja_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jadwal Jam Kerja <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-clock text-sm"></i>
                </div>
                <select name="kode_jam_kerja" id="kode_jam_kerja_edit"
                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    <option value="">-- Pilih Jam Kerja --</option>
                    @foreach ($jam_kerja as $d)
                        <option value="{{ $d->kode_jam_kerja }}"
                            {{ $presensi != null && $presensi->kode_jam_kerja == $d->kode_jam_kerja ? 'selected' : '' }}>
                            {{ $d->kode_jam_kerja }} - {{ $d->nama_jam_kerja }} ({{ substr($d->jam_masuk, 0, 5) }} - {{ substr($d->jam_pulang, 0, 5) }})
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <!-- Jam Masuk & Jam Pulang -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div class="field-group">
                <label for="jam_in_edit" class="block text-[11px] font-bold text-slate-700 mb-1">Jam Masuk (IN)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-login-2 text-sm"></i>
                    </div>
                    <input type="text"
                           name="jam_in"
                           id="jam_in_edit"
                           value="{{ $presensi != null ? $presensi->jam_in : '' }}"
                           class="w-full h-[36px] pl-9 pr-3 text-xs font-bold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition"
                           placeholder="YYYY-MM-DD HH:mm">
                </div>
            </div>

            <div class="field-group">
                <label for="jam_out_edit" class="block text-[11px] font-bold text-slate-700 mb-1">Jam Pulang (OUT)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-logout-2 text-sm"></i>
                    </div>
                    <input type="text"
                           name="jam_out"
                           id="jam_out_edit"
                           value="{{ $presensi != null ? $presensi->jam_out : '' }}"
                           class="w-full h-[36px] pl-9 pr-3 text-xs font-bold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition"
                           placeholder="YYYY-MM-DD HH:mm">
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
            <button type="button"
                    class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95"
                    data-bs-dismiss="modal">
                Batal
            </button>
            <button type="submit"
                    id="btnSimpan"
                    style="background-color: {{ $themeColor1 }};"
                    class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
                <i class="ti ti-device-floppy text-sm"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>

<script>
    $(function() {
        const $form = $("#formEditPresensi");
        const $status = $form.find("#status_edit");
        const $jamKerja = $form.find("#kode_jam_kerja_edit");
        const $jamInOut = $form.find("#jam_in_edit, #jam_out_edit");

        $jamInOut.mask("0000-00-00 00:00");
        $jamInOut.flatpickr({
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            time_24hr: true,
            allowInput: true,
        });

        function clearErr(el) {
            $(el).removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('div').first().removeClass('text-rose-500').addClass('text-slate-400');
            $(el).closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            $(el).addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('div').first().removeClass('text-slate-400').addClass('text-rose-500');
            const $g = $(el).closest('.field-group');
            $g.find('.field-error-msg').remove();
            $g.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>${msg}</span>
                </p>
            `);
        }

        function toggleInputs() {
            let val = $status.val();
            if (val !== 'h') {
                $jamInOut.prop('disabled', true).addClass('bg-slate-100 cursor-not-allowed');
            } else {
                $jamInOut.prop('disabled', false).removeClass('bg-slate-100 cursor-not-allowed');
            }
        }

        toggleInputs();
        $status.on('change', function() {
            toggleInputs();
            clearErr(this);
        });
        $jamKerja.on('change', function() {
            clearErr(this);
        });

        $form.on('submit', function(e) {
            let $firstErr = null;
            clearErr($status);
            clearErr($jamKerja);

            if (!$status.val()) {
                setErr($status, 'Status kehadiran wajib dipilih.');
                $firstErr = $firstErr || $status;
            }
            if (!$jamKerja.val()) {
                setErr($jamKerja, 'Jadwal jam kerja wajib dipilih.');
                $firstErr = $firstErr || $jamKerja;
            }

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $form.find("#btnSimpan");
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
