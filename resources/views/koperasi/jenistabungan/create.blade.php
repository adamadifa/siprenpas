@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('jenistabungan.store') }}" id="formcreateTabungan" method="POST" class="space-y-3 v2-validate" novalidate>
    @csrf

    <!-- Kode Tabungan -->
    <div class="field-group">
        <label for="kode_tabungan_create" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kode Tabungan (Maks 3 Karakter) <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-barcode text-sm"></i>
            </div>
            <input type="text"
                   name="kode_tabungan"
                   id="kode_tabungan_create"
                   maxlength="3"
                   placeholder="Contoh: 001 atau TB1"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider tabular-nums rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 placeholder:font-normal placeholder:normal-case focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
        </div>
        <div class="flex justify-between items-center text-[10.5px] text-slate-400 mt-1">
            <span>Maksimal 3 karakter (Huruf/Angka), otomatis huruf besar.</span>
        </div>
    </div>

    <!-- Nama Jenis Tabungan -->
    <div class="field-group">
        <label for="jenis_tabungan_create" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Jenis Tabungan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-coin text-sm"></i>
            </div>
            <input type="text"
                   name="jenis_tabungan"
                   id="jenis_tabungan_create"
                   placeholder="Contoh: Tabungan Qurban, Tabungan Umroh"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
        </div>
    </div>

    <!-- Action Footer -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                data-bs-dismiss="modal"
                class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95">
            Batal
        </button>
        <button type="submit"
                id="btnSubmitTabungan"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Data</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formcreateTabungan");
        const $kodeInput = $form.find("#kode_tabungan_create");
        const $namaInput = $form.find("#jenis_tabungan_create");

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

        $kodeInput.on('input', function() {
            this.value = this.value.toUpperCase();
            clearErr(this);
        });

        $namaInput.on('input', function() {
            clearErr(this);
        });

        $form.on('submit', function(e) {
            const kode = $kodeInput.val().trim();
            const nama = $namaInput.val().trim();
            let $firstErr = null;

            clearErr($kodeInput);
            clearErr($namaInput);

            if (!kode) {
                setErr($kodeInput, 'Kode Tabungan wajib diisi.');
                $firstErr = $firstErr || $kodeInput;
            } else if (kode.length > 3) {
                setErr($kodeInput, 'Kode Tabungan maksimal 3 karakter.');
                $firstErr = $firstErr || $kodeInput;
            }

            if (!nama) {
                setErr($namaInput, 'Nama Jenis Tabungan wajib diisi.');
                $firstErr = $firstErr || $namaInput;
            }

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $("#btnSubmitTabungan");
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none');
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
