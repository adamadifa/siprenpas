@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('realisasikegiatan.update', ['id' => Crypt::encrypt($realisasikegiatan->id)]) }}" id="formEditerealisasikegiatan" method="POST" enctype="multipart/form-data" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    <!-- Tanggal & Nama Kegiatan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
        <div class="field-group sm:col-span-1">
            <label for="tanggal_realisasi_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tanggal <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-calendar text-sm"></i>
                </div>
                <input type="text"
                       name="tanggal"
                       id="tanggal_realisasi_edit"
                       value="{{ date('Y-m-d', strtotime($realisasikegiatan->tanggal)) }}"
                       readonly
                       placeholder="Pilih Tanggal"
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
            </div>
        </div>

        <div class="field-group sm:col-span-2">
            <label for="nama_kegiatan_real_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Nama Realisasi Kegiatan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-activity text-sm"></i>
                </div>
                <input type="text"
                       name="nama_kegiatan"
                       id="nama_kegiatan_real_edit"
                       value="{{ $realisasikegiatan->nama_kegiatan }}"
                       placeholder="Contoh: Pembinaan Karakter Santri Asrama dan Tahsin"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
            </div>
        </div>
    </div>

    @if ($user->hasRole('super admin'))
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div class="field-group">
                <label for="kode_dept_real_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Departemen <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i class="ti ti-sitemap text-sm"></i>
                    </div>
                    <select name="kode_dept" id="kode_dept_real_edit"
                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                        <option value="">-- Pilih Departemen --</option>
                        @foreach ($departemen as $d)
                            <option value="{{ $d->kode_dept }}" {{ $realisasikegiatan->kode_dept == $d->kode_dept ? 'selected' : '' }}>
                                {{ strtoupper($d->nama_dept) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <div class="field-group">
                <label for="kode_jabatan_real_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Jabatan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i class="ti ti-briefcase text-sm"></i>
                    </div>
                    <select name="kode_jabatan" id="kode_jabatan_real_edit"
                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach ($jabatan as $j)
                            <option value="{{ $j->kode_jabatan }}" {{ $realisasikegiatan->kode_jabatan == $j->kode_jabatan ? 'selected' : '' }}>
                                {{ strtoupper($j->nama_jabatan) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        <div class="field-group">
            <label for="kode_jobdesk_real_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Terkait Jobdesk <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i class="ti ti-list-check text-sm"></i>
                </div>
                <select name="kode_jobdesk" id="kode_jobdesk_real_edit"
                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    <option value="">-- Pilih Jobdesk Terkait --</option>
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="kode_program_kerja_real_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Terkait Program Kerja <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i class="ti ti-notebook text-sm"></i>
                </div>
                <select name="kode_program_kerja" id="kode_program_kerja_real_edit"
                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    <option value="">-- Pilih Program Kerja Terkait --</option>
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
    </div>

    <!-- Uraian Realisasi -->
    <div class="field-group">
        <label for="uraian_kegiatan_real_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Uraian Realisasi & Hasil Capaian <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-notes text-sm"></i>
            </div>
            <textarea name="uraian_kegiatan"
                      id="uraian_kegiatan_real_edit"
                      rows="3"
                      placeholder="Jelaskan pelaksanaan kegiatan, hasil yang dicapai, kendala, atau tindak lanjut..."
                      class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-y">{{ $realisasikegiatan->uraian_kegiatan }}</textarea>
        </div>
    </div>

    <!-- Upload Foto Bukti Kegiatan -->
    <div class="field-group">
        <div class="flex items-center justify-between mb-1">
            <label for="foto_real_edit" class="block text-[11px] font-bold text-slate-700">
                Foto Dokumentasi / Bukti Kegiatan <span class="text-slate-400 font-normal">(Opsional, Maks 1MB)</span>
            </label>
            @if(!empty($realisasikegiatan->foto))
                <span class="text-[10.5px] font-semibold truncate max-w-[180px]" style="color: {{ $themeColor1 }};" title="{{ $realisasikegiatan->foto }}">
                    Saat ini: {{ $realisasikegiatan->foto }}
                </span>
            @endif
        </div>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-camera text-sm"></i>
            </div>
            <input type="file"
                   name="foto"
                   id="foto_real_edit"
                   accept="image/jpeg,image/png,image/jpg"
                   class="w-full h-[36px] pl-9 pr-3 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-lg file:mr-2.5 file:py-0.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 focus:outline-hidden transition cursor-pointer">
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
                id="btnSimpanRealEdit"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formEditerealisasikegiatan");
        const $dept = $form.find('#kode_dept_real_edit');
        const $jabatan = $form.find('#kode_jabatan_real_edit');
        let preJobdesk = "{{ $realisasikegiatan->kode_jobdesk }}";
        let preProgker = "{{ $realisasikegiatan->kode_program_kerja }}";

        $form.find("#tanggal_realisasi_edit").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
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

        function getJobdesk() {
            $.ajax({
                url: "{{ route('jobdesk.getjobdesk') }}",
                type: "GET",
                data: { kode_jabatan: $jabatan.val(), kode_dept: $dept.val() },
                cache: false,
                success: function(response) {
                    let select = $form.find("#kode_jobdesk_real_edit");
                    select.empty().append('<option value="">-- Pilih Jobdesk Terkait --</option>');
                    for (let i = 0; i < response.length; i++) {
                        let selected = preJobdesk == response[i].kode_jobdesk ? 'selected' : '';
                        select.append('<option value="' + response[i].kode_jobdesk + '" ' + selected + '>' + response[i].jobdesk + '</option>');
                    }
                }
            });
        }

        function getProgramkerja() {
            $.ajax({
                url: "{{ route('programkerja.getprogramkerja') }}",
                type: "GET",
                data: { kode_jabatan: $jabatan.val(), kode_dept: $dept.val() },
                cache: false,
                success: function(response) {
                    let select = $form.find("#kode_program_kerja_real_edit");
                    select.empty().append('<option value="">-- Pilih Program Kerja Terkait --</option>');
                    for (let i = 0; i < response.length; i++) {
                        let selected = preProgker == response[i].kode_program_kerja ? 'selected' : '';
                        select.append('<option value="' + response[i].kode_program_kerja + '" ' + selected + '>' + response[i].program_kerja + '</option>');
                    }
                }
            });
        }

        $jabatan.add($dept).on('change', function() {
            getJobdesk();
            getProgramkerja();
        });

        getJobdesk();
        getProgramkerja();

        $form.on('input change', 'input, select, textarea', function() {
            clearErr(this);
        });

        $form.on('submit', function(e) {
            let $firstErr = null;
            const checks = [
                { sel: '#tanggal_realisasi_edit', msg: 'Tanggal realisasi wajib diisi.' },
                { sel: '#nama_kegiatan_real_edit', msg: 'Nama realisasi kegiatan wajib diisi.' },
                { sel: '#kode_dept_real_edit', msg: 'Departemen wajib dipilih.' },
                { sel: '#kode_jabatan_real_edit', msg: 'Jabatan wajib dipilih.' },
                { sel: '#uraian_kegiatan_real_edit', msg: 'Uraian hasil realisasi wajib diisi.' }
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

            const fileInput = $form.find('#foto_real_edit')[0];
            clearErr(fileInput);
            if (fileInput && fileInput.files && fileInput.files[0]) {
                if (fileInput.files[0].size > 1048576) {
                    setErr(fileInput, 'Ukuran foto maksimal 1MB.');
                    if (!$firstErr) $firstErr = $(fileInput);
                }
            }

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $form.find('#btnSimpanRealEdit');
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
