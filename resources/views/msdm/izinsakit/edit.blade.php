@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $lamaAwal = hitungHari($izinsakit->dari, $izinsakit->sampai);
@endphp
<form action="{{ route('izinsakit.update', ['kode_izin_sakit' => Crypt::encrypt($izinsakit->kode_izin_sakit)]) }}" method="POST" id="formIzinSakitEdit" enctype="multipart/form-data" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    <!-- Kode Izin Display -->
    <div class="field-group">
        <label for="kode_izin_sakit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Kode Izin Sakit <span class="text-slate-400 font-normal">(permanen)</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i class="ti ti-lock text-sm"></i>
            </div>
            <input type="text"
                   id="kode_izin_sakit_edit"
                   value="{{ $izinsakit->kode_izin_sakit }}"
                   readonly
                   class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-100 border border-slate-200 rounded-lg text-slate-600 font-bold tabular-nums cursor-not-allowed focus:outline-hidden">
        </div>
    </div>

    <!-- Pilih Karyawan -->
    <div class="field-group">
        <label for="npp_sakit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Karyawan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20 transition-colors">
                <i class="ti ti-user text-sm"></i>
            </div>
            <select name="npp" id="npp_sakit_edit" class="select2NikEdit w-full h-[36px] pl-9 pr-8 text-xs">
                <option value="">Pilih Karyawan</option>
                @foreach ($karyawan as $d)
                    <option value="{{ $d->npp }}" @selected($izinsakit->npp == $d->npp)>{{ $d->npp }} - {{ textUpperCase($d->nama_lengkap) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Periode Tanggal -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        <div class="field-group">
            <label for="dari_sakit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Dari Tanggal <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-calendar text-sm"></i>
                </div>
                <input type="text"
                       id="dari_sakit_edit"
                       name="dari"
                       value="{{ $izinsakit->dari }}"
                       readonly
                       placeholder="Pilih Tanggal"
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums bg-white border border-slate-200 rounded-lg text-slate-800 placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
            </div>
        </div>
        <div class="field-group">
            <label for="sampai_sakit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Sampai Tanggal <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                    <i class="ti ti-calendar text-sm"></i>
                </div>
                <input type="text"
                       id="sampai_sakit_edit"
                       name="sampai"
                       value="{{ $izinsakit->sampai }}"
                       readonly
                       placeholder="Pilih Tanggal"
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums bg-white border border-slate-200 rounded-lg text-slate-800 placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
            </div>
        </div>
    </div>

    <!-- Durasi Hari (Auto) -->
    <div class="field-group">
        <label for="jml_hari_sakit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">Jumlah Hari Sakit</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i class="ti ti-sun text-sm"></i>
            </div>
            <input type="text"
                   id="jml_hari_sakit_edit"
                   name="jml_hari"
                   readonly
                   value="{{ $lamaAwal }} Hari"
                   class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-100 border border-slate-200 rounded-lg text-slate-700 font-bold tabular-nums cursor-not-allowed focus:outline-hidden">
        </div>
    </div>

    <!-- Diagnosa / Keterangan -->
    <div class="field-group">
        <label for="keterangan_sakit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
            Diagnosa / Keterangan Sakit <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-notes text-sm"></i>
            </div>
            <textarea name="keterangan"
                      id="keterangan_sakit_edit"
                      rows="3"
                      placeholder="Tuliskan diagnosa atau keterangan sakit..."
                      class="w-full pl-9 pr-3 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">{{ $izinsakit->keterangan }}</textarea>
        </div>
    </div>

    <!-- Surat Izin Dokter (SID) -->
    <div class="field-group">
        <div class="flex items-center justify-between mb-1">
            <label for="sid_edit" class="block text-[11px] font-bold text-slate-700">
                Upload Surat Dokter (SID) <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            @if (!empty($izinsakit->doc_sid) && Storage::disk('public')->exists('/uploads/sid/' . $izinsakit->doc_sid))
                <a href="{{ getSid($izinsakit->doc_sid) }}" target="_blank" class="text-[11px] font-bold text-blue-600 hover:underline inline-flex items-center gap-1">
                    <i class="ti ti-external-link text-xs"></i> Lihat SID Saat Ini
                </a>
            @endif
        </div>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                <i class="ti ti-paperclip text-sm"></i>
            </div>
            <input type="file"
                   id="sid_edit"
                   name="sid"
                   accept=".jpg,.jpeg,.png,.pdf"
                   class="w-full h-[36px] pl-9 pr-3 py-1.5 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 file:mr-2.5 file:py-0.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 focus:outline-hidden transition cursor-pointer">
        </div>
        <p class="text-[10.5px] text-slate-400 mt-1 mb-0">Kosongkan jika tidak ingin mengubah file SID.</p>
    </div>

    <!-- Footer Actions -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                data-bs-dismiss="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95">
            Batal
        </button>
        <button type="submit"
                id="btnSimpanSakitEdit"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formIzinSakitEdit');
        const $npp = $form.find('#npp_sakit_edit');
        const $dari = $form.find('#dari_sakit_edit');
        const $sampai = $form.find('#sampai_sakit_edit');
        const $jmlHari = $form.find('#jml_hari_sakit_edit');
        const $ket = $form.find('#keterangan_sakit_edit');

        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        if ($npp.length) {
            $npp.select2({
                placeholder: 'Pilih Karyawan',
                allowClear: true,
                dropdownParent: $npp.closest('.modal').length ? $npp.closest('.modal') : $(document.body),
                width: '100%'
            });
        }

        function hitungHari(startDate, endDate) {
            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);
                if (end < start) return 0;
                var timeDifference = end - start + (1000 * 3600 * 24);
                return Math.round(timeDifference / (1000 * 3600 * 24));
            }
            return 0;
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

        $npp.on('change select2:select', function() { clearErr(this); });
        $dari.add($sampai).on('change', function() {
            clearErr($dari);
            clearErr($sampai);
            const days = hitungHari($dari.val(), $sampai.val());
            $jmlHari.val(days > 0 ? `${days} Hari` : '0 Hari');
        });
        $ket.on('input', function() { clearErr(this); });

        $form.on('submit', function(e) {
            const nppVal = ($npp.val() || '').trim();
            const dariVal = ($dari.val() || '').trim();
            const sampaiVal = ($sampai.val() || '').trim();
            const ketVal = ($ket.val() || '').trim();
            let $firstErr = null;

            clearErr($npp);
            clearErr($dari);
            clearErr($sampai);
            clearErr($ket);

            if (!nppVal) {
                setErr($npp, 'Silakan pilih karyawan terlebih dahulu.');
                $firstErr = $firstErr || $npp;
            }
            if (!dariVal) {
                setErr($dari, 'Tanggal mulai wajib diisi.');
                $firstErr = $firstErr || $dari;
            }
            if (!sampaiVal) {
                setErr($sampai, 'Tanggal selesai wajib diisi.');
                $firstErr = $firstErr || $sampai;
            } else if (dariVal && sampaiVal < dariVal) {
                setErr($sampai, 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.');
                $firstErr = $firstErr || $sampai;
            }
            if (!ketVal) {
                setErr($ket, 'Diagnosa / keterangan sakit wajib diisi.');
                $firstErr = $firstErr || $ket;
            }

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $form.find("#btnSimpanSakitEdit");
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Memperbarui...</span>
            `);
        });
    });
</script>
