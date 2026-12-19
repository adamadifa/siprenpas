@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('jabatan-akademik.store') }}" id="formcreateJabatanAkademik" method="POST" autocomplete="off">
    @csrf
    <div class="space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="field-group">
                <label for="kode_jabatan" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Kode Jabatan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ti ti-hash text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="kode_jabatan" name="kode_jabatan" maxlength="10"
                        placeholder="Contoh: J01"
                        class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold uppercase text-slate-800 placeholder:text-slate-400 placeholder:font-sans placeholder:normal-case focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
            </div>

            <div class="field-group">
                <label for="urutan" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Urutan Tampil <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ti ti-list-numbers text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="number" id="urutan" name="urutan" min="1" placeholder="1"
                        class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
            </div>
        </div>

        <div class="field-group">
            <label for="nama_jabatan" class="block text-[11px] font-bold text-slate-700 mb-1">
                Nama Jabatan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-award text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="nama_jabatan" name="nama_jabatan"
                    placeholder="Contoh: Kepala Sekolah, Wali Kelas"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>
        </div>

        <div class="pt-1">
            <label for="tampil_di_raport"
                class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 cursor-pointer transition-colors">
                <input type="checkbox" id="tampil_di_raport" name="tampil_di_raport" value="1"
                    class="mt-0.5 w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <div>
                    <span class="block text-xs font-bold text-slate-700">Tampilkan di Raport</span>
                    <span class="block text-[11px] text-slate-500">Jabatan ini akan muncul pada bagian penandatanganan raport siswa.</span>
                </div>
            </label>
        </div>
    </div>

    <div class="pt-3 mt-4 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" data-bs-dismiss="modal"
            class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSubmitJabatanAkademik"
            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formcreateJabatanAkademik");

        function clearErr(el) {
            el.removeClass('border-rose-500');
            el.closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            clearErr(el);
            el.addClass('border-rose-500');
            el.closest('.field-group').append(`<p class="field-error-msg text-[11px] text-rose-500 font-medium mt-1">${msg}</p>`);
        }

        form.find('input').on('input change', function() {
            clearErr($(this));
        });

        $("#kode_jabatan").on('input', function() {
            $(this).val($(this).val().toUpperCase().replace(/[^A-Z0-9_-]/g, ''));
        });

        form.on('submit', function(e) {
            let valid = true;
            const kode = $("#kode_jabatan");
            const nama = $("#nama_jabatan");
            const urutan = $("#urutan");

            if (!kode.val().trim()) {
                setErr(kode, 'Kode jabatan wajib diisi.');
                valid = false;
            }
            if (!nama.val().trim()) {
                setErr(nama, 'Nama jabatan wajib diisi.');
                valid = false;
            }
            if (!urutan.val() || parseInt(urutan.val(), 10) < 1) {
                setErr(urutan, 'Urutan tampil minimal 1.');
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
                return false;
            }

            $("#btnSubmitJabatanAkademik").prop('disabled', true).html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
        });
    });
</script>
