@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('jabatan.store') }}" id="formcreateJabatan" method="POST" class="space-y-3.5" novalidate>
    @csrf

    <!-- Kode Jabatan -->
    <div class="field-group">
        <label for="kode_jabatan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kode Jabatan (3 Karakter) <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-barcode text-base"></i>
            </div>
            <input type="text"
                   id="kode_jabatan"
                   name="kode_jabatan"
                   maxlength="3"
                   placeholder="Contoh: J01"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-black uppercase font-mono tracking-wider text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
        <p class="text-[11px] text-slate-400 font-medium mt-1">Format kode harus tepat 3 karakter huruf/angka unik (contoh: J01, J02, DIR).</p>
    </div>

    <!-- Nama Jabatan -->
    <div class="field-group">
        <label for="nama_jabatan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Lengkap Jabatan <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-briefcase text-base"></i>
            </div>
            <input type="text"
                   id="nama_jabatan"
                   name="nama_jabatan"
                   placeholder="Contoh: Kepala Sekolah / Guru / Staf Administrasi..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSubmitJabatan"
                class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Jabatan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formcreateJabatan");

        // Force uppercase on kode_jabatan
        form.find('#kode_jabatan').on('input', function() {
            $(this).val($(this).val().toUpperCase());
        });

        const validationRules = {
            'kode_jabatan': {
                required: true,
                message: 'Kode Jabatan wajib diisi',
                minLength: 3,
                maxLength: 3,
                lengthMessage: 'Kode Jabatan harus tepat 3 karakter (contoh: J01)'
            },
            'nama_jabatan': {
                required: true,
                message: 'Nama Jabatan wajib diisi'
            }
        };

        function showError(element, message) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.addClass('border-rose-500 ring-1 ring-rose-500 bg-rose-50/20')
               .removeClass('border-slate-200 focus:ring-emerald-900/20 focus:border-emerald-900');

            $el.siblings('.pointer-events-none').find('i').addClass('text-rose-500').removeClass('text-slate-400');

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

            $el.siblings('.pointer-events-none').find('i').removeClass('text-rose-500').addClass('text-slate-400');

            $container.find('.field-error-msg').remove();
        }

        function validateSingleField(el) {
            const $el = $(el);
            const name = $el.attr('name') || $el.attr('id');
            const val = ($el.val() || '').toString().trim();

            const rule = validationRules[name];
            if (!rule) {
                clearError($el);
                return true;
            }

            if (rule.required && !val) {
                showError($el, rule.message);
                return false;
            }

            if (rule.minLength && val.length < rule.minLength) {
                showError($el, rule.lengthMessage || `Minimal ${rule.minLength} karakter`);
                return false;
            }

            if (rule.maxLength && val.length > rule.maxLength) {
                showError($el, rule.lengthMessage || `Maksimal ${rule.maxLength} karakter`);
                return false;
            }

            clearError($el);
            return true;
        }

        form.on('input change blur', 'input', function(e) {
            const $this = $(this);
            const hasError = $this.hasClass('border-rose-500');
            const val = ($this.val() || '').toString().trim();

            if (e.type === 'blur' || val !== '' || hasError) {
                validateSingleField(this);
            }
        });

        form.on('submit', function(e) {
            let isValid = true;
            let firstInvalidEl = null;

            Object.keys(validationRules).forEach(function(fieldName) {
                const $el = form.find(`[name="${fieldName}"]`);
                if ($el.length > 0 && $el.is(':visible')) {
                    const valid = validateSingleField($el);
                    if (!valid) {
                        isValid = false;
                        if (!firstInvalidEl) {
                            firstInvalidEl = $el;
                        }
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
                if (firstInvalidEl) {
                    firstInvalidEl.focus();
                }
                return false;
            }

            const submitBtn = form.find('#btnSubmitJabatan');
            submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none')
                .html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');
        });
    });
</script>
