@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $hasLogo = !empty($unit->logo) && Storage::disk('public')->exists($unit->logo);
@endphp

<form action="{{ route('unit.update', Crypt::encrypt($unit->kode_unit)) }}" id="formeditUnit" method="POST" enctype="multipart/form-data" class="space-y-3.5" novalidate>
    @csrf
    @method('PUT')

    <!-- Kode Unit (Readonly) -->
    <div class="field-group">
        <label for="kode_unit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kode Unit (Tidak Dapat Diubah)
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-lock text-base"></i>
            </div>
            <input type="text"
                   id="kode_unit"
                   name="kode_unit"
                   value="{{ $unit->kode_unit }}"
                   readonly
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-black uppercase font-mono tracking-wider text-slate-500 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed">
        </div>
    </div>

    <!-- Nama Unit -->
    <div class="field-group">
        <label for="nama_unit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Lengkap Unit <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-building-community text-base"></i>
            </div>
            <input type="text"
                   id="nama_unit"
                   name="nama_unit"
                   value="{{ $unit->nama_unit }}"
                   placeholder="Contoh: TK Islam Terpadu Al-Amin..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
    </div>

    <!-- Status Tampilan -->
    <div class="field-group">
        <label for="status" class="block text-[11px] font-bold text-slate-700 mb-1">
            Status Unit <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-eye text-base"></i>
            </div>
            <select name="status"
                    id="status"
                    class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                <option value="1" {{ $unit->status == 1 ? 'selected' : '' }}>Show (Tampilkan di Sistem & Menu)</option>
                <option value="0" {{ $unit->status == 0 ? 'selected' : '' }}>Hide (Sembunyikan)</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                <i class="ti ti-chevron-down text-sm"></i>
            </div>
        </div>
    </div>

    <!-- Keterangan -->
    <div class="field-group">
        <label for="keterangan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Keterangan (Opsional)
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute top-2.5 left-3 text-slate-400">
                <i class="ti ti-notes text-base"></i>
            </div>
            <textarea id="keterangan"
                      name="keterangan"
                      rows="2"
                      placeholder="Catatan tambahan mengenai unit ini..."
                      class="w-full min-h-[68px] py-2 pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition resize-none">{{ $unit->keterangan }}</textarea>
        </div>
    </div>

    <!-- Upload Logo Unit -->
    <div class="field-group">
        <label class="block text-[11px] font-bold text-slate-700 mb-1">
            Logo Unit
        </label>
        <div class="relative">
            <label for="logo_edit" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-slate-300 hover:border-[#064e3b] rounded-xl bg-slate-50/70 hover:bg-emerald-50/20 transition cursor-pointer text-center group">
                <div id="uploadPlaceholderEdit" class="{{ $hasLogo ? 'hidden' : '' }} flex flex-col items-center space-y-1">
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-lg transition shadow-2xs">
                        <i class="ti ti-cloud-upload"></i>
                    </div>
                    <div class="text-xs font-bold text-slate-700">Klik untuk ganti logo unit</div>
                    <p class="text-[11px] text-slate-400">Format: PNG, JPG, JPEG, WEBP (Maks. 2MB)</p>
                </div>
                <div id="previewContainerEdit" class="{{ $hasLogo ? '' : 'hidden' }} flex flex-col items-center space-y-2">
                    <img id="previewImgEdit"
                         src="{{ $hasLogo ? asset('storage/' . $unit->logo) : '' }}"
                         alt="Logo {{ $unit->nama_unit }}"
                         class="h-16 w-auto max-w-[120px] object-contain rounded-lg p-1 bg-white border border-slate-200 shadow-2xs">
                    <span class="text-[11px] font-bold text-slate-500">Klik untuk mengganti logo</span>
                </div>
                <input type="file" name="logo" id="logo_edit" class="hidden" accept="image/*">
            </label>
        </div>
        <p class="text-[11px] text-slate-400 font-medium mt-1">Kosongkan isian logo jika tidak ingin mengubah logo saat ini.</p>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSubmitEditUnit"
                class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formeditUnit");

        // Logo Image Preview Handler
        const logoInput = document.getElementById('logo_edit');
        const uploadPlaceholder = document.getElementById('uploadPlaceholderEdit');
        const previewContainer = document.getElementById('previewContainerEdit');
        const previewImg = document.getElementById('previewImgEdit');

        if (logoInput) {
            logoInput.addEventListener('change', function(e) {
                const file = this.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Ukuran Terlalu Besar',
                            text: 'Ukuran logo maksimal 2MB',
                            confirmButtonColor: '#064e3b',
                            customClass: { popup: 'rounded-2xl shadow-2xl' }
                        });
                        this.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewImg.src = event.target.result;
                        uploadPlaceholder.classList.add('hidden');
                        previewContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        const validationRules = {
            'nama_unit': {
                required: true,
                message: 'Nama Unit Pendidikan wajib diisi'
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

            clearError(input);
            return true;
        }

        form.find('input').on('input blur', function() {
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

            const btnSubmit = form.find("#btnSubmitEditUnit");
            btnSubmit.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>Menyimpan...</span>
            `);

            this.submit();
        });
    });
</script>
