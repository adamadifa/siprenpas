@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('programkerja.update', ['kode_program_kerja' => Crypt::encrypt($programkerja->kode_program_kerja)]) }}" id="formEditProgramKerja" method="POST" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    <!-- Program Kerja -->
    <div class="field-group">
        <label for="program_kerja_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama / Judul Program Kerja <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-notebook text-sm"></i>
            </div>
            <input type="text"
                   name="program_kerja"
                   id="program_kerja_edit"
                   value="{{ $programkerja->program_kerja }}"
                   placeholder="Contoh: Optimalisasi Kurikulum Bahasa Arab dan Tahfidz"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
        </div>
    </div>

    @if ($user->hasRole(['super admin', 'pimpinan pesantren', 'sekretaris']))
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <!-- Unit Kerja -->
            <div class="field-group">
                <label for="kode_unit_pk_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Unit Kerja <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i class="ti ti-building text-sm"></i>
                    </div>
                    <select name="kode_unit" id="kode_unit_pk_edit"
                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                        <option value="">Semua / Umum</option>
                        @foreach ($unit as $u)
                            <option value="{{ $u->kode_unit }}" {{ ($programkerja->group->kode_unit ?? '') == $u->kode_unit ? 'selected' : '' }}>
                                {{ strtoupper($u->nama_unit) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <!-- Departemen -->
            <div class="field-group">
                <label for="kode_dept_pk_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Departemen <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i class="ti ti-sitemap text-sm"></i>
                    </div>
                    <select name="kode_dept" id="kode_dept_pk_edit"
                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                        <option value="">-- Pilih Departemen --</option>
                        @foreach ($departemen as $d)
                            <option value="{{ $d->kode_dept }}" {{ ($programkerja->group->kode_dept ?? '') == $d->kode_dept ? 'selected' : '' }}>
                                {{ strtoupper($d->nama_dept) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <!-- Jabatan -->
            <div class="field-group">
                <label for="kode_jabatan_pk_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Jabatan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i class="ti ti-briefcase text-sm"></i>
                    </div>
                    <select name="kode_jabatan" id="kode_jabatan_pk_edit"
                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach ($jabatan as $j)
                            <option value="{{ $j->kode_jabatan }}" {{ ($programkerja->group->kode_jabatan ?? '') == $j->kode_jabatan ? 'selected' : '' }}>
                                {{ strtoupper($j->nama_jabatan) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </div>
    @endif

    <!-- Target Pencapaian -->
    <div class="field-group">
        <label for="target_pencapaian_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Target Pencapaian / Output <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-target text-sm"></i>
            </div>
            <textarea name="target_pencapaian"
                      id="target_pencapaian_edit"
                      rows="3"
                      placeholder="Jelaskan target kuantitatif/kualitatif yang diharapkan..."
                      class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-y">{{ $programkerja->target_pencapaian }}</textarea>
        </div>
        <p class="text-[10.5px] text-slate-400 mt-1 mb-0">Uraikan sasaran capaian dan tolok ukur keberhasilan program ini.</p>
    </div>

    <!-- Keterangan -->
    <div class="field-group">
        <label for="keterangan_pk_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Keterangan & Catatan Tambahan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-notes text-sm"></i>
            </div>
            <textarea name="keterangan"
                      id="keterangan_pk_edit"
                      rows="2"
                      placeholder="Catatan pelaksanaan, periode waktu, atau informasi penunjang..."
                      class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-y">{{ $programkerja->keterangan }}</textarea>
        </div>
    </div>

    <!-- Modal Footer Actions -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                data-bs-dismiss="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95">
            Batal
        </button>
        <button type="submit"
                id="btnSimpanPKEdit"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formEditProgramKerja");
        const $unit = $form.find('#kode_unit_pk_edit');
        const $dept = $form.find('#kode_dept_pk_edit');
        const $jabatan = $form.find('#kode_jabatan_pk_edit');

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

        function updateCascades() {
            let kode_unit = $unit.val();
            let kode_dept = $dept.val();
            if (!kode_unit) return;

            $.ajax({
                url: "{{ route('programkerja.get-karyawan-filter-options') }}",
                type: "GET",
                data: { kode_unit: kode_unit, kode_dept: kode_dept },
                success: function(response) {
                    let activeDept = $dept.val();
                    $dept.empty().append('<option value="">-- Pilih Departemen --</option>');
                    response.departments.forEach(function(dept) {
                        let selected = activeDept === dept.kode_dept ? 'selected' : '';
                        $dept.append(`<option value="${dept.kode_dept}" ${selected}>${dept.nama_dept.toUpperCase()}</option>`);
                    });

                    let activeJab = $jabatan.val();
                    $jabatan.empty().append('<option value="">-- Pilih Jabatan --</option>');
                    if (kode_dept) {
                        response.jabatans.forEach(function(jab) {
                            let selected = activeJab === jab.kode_jabatan ? 'selected' : '';
                            $jabatan.append(`<option value="${jab.kode_jabatan}" ${selected}>${jab.nama_jabatan.toUpperCase()}</option>`);
                        });
                    }
                }
            });
        }

        $unit.on('change', function() {
            $dept.val('');
            $jabatan.val('');
            updateCascades();
        });

        $dept.on('change', function() {
            let kode_unit = $unit.val();
            let kode_dept = $(this).val();
            clearErr(this);
            $.ajax({
                url: "{{ route('programkerja.get-karyawan-filter-options') }}",
                type: "GET",
                data: { kode_unit: kode_unit, kode_dept: kode_dept },
                success: function(response) {
                    let activeJab = $jabatan.val();
                    $jabatan.empty().append('<option value="">-- Pilih Jabatan --</option>');
                    response.jabatans.forEach(function(jab) {
                        let selected = activeJab === jab.kode_jabatan ? 'selected' : '';
                        $jabatan.append(`<option value="${jab.kode_jabatan}" ${selected}>${jab.nama_jabatan.toUpperCase()}</option>`);
                    });
                }
            });
        });

        $form.on('input change', 'input, select, textarea', function() {
            clearErr(this);
        });

        $form.on('submit', function(e) {
            let $firstErr = null;
            const checks = [
                { sel: '#program_kerja_edit', msg: 'Nama / Judul program kerja wajib diisi.' },
                { sel: '#kode_dept_pk_edit', msg: 'Departemen wajib dipilih.' },
                { sel: '#kode_jabatan_pk_edit', msg: 'Jabatan wajib dipilih.' },
                { sel: '#target_pencapaian_edit', msg: 'Target pencapaian wajib diisi.' },
                { sel: '#keterangan_pk_edit', msg: 'Keterangan program kerja wajib diisi.' }
            ];

            checks.forEach(function(item) {
                const $el = $form.find(item.sel);
                if ($el.length && $el.is(':visible')) {
                    clearErr($el);
                    if (!($el.val() || '').trim()) {
                        setErr($el, item.msg);
                        if (!$firstErr) $firstErr = $el;
                    }
                }
            });

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $form.find('#btnSimpanPKEdit');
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
