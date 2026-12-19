@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('kegiatanibadah.update', ['id' => Crypt::encrypt($kegiatanibadah->id)]) }}" id="formeditKegiatanIbadah" method="POST" class="space-y-3.5" novalidate>
    @csrf
    @method('PUT')

    <!-- Nama Kegiatan Ibadah -->
    <div class="field-group">
        <label for="nama_kegiatan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Kegiatan Ibadah <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-moon-stars text-base"></i>
            </div>
            <input type="text"
                   id="nama_kegiatan"
                   name="nama_kegiatan"
                   value="{{ $kegiatanibadah->nama_kegiatan }}"
                   placeholder="Contoh: Shalat Subuh Berjamaah / Puasa Senin Kamis / Tilawah Al-Qur'an..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
    </div>

    <!-- Kategori Ibadah -->
    <div class="field-group">
        <label for="id_kategori_ibadah" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kategori Ibadah <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-tag text-base"></i>
            </div>
            <select name="id_kategori_ibadah"
                    id="id_kategori_ibadah"
                    class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                <option value="">-- Pilih Kategori Ibadah --</option>
                @foreach ($kategori_ibadah as $item)
                    <option value="{{ $item->id }}" @selected($kegiatanibadah->id_kategori_ibadah == $item->id)>{{ $item->kategori_ibadah }}</option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                <i class="ti ti-chevron-down text-sm"></i>
            </div>
        </div>
        <p class="text-[11px] text-slate-400 font-medium mt-1">Pilih kelompok kategori ibadah yang sesuai.</p>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnUpdateKegiatanIbadah"
                class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formeditKegiatanIbadah");

        const validationRules = {
            'nama_kegiatan': {
                required: true,
                message: 'Nama Kegiatan Ibadah wajib diisi'
            },
            'id_kategori_ibadah': {
                required: true,
                message: 'Silakan pilih Kategori Ibadah terlebih dahulu'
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

            clearError($el);
            return true;
        }

        form.on('input change blur', 'input, select', function(e) {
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

            const submitBtn = form.find('#btnUpdateKegiatanIbadah');
            submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none')
                .html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');
        });
    });
</script>
