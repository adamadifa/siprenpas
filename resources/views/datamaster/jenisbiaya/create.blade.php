@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('jenisbiaya.store') }}" id="formBiaya" method="POST" class="space-y-3.5" novalidate>
    @csrf

    <!-- Kode Jenis Biaya -->
    <div class="field-group">
        <label for="kode_jenis_biaya" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kode Jenis Biaya (3 Karakter) <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-barcode text-base"></i>
            </div>
            <input type="text"
                   id="kode_jenis_biaya"
                   name="kode_jenis_biaya"
                   maxlength="3"
                   placeholder="Contoh: B01"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-black uppercase font-mono tracking-wider text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
        <p class="text-[11px] text-slate-400 font-medium mt-1">Format kode harus tepat 3 karakter huruf/angka unik (contoh: B01, B02, SPP).</p>
    </div>

    <!-- Nama Jenis Biaya -->
    <div class="field-group">
        <label for="jenis_biaya" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Jenis Biaya <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-receipt-2 text-base"></i>
            </div>
            <input type="text"
                   id="jenis_biaya"
                   name="jenis_biaya"
                   placeholder="Contoh: Biaya Pendaftaran / SPP Bulanan..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
    </div>

    <!-- Tampilkan di Landing Page -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
        <div class="flex items-center justify-between">
            <label for="tampilkan_di_landing" class="text-xs font-bold text-slate-800 flex items-center gap-1.5 cursor-pointer">
                <i class="ti ti-browser-check text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Tampilkan di Landing Page (Biaya Masuk)</span>
            </label>
            <label class="switch-toggle">
                <input type="checkbox"
                       id="tampilkan_di_landing"
                       name="tampilkan_di_landing"
                       value="1"
                       checked
                       class="switch-toggle-input">
                <span class="switch-toggle-slider"></span>
            </label>
        </div>
        <p class="text-[11px] text-slate-500 leading-relaxed">
            Jika diaktifkan, komponen biaya ini akan otomatis masuk dalam kalkulasi dan tabel rincian biaya awal pendaftaran di website publik.
        </p>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSubmitBiaya"
                class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Jenis Biaya</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formBiaya");

        // Force uppercase on kode_jenis_biaya
        form.find('#kode_jenis_biaya').on('input', function() {
            $(this).val($(this).val().toUpperCase().replace(/[^A-Z0-9]/g, ''));
        });

        const validationRules = {
            'kode_jenis_biaya': {
                required: true,
                message: 'Kode Biaya wajib diisi',
                minLength: 3,
                maxLength: 3,
                lengthMessage: 'Kode Biaya harus tepat 3 karakter (contoh: B01)'
            },
            'jenis_biaya': {
                required: true,
                message: 'Nama Jenis Biaya wajib diisi'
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

        function validateField(input) {
            const name = $(input).attr('name');
            const val = $(input).val() ? $(input).val().trim() : '';
            const rule = validationRules[name];

            if (!rule) return true;

            if (rule.required && !val) {
                showError(input, rule.message);
                return false;
            }

            if (rule.minLength && val.length < rule.minLength) {
                showError(input, rule.lengthMessage || `Minimal ${rule.minLength} karakter`);
                return false;
            }

            if (rule.maxLength && val.length > rule.maxLength) {
                showError(input, rule.lengthMessage || `Maksimal ${rule.maxLength} karakter`);
                return false;
            }

            clearError(input);
            return true;
        }

        form.find('input[type="text"]').on('input blur', function() {
            validateField(this);
        });

        form.on('submit', function(e) {
            e.preventDefault();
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
                if (firstInvalid) firstInvalid.focus();
                return false;
            }

            const btnSubmit = form.find("#btnSubmitBiaya");
            btnSubmit.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>Menyimpan...</span>
            `);

            this.submit();
        });
    });
</script>
