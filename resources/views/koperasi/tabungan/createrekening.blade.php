@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('tabungan.storerekening') }}"
      id="formTabungan"
      method="POST"
      class="space-y-3 v2-validate"
      novalidate>
    @csrf

    <!-- Header Banner Notice -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm font-bold shadow-2xs shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-wallet"></i>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-slate-800">Pembukaan Rekening Baru</div>
                <div class="text-[11px] text-slate-500">Pilih anggota dan jenis tabungan yang akan dibuka</div>
            </div>
        </div>
        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white shrink-0"
              style="background-color: {{ $themeColor1 }};">
            Auto No. Rek
        </span>
    </div>

    <!-- Cari Anggota Field -->
    <div class="field-group">
        <label for="no_anggota_create" class="block text-[11px] font-bold text-slate-700 mb-1">
            Anggota Koperasi <span class="text-rose-500">*</span>
        </label>
        <div class="flex items-center gap-2">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-id text-sm"></i>
                </div>
                <input type="text"
                       id="no_anggota_create"
                       name="no_anggota"
                       readonly
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer"
                       placeholder="Pilih Anggota...">
            </div>
            <button type="button"
                    id="no_anggota_search"
                    style="background-color: {{ $themeColor1 }};"
                    class="h-[36px] px-3.5 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                <i class="ti ti-search text-sm"></i>
                <span>Cari Anggota</span>
            </button>
        </div>

        <!-- Member preview card (shown when member selected) -->
        <div id="memberPreviewCard" class="hidden mt-2 p-2.5 bg-slate-50 border border-slate-200/80 rounded-lg flex items-center justify-between gap-2.5">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-7 h-7 rounded-md text-white flex items-center justify-center font-bold text-xs shrink-0"
                     style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-user-check"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-900 truncate" id="nama_lengkap_text">-</div>
                    <div class="text-[11px] text-slate-500 tabular-nums">
                        No: <strong id="no_anggota_text" class="text-slate-700">-</strong>
                    </div>
                </div>
            </div>
            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                Terpilih
            </span>
        </div>
    </div>

    <!-- Jenis Tabungan Select -->
    <div class="field-group">
        <label for="kode_tabungan_create" class="block text-[11px] font-bold text-slate-700 mb-1">
            Jenis Tabungan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20 transition-colors">
                <i class="ti ti-wallet text-sm"></i>
            </div>
            <select name="kode_tabungan"
                    id="kode_tabungan_create"
                    class="select2KodetabunganCreate w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden transition">
                <option value="">-- Pilih Jenis Tabungan --</option>
                @foreach ($jenis_tabungan as $d)
                    <option value="{{ $d->kode_tabungan }}">{{ $d->kode_tabungan }} - {{ textUpperCase($d->jenis_tabungan) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- RFID Input (Opsional) -->
    <div class="field-group">
        <label for="rfid_create" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kode RFID / Smart Card <span class="text-slate-400 font-normal">(Opsional)</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-credit-card text-sm"></i>
            </div>
            <input type="text"
                   name="rfid"
                   id="rfid_create"
                   maxlength="20"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal placeholder:normal-case focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition"
                   placeholder="Scan kartu RFID atau ketik kode...">
        </div>
        <p class="text-[10.5px] text-slate-400 mt-1 mb-0">
            Maksimal 20 karakter. Kosongkan jika rekening tidak menggunakan kartu pintar.
        </p>
    </div>

    <!-- Actions Footer -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95"
                data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit"
                id="btnSimpanRekening"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Buka Rekening</span>
        </button>
    </div>
</form>

<script>
    $(document).ready(function() {
        const $form = $('#formTabungan');
        const $noAnggota = $form.find('#no_anggota_create');
        const $kodeTabungan = $form.find('#kode_tabungan_create');
        const $rfid = $form.find('#rfid_create');

        if ($kodeTabungan.length) {
            $kodeTabungan.select2({
                placeholder: '-- Pilih Jenis Tabungan --',
                dropdownParent: $kodeTabungan.closest('.modal').length ? $kodeTabungan.closest('.modal') : $(document.body),
                allowClear: true,
                width: '100%'
            });
        }

        function clearErr(el) {
            const $el = $(el);
            $el.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.next('.select2-container').find('.select2-selection').removeClass('!border-rose-500 !ring-1 !ring-rose-500');
            }
            $el.closest('.relative').find('div').first().removeClass('text-rose-500').addClass('text-slate-400');
            $el.closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            const $el = $(el);
            $el.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.next('.select2-container').find('.select2-selection').addClass('!border-rose-500 !ring-1 !ring-rose-500');
            }
            $el.closest('.relative').find('div').first().removeClass('text-slate-400').addClass('text-rose-500');
            const $g = $el.closest('.field-group');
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

        $rfid.on('input', function() {
            this.value = this.value.toUpperCase();
            clearErr(this);
        });

        $kodeTabungan.on('change select2:select', function() {
            clearErr(this);
        });

        $noAnggota.on('click', function() {
            $('#no_anggota_search').trigger('click');
        });

        $form.on('submit', function(e) {
            const noAnggotaVal = ($noAnggota.val() || '').trim();
            const kodeTabunganVal = ($kodeTabungan.val() || '').trim();
            const rfidVal = ($rfid.val() || '').trim();
            let $firstErr = null;

            clearErr($noAnggota);
            clearErr($kodeTabungan);
            clearErr($rfid);

            if (!noAnggotaVal) {
                setErr($noAnggota, 'Silakan pilih anggota koperasi terlebih dahulu.');
                $firstErr = $firstErr || $noAnggota;
            }

            if (!kodeTabunganVal) {
                setErr($kodeTabungan, 'Jenis tabungan wajib dipilih.');
                $firstErr = $firstErr || $kodeTabungan;
            }

            if (rfidVal && rfidVal.length > 20) {
                setErr($rfid, 'Kode RFID maksimal 20 karakter.');
                $firstErr = $firstErr || $rfid;
            }

            if ($firstErr) {
                e.preventDefault();
                if ($firstErr.is($noAnggota)) {
                    $('#no_anggota_search').trigger('click');
                } else {
                    $firstErr.focus();
                }
                return false;
            }

            const $btn = $form.find('#btnSimpanRekening');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
