<form action="{{ route('asalsekolah.store') }}" aria-autocomplete="false" id="formAsalSekolah" method="POST" class="space-y-3" novalidate>
    @csrf

    <!-- Nama Sekolah -->
    <div class="field-group">
        <label for="nama_sekolah" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Sekolah <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400 z-10">
                <i class="ti ti-building-skyscraper text-sm"></i>
            </div>
            <input type="text"
                   id="nama_sekolah"
                   name="nama_sekolah"
                   placeholder="Contoh: SD Negeri 1 Cirebon..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
    </div>

    <!-- Status Sekolah -->
    <div class="field-group">
        <label for="status_sekolah" class="block text-[11px] font-bold text-slate-700 mb-1">
            Status Sekolah <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400 z-10">
                <i class="ti ti-tag text-sm"></i>
            </div>
            <select name="status_sekolah"
                    id="status_sekolah"
                    class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                <option value="">-- Pilih Status Sekolah --</option>
                <option value="S">Swasta</option>
                <option value="N">Negeri</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400">
                <i class="ti ti-chevron-down text-xs"></i>
            </div>
        </div>
    </div>

    <!-- Kabupaten / Kota -->
    <div class="field-group">
        <label for="kota" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kabupaten / Kota <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400 z-10">
                <i class="ti ti-map-pin text-sm"></i>
            </div>
            <input type="text"
                   id="kota"
                   name="kota"
                   placeholder="Contoh: Kab. Cirebon..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
        </div>
    </div>

    <!-- Submit Button Footer -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" data-bs-dismiss="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-bold text-xs transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanSekolah"
                style="background-color: #064e3b;"
                class="h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Sekolah</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const formAsalSekolah = $('#formAsalSekolah');

        function showError(element, message) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20')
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

            $el.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20')
               .addClass('border-slate-200 focus:ring-emerald-900/20 focus:border-emerald-900');

            $el.siblings('.pointer-events-none').find('i').removeClass('text-rose-500').addClass('text-slate-400');
            $container.find('.field-error-msg').remove();
        }

        formAsalSekolah.on('input change blur', 'input, select', function(e) {
            const $this = $(this);
            const val = ($this.val() || '').toString().trim();
            if (val !== '') {
                clearError(this);
            } else if (e.type === 'blur') {
                const label = $this.closest('.field-group').find('label').text().replace('*', '').trim();
                showError(this, `${label} wajib diisi`);
            }
        });

        function buttonDisable() {
            $("#btnSimpanSekolah").prop("disabled", true).addClass('opacity-75 cursor-not-allowed')
                .html(`<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Menyimpan...</span>`);
        }

        function buttonEnable() {
            $("#btnSimpanSekolah").prop("disabled", false).removeClass('opacity-75 cursor-not-allowed')
                .html(`<i class="ti ti-device-floppy text-sm"></i><span>Simpan Sekolah</span>`);
        }

        function loadasalsekolah() {
            const kode_unit = $("#formPendaftaran").find("#kode_unit").val();
            const kode_sekolah = 0;
            $("#kode_asal_sekolah").load(`/asalsekolah/${kode_unit}/${kode_sekolah}/getasalsekolahbyunit`);
        }

        formAsalSekolah.submit(function(e) {
            e.preventDefault();
            const nama_sekolah = formAsalSekolah.find("#nama_sekolah").val();
            const status_sekolah = formAsalSekolah.find("#status_sekolah").val();
            const kota = formAsalSekolah.find("#kota").val();
            const kode_unit = $("#formPendaftaran").find("#kode_unit").val();

            let isValid = true;
            let firstInvalid = null;

            if (!nama_sekolah || nama_sekolah.trim() === '') {
                showError('#nama_sekolah', 'Nama sekolah wajib diisi');
                isValid = false;
                if (!firstInvalid) firstInvalid = $('#nama_sekolah');
            } else {
                clearError('#nama_sekolah');
            }

            if (!status_sekolah || status_sekolah.trim() === '') {
                showError('#status_sekolah', 'Status sekolah wajib dipilih');
                isValid = false;
                if (!firstInvalid) firstInvalid = $('#status_sekolah');
            } else {
                clearError('#status_sekolah');
            }

            if (!kota || kota.trim() === '') {
                showError('#kota', 'Kabupaten / Kota wajib diisi');
                isValid = false;
                if (!firstInvalid) firstInvalid = $('#kota');
            } else {
                clearError('#kota');
            }

            if (!isValid) {
                if (firstInvalid) firstInvalid.focus();
                return false;
            }

            buttonDisable();
            $.ajax({
                type: "POST",
                url: "{{ route('asalsekolah.store') }}",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    nama_sekolah: nama_sekolah,
                    status_sekolah: status_sekolah,
                    kota: kota,
                    kode_unit: kode_unit
                },
                success: function(respond) {
                    buttonEnable();
                    if (respond.status == true) {
                        formAsalSekolah.trigger("reset");
                        Swal.fire({
                            title: "Berhasil!",
                            text: respond.message,
                            icon: "success",
                            timer: 1500,
                            showConfirmButton: false,
                            customClass: { popup: 'rounded-xl shadow-2xl' },
                            didClose: () => {
                                loadasalsekolah();
                                $("#modalSekolah").modal("hide");
                            }
                        });
                    } else {
                        Swal.fire({
                            title: "Gagal!",
                            text: respond.message || 'Gagal menyimpan asal sekolah',
                            icon: "error",
                            buttonsStyling: false,
                            customClass: {
                                popup: 'rounded-xl shadow-2xl',
                                confirmButton: 'h-[34px] px-4 rounded-lg bg-emerald-900 text-white text-xs font-bold'
                            }
                        });
                    }
                },
                error: function() {
                    buttonEnable();
                    Swal.fire({
                        title: "Error!",
                        text: "Terjadi kesalahan server.",
                        icon: "error",
                        buttonsStyling: false,
                        customClass: {
                            popup: 'rounded-xl shadow-2xl',
                            confirmButton: 'h-[34px] px-4 rounded-lg bg-emerald-900 text-white text-xs font-bold'
                        }
                    });
                }
            });
        });
    });
</script>
