@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('jenissimpanan.store') }}" id="formcreateSimpanan" method="POST" class="space-y-3" novalidate>
    @csrf

    <!-- Kode Simpanan -->
    <div class="field-group">
        <label for="kode_simpanan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kode Simpanan (3 Karakter) <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-barcode text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text"
                   id="kode_simpanan"
                   name="kode_simpanan"
                   maxlength="3"
                   placeholder="Contoh: S01"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-black uppercase font-mono tracking-wider text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal placeholder:normal-case focus:outline-none focus:border-emerald-600 transition-colors">
        </div>
        <p class="text-[10px] text-slate-400 mt-1 mb-0">Format kode tepat 3 karakter (contoh: S01, S02, SPK).</p>
    </div>

    <!-- Nama Jenis Simpanan -->
    <div class="field-group">
        <label for="jenis_simpanan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Jenis Simpanan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-vault text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text"
                   id="jenis_simpanan"
                   name="jenis_simpanan"
                   placeholder="Contoh: Simpanan Pokok / Wajib / Sukarela..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-none focus:border-emerald-600 transition-colors">
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSubmitSimpanan"
            class="h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formcreateSimpanan");

        // Force uppercase on kode_simpanan
        form.find('#kode_simpanan').on('input', function() {
            $(this).val($(this).val().toUpperCase());
        });

        // Validation Rules Map
        const validationRules = {
            'kode_simpanan': { 
                required: true, 
                message: 'Kode Simpanan wajib diisi', 
                minLength: 3, 
                maxLength: 3, 
                lengthMessage: 'Kode Simpanan harus tepat 3 karakter (contoh: S01)' 
            },
            'jenis_simpanan': { 
                required: true, 
                message: 'Nama Jenis Simpanan wajib diisi' 
            }
        };

        function showError(element, message) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20')
               .removeClass('border-slate-200 focus:border-emerald-600');

            $el.closest('.relative').find('i, svg').first().addClass('text-rose-500').removeClass('text-slate-400');

            $container.find('.field-error-msg').remove();
            $container.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>${message}</span>
                </p>
            `);
        }

        function clearError(element) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20')
               .addClass('border-slate-200 focus:border-emerald-600');

            $el.closest('.relative').find('i, svg').first().removeClass('text-rose-500').addClass('text-slate-400');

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

        // Realtime validation trigger
        form.on('input change blur', 'input', function(e) {
            const $this = $(this);
            const hasError = $this.hasClass('border-rose-500');
            const val = ($this.val() || '').toString().trim();
            
            if (e.type === 'blur' || val !== '' || hasError) {
                validateSingleField(this);
            }
        });

        // Form Submit Validation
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

            // Disable button & show spinner
            const submitBtn = form.find('#btnSubmitSimpanan');
            submitBtn.addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Menyimpan...</span>'
            );
            setTimeout(function() {
                submitBtn.prop('disabled', true);
            }, 50);
        });
    });
</script>
