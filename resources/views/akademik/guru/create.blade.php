@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<style>
    /* Scoped Select2 Theme */
    .select2-emerald-wrapper {
        position: relative;
        width: 100%;
    }
    .select2-emerald-wrapper .select2-container {
        width: 100% !important;
    }
    .select2-emerald-wrapper .select2-container--default .select2-selection--single {
        height: 36px !important;
        padding-left: 36px !important;
        padding-right: 32px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.5rem !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        transition: all 0.15s ease-in-out !important;
    }
    .select2-emerald-wrapper .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding-left: 0 !important;
        line-height: normal !important;
    }
    .select2-emerald-wrapper .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94a3b8 !important;
        font-weight: 500 !important;
    }
    .select2-emerald-wrapper .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 34px !important;
        right: 10px !important;
        top: 1px !important;
    }
    .select2-emerald-wrapper .select2-container--default.select2-container--open .select2-selection--single,
    .select2-emerald-wrapper .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: {{ $themeColor1 }} !important;
        outline: 0 !important;
        box-shadow: 0 0 0 2px rgba(6, 78, 59, 0.18) !important;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.5rem !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
        overflow: hidden !important;
        z-index: 999999 !important;
        background-color: #ffffff !important;
    }
    .select2-container--default .select2-search--dropdown {
        padding: 8px !important;
        background-color: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.5rem !important;
        padding: 6px 10px !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        outline: none !important;
        background-color: #ffffff !important;
    }
    .select2-container--default .select2-results__option {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 7px 12px !important;
        color: #334155 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: {{ $themeColor1 }} !important;
        color: #ffffff !important;
    }
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #ecfdf5 !important;
        color: {{ $themeColor1 }} !important;
        font-weight: 700 !important;
    }
</style>

<form action="{{ route('guru.store') }}" method="POST" id="formcreateGuru" enctype="multipart/form-data" class="space-y-3.5" novalidate>
    @csrf

    <!-- Info Callout -->
    <div class="p-3 bg-emerald-50/70 border border-emerald-200/80 rounded-xl flex items-start gap-2.5 text-xs text-emerald-900">
        <i class="ti ti-info-circle text-base shrink-0 mt-0.5" style="color: {{ $themeColor1 }};"></i>
        <div>
            <strong class="font-bold">Penugasan Tenaga Pendidik:</strong>
            <p class="text-[11px] text-emerald-800/90 mt-0.5">Pilih pegawai aktif dari master karyawan untuk ditugaskan sebagai tenaga pendidik di unit akademik.</p>
        </div>
    </div>

    <!-- Pilih Pegawai (Karyawan) with Select2 -->
    <div class="field-group">
        <label for="npp" class="block text-[11px] font-bold text-slate-700 mb-1">
            Pilih Pegawai (Karyawan) <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative select2-emerald-wrapper">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 z-10 text-slate-400">
                <i class="ti ti-user text-base"></i>
            </div>
            <select name="npp" class="select2Karyawan w-full" id="npp" style="width: 100%;">
                <option value="">-- Cari & Pilih Pegawai (Nama / NPP) --</option>
                @foreach ($karyawan as $d)
                    <option value="{{ $d->npp }}" data-unit="{{ $d->kode_unit }}">{{ $d->nama_lengkap }} (NPP: {{ $d->npp }})</option>
                @endforeach
            </select>
        </div>
        <p class="text-[11px] text-slate-400 font-medium mt-1">Ketik nama atau NPP untuk mencari pegawai yang belum terdaftar sebagai guru.</p>
    </div>

    <!-- Grid: Unit Homebase & Jabatan Akademik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- Unit Homebase (RDM) -->
        <div class="field-group">
            <label for="kode_unit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Unit Homebase (RDM) <span class="text-rose-500 font-bold">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="ti ti-building text-base"></i>
                </div>
                <select name="kode_unit" id="kode_unit" class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">-- Pilih Unit --</option>
                    @foreach ($unit as $u)
                        <option value="{{ $u->kode_unit }}">{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                    <i class="ti ti-chevron-down text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Jabatan Akademik -->
        <div class="field-group">
            <label for="kode_jabatan" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jabatan Akademik <span class="text-rose-500 font-bold">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="ti ti-award text-base"></i>
                </div>
                <select name="kode_jabatan" id="kode_jabatan" class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach ($jabatan as $j)
                        <option value="{{ $j->kode_jabatan }}">{{ $j->nama_jabatan }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                    <i class="ti ti-chevron-down text-sm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- NIP / NUPTK / PegID -->
    <div class="field-group">
        <label for="nomor_kemenag_dinas" class="block text-[11px] font-bold text-slate-700 mb-1">
            NIP / NUPTK / PegID (Kemenag / Dinas)
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-id text-base"></i>
            </div>
            <input type="text"
                   name="nomor_kemenag_dinas"
                   id="nomor_kemenag_dinas"
                   placeholder="Contoh: 198501012010011001 / 1234567890"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
        <p class="text-[11px] text-slate-400 font-medium mt-1">Nomor identitas resmi untuk integrasi rapor siswa dan administrasi dinas/kemenag.</p>
    </div>

    <!-- Upload Tanda Tangan (Scan Digital) -->
    <div class="field-group">
        <label class="block text-[11px] font-bold text-slate-700 mb-1">
            Scan Tanda Tangan Digital (TTD)
        </label>
        <div class="border-2 border-dashed border-slate-300 hover:border-[#064e3b] rounded-xl p-3.5 text-center bg-slate-50/50 transition cursor-pointer group" onclick="$('#file_ttd_create').click()">
            <div class="flex flex-col items-center justify-center">
                <i class="ti ti-file-certificate text-2xl mb-1 group-hover:scale-105 transition-transform" style="color: {{ $themeColor1 }};"></i>
                <p class="text-xs font-bold text-slate-700" id="ttd_filename_create">Klik untuk memilih file gambar TTD</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Format: PNG / JPG / JPEG (Maks. 2MB). Disarankan background transparan.</p>
            </div>
            <input type="file"
                   name="file_ttd"
                   id="file_ttd_create"
                   class="hidden"
                   accept="image/png, image/jpeg, image/jpg"
                   onchange="previewCreateTTD(this)">
        </div>
        <div id="preview_ttd_container_create" class="hidden mt-2 p-2.5 bg-white border border-slate-200 rounded-xl flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <img id="preview_ttd_img_create" src="" alt="Preview TTD" class="h-10 object-contain border border-slate-200 rounded-lg p-1 bg-slate-50">
                <div>
                    <span class="text-xs font-bold text-slate-800 block" id="preview_ttd_name_create">ttd.png</span>
                    <span class="text-[10px] text-emerald-700 font-medium">File siap diupload</span>
                </div>
            </div>
            <button type="button" class="px-2.5 py-1 text-rose-600 hover:bg-rose-50 rounded-lg text-xs font-bold transition flex items-center gap-1" onclick="removeCreateTTD()">
                <i class="ti ti-trash"></i> <span>Hapus</span>
            </button>
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSubmitCreateGuru"
                class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Data Guru</span>
        </button>
    </div>
</form>

<script>
    function previewCreateTTD(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_ttd_img_create').attr('src', e.target.result);
                $('#preview_ttd_name_create').text(file.name);
                $('#preview_ttd_container_create').removeClass('hidden');
                $('#ttd_filename_create').text(file.name);
            }
            reader.readAsDataURL(file);
        }
    }

    function removeCreateTTD() {
        $('#file_ttd_create').val('');
        $('#preview_ttd_container_create').addClass('hidden');
        $('#ttd_filename_create').text('Klik untuk memilih file gambar TTD');
    }

    $(function() {
        const form = $("#formcreateGuru");

        function initSelect2() {
            const selectKaryawan = form.find('#npp');
            if (selectKaryawan.length && typeof $.fn.select2 !== 'undefined') {
                if (selectKaryawan.hasClass('select2-hidden-accessible')) {
                    selectKaryawan.select2('destroy');
                }
                selectKaryawan.select2({
                    placeholder: '-- Cari & Pilih Pegawai (Nama / NPP) --',
                    dropdownParent: $('#mdlCreateGuru'),
                    allowClear: true,
                    width: '100%'
                });
            }
        }

        initSelect2();
        setTimeout(initSelect2, 100);

        $('#npp').on('change', function() {
            clearError(this);
            const selectedUnit = $(this).find(':selected').data('unit');
            if (selectedUnit) {
                $('#kode_unit').val(selectedUnit);
                clearError($('#kode_unit'));
            }
        });

        const validationRules = {
            'npp': {
                required: true,
                message: 'Silakan pilih pegawai (karyawan) terlebih dahulu'
            },
            'kode_unit': {
                required: true,
                message: 'Unit Homebase wajib dipilih'
            },
            'kode_jabatan': {
                required: true,
                message: 'Jabatan Akademik wajib dipilih'
            }
        };

        function showError(element, message) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.addClass('border-rose-500 ring-1 ring-rose-500 bg-rose-50/20')
               .removeClass('border-slate-200 focus:ring-emerald-900/20 focus:border-emerald-900');

            if ($el.hasClass('select2-hidden-accessible')) {
                $el.next('.select2-container').find('.select2-selection').addClass('!border-rose-500 !ring-1 !ring-rose-500 !bg-rose-50/20');
            }

            $container.find('.pointer-events-none i').addClass('text-rose-500').removeClass('text-slate-400');

            $container.find('.field-error-msg').remove();
            $container.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <i class="ti ti-alert-circle text-xs shrink-0"></i>
                    <span>${message}</span>
                </p>
            `);
        }

        function clearError(element) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.removeClass('border-rose-500 ring-1 ring-rose-500 bg-rose-50/20')
               .addClass('border-slate-200 focus:ring-emerald-900/20 focus:border-emerald-900');

            if ($el.hasClass('select2-hidden-accessible')) {
                $el.next('.select2-container').find('.select2-selection').removeClass('!border-rose-500 !ring-1 !ring-rose-500 !bg-rose-50/20');
            }

            $container.find('.pointer-events-none i').removeClass('text-rose-500').addClass('text-slate-400');
            $container.find('.field-error-msg').remove();
        }

        function validateField(input) {
            const name = $(input).attr('name');
            const val = $(input).val() ? $(input).val().trim() : '';
            const rule = validationRules[name];

            if (!rule) return true;

            if (rule.required && !val) {
                showError(input, rule.message);
                return false;
            }

            clearError(input);
            return true;
        }

        form.find('select, input[type="text"]').on('change input blur', function() {
            validateField(this);
        });

        form.on('submit', function(e) {
            let isValid = true;
            let firstInvalid = null;

            $.each(validationRules, function(fieldName, rule) {
                const input = form.find(`[name="${fieldName}"]`);
                if (input.length && !validateField(input[0])) {
                    isValid = false;
                    if (!firstInvalid) firstInvalid = input;
                }
            });

            if (!isValid) {
                e.preventDefault();
                if (firstInvalid) {
                    if (firstInvalid.hasClass('select2-hidden-accessible')) {
                        firstInvalid.select2('open');
                    } else {
                        firstInvalid.focus();
                    }
                }
                return false;
            }

            $("#btnSubmitCreateGuru").prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
