@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('guru.storeUser', Crypt::encrypt($guru->id)) }}" method="POST" id="formManagePasswordGuru" class="space-y-3.5" novalidate>
    @csrf

    <!-- Info Callout (Solid Surface) -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-xl flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg text-white flex items-center justify-center text-base font-bold shadow-2xs shrink-0"
             style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-key"></i>
        </div>
        <div class="flex-1 min-w-0">
            <h4 class="text-xs font-bold text-slate-900">
                Akses Login Tenaga Pendidik
            </h4>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Pengaturan akun untuk akses Portal Guru, Presensi Mapel, dan Penilaian Rapor Siswa.
            </p>
        </div>
    </div>

    <!-- Nama Guru (Readonly) -->
    <div class="field-group">
        <label class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Tenaga Pendidik
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-user text-base"></i>
            </div>
            <input type="text" class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-100 border border-slate-200 rounded-lg text-slate-700 font-bold cursor-not-allowed" value="{{ $guru->nama_lengkap }}" readonly disabled>
        </div>
    </div>

    <!-- Username / NPP (Readonly) -->
    <div class="field-group">
        <label class="block text-[11px] font-bold text-slate-700 mb-1">
            Username Login (NPP)
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-barcode text-base"></i>
            </div>
            <input type="text" class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-100 border border-slate-200 rounded-lg text-slate-800 font-mono font-bold cursor-not-allowed" value="{{ $guru->npp }}" readonly disabled>
        </div>
    </div>

    <!-- Password Baru -->
    <div class="field-group">
        <label for="password_guru" class="block text-[11px] font-bold text-slate-700 mb-1">
            Password Login Baru
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i class="ti ti-lock text-base"></i>
            </div>
            <input type="password"
                   name="password"
                   id="password_guru"
                   class="w-full h-[36px] pl-9 pr-10 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-semibold placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition"
                   placeholder="Kosongkan jika ingin menggunakan password default (NPP)">
            <button type="button"
                    id="togglePasswordGuru"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition cursor-pointer">
                <i class="ti ti-eye text-base"></i>
            </button>
        </div>
        <div class="mt-2 p-2.5 bg-slate-50 border border-slate-200/80 rounded-lg text-[11px] text-slate-600 flex items-start gap-2">
            <i class="ti ti-bulb text-amber-500 text-sm shrink-0 mt-0.5"></i>
            <span>Jika kolom ini dikosongkan, password akun guru otomatis diset sesuai nomor <strong>NPP ({{ $guru->npp }})</strong>.</span>
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSubmitPasswordGuru"
                class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Password</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formManagePasswordGuru");

        $("#togglePasswordGuru").click(function(e) {
            e.preventDefault();
            const input = $("#password_guru");
            const icon = $(this).find("i");
            if (input.attr("type") === "password") {
                input.attr("type", "text");
                icon.removeClass("ti-eye").addClass("ti-eye-off");
            } else {
                input.attr("type", "password");
                icon.removeClass("ti-eye-off").addClass("ti-eye");
            }
        });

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

        form.find('#password_guru').on('input blur', function() {
            const val = $(this).val();
            if (val && val.length < 6) {
                showError(this, 'Password minimal 6 karakter');
            } else {
                clearError(this);
            }
        });

        form.on('submit', function(e) {
            const passInput = form.find('#password_guru');
            const val = passInput.val();
            if (val && val.length < 6) {
                e.preventDefault();
                showError(passInput, 'Password minimal 6 karakter');
                passInput.focus();
                return false;
            }

            $("#btnSubmitPasswordGuru").prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
