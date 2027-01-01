@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('jobdesk.update', ['kode_jobdesk' => Crypt::encrypt($jobdesk->kode_jobdesk)]) }}" id="formEditJobdesk" method="POST" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    @hasanyrole(['super admin', 'pimpinan pesantren', 'sekretaris'])
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <!-- Unit Kerja -->
            <div class="field-group">
                <label for="kode_unit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Unit Kerja <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i class="ti ti-building text-sm"></i>
                    </div>
                    <select name="kode_unit" id="kode_unit_edit"
                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                        <option value="">-- Pilih Unit Kerja --</option>
                        @foreach ($unit as $d)
                            <option value="{{ $d->kode_unit }}" {{ $jobdesk->kode_unit == $d->kode_unit ? 'selected' : '' }}>
                                {{ strtoupper($d->nama_unit) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <!-- Departemen -->
            <div class="field-group">
                <label for="kode_dept_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Departemen <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i class="ti ti-sitemap text-sm"></i>
                    </div>
                    <select name="kode_dept" id="kode_dept_edit"
                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                        <option value="">-- Pilih Departemen --</option>
                        @foreach ($departemen as $d)
                            <option value="{{ $d->kode_dept }}" {{ $jobdesk->kode_dept == $d->kode_dept ? 'selected' : '' }}>
                                {{ strtoupper($d->nama_dept) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </div>

        <!-- Jabatan -->
        <div class="field-group">
            <label for="kode_jabatan_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jabatan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-briefcase text-sm"></i>
                </div>
                <select name="kode_jabatan" id="kode_jabatan_edit"
                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach ($jabatan as $d)
                        <option value="{{ $d->kode_jabatan }}" {{ $jobdesk->kode_jabatan == $d->kode_jabatan ? 'selected' : '' }}>
                            {{ strtoupper($d->nama_jabatan) }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
    @endhasanyrole

    <!-- Uraian Jobdesk -->
    <div class="field-group">
        <label for="jobdesk_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Uraian Tugas Pokok & Fungsi (Jobdesk) <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-file-text text-sm"></i>
            </div>
            <textarea name="jobdesk"
                      id="jobdesk_edit"
                      rows="4"
                      placeholder="Contoh: Menyusun silabus dan RPP, melaksanakan proses pembelajaran..."
                      class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-y">{{ removeHtmltag($jobdesk->jobdesk) }}</textarea>
        </div>
        <p class="text-[10.5px] text-slate-400 mt-1 mb-0">Tuliskan rincian tugas pokok dan tanggung jawab jabatan di unit terkait.</p>
    </div>

    <!-- Actions Footer -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                data-bs-dismiss="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95">
            Batal
        </button>
        <button type="submit"
                id="btnSimpanEdit"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formEditJobdesk");
        const $dept = $form.find("#kode_dept_edit");
        const $jabatan = $form.find("#kode_jabatan_edit");
        const $jobdesk = $form.find("#jobdesk_edit");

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

        $form.on('input change', 'select, textarea', function() {
            clearErr(this);
        });

        $form.on('submit', function(e) {
            let $firstErr = null;

            if ($dept.length && $dept.is(':visible')) {
                clearErr($dept);
                if (!($dept.val() || '').trim()) {
                    setErr($dept, 'Departemen wajib dipilih.');
                    $firstErr = $firstErr || $dept;
                }
            }
            if ($jabatan.length && $jabatan.is(':visible')) {
                clearErr($jabatan);
                if (!($jabatan.val() || '').trim()) {
                    setErr($jabatan, 'Jabatan wajib dipilih.');
                    $firstErr = $firstErr || $jabatan;
                }
            }

            clearErr($jobdesk);
            if (!($jobdesk.val() || '').trim()) {
                setErr($jobdesk, 'Uraian tugas pokok (jobdesk) wajib diisi.');
                $firstErr = $firstErr || $jobdesk;
            }

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $form.find('#btnSimpanEdit');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Memperbarui...</span>
            `);
        });
    });
</script>
