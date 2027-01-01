@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $tagihan = $pembiayaan->jumlah + ($pembiayaan->persentase / 100) * $pembiayaan->jumlah;
    $jmlbayar = $pembiayaan->jmlbayar;
    $sisa = $tagihan - $jmlbayar;
@endphp

<form action="{{ route('pembiayaan.storebayar', Crypt::encrypt($no_akad)) }}"
      id="formPembiayaanBayar"
      method="POST"
      class="space-y-3 v2-validate"
      novalidate>
    @csrf

    <!-- Header Banner Notice -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm font-bold shadow-2xs shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-cash"></i>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-slate-800">Input Pembayaran Angsuran</div>
                <div class="text-[11px] text-slate-500 tabular-nums">No. Akad: <strong class="text-slate-700">{{ $no_akad }}</strong></div>
            </div>
        </div>
        <div class="text-right shrink-0">
            <span class="text-[10px] text-slate-500 font-medium block">Sisa Tagihan</span>
            <span class="text-xs font-extrabold text-rose-600 tabular-nums">Rp {{ formatRupiah($sisa) }}</span>
        </div>
    </div>

    <!-- Tanggal Transaksi -->
    <div class="field-group">
        <label for="tanggal_transaksi_bayar" class="block text-[11px] font-bold text-slate-700 mb-1">
            Tanggal Pembayaran <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-calendar-event text-sm"></i>
            </div>
            <input type="text"
                   id="tanggal_transaksi_bayar"
                   name="tanggal"
                   value="{{ date('Y-m-d') }}"
                   readonly
                   class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer"
                   placeholder="Pilih Tanggal Transaksi">
        </div>
    </div>

    <!-- Nominal Jumlah (Rp) -->
    <div class="field-group">
        <label for="jumlah_bayar" class="block text-[11px] font-bold text-slate-700 mb-1">
            Jumlah Bayar (Rp) <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-500 font-bold text-xs z-10 transition-colors">
                Rp
            </div>
            <input type="text"
                   id="jumlah_bayar"
                   name="jumlah"
                   class="money w-full h-[36px] pl-9 pr-3 text-xs font-bold tabular-nums text-slate-900 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition text-right"
                   placeholder="0">
        </div>
        <div class="flex justify-between items-center text-[10.5px] text-slate-400 mt-1 tabular-nums">
            <span>Maksimal pembayaran adalah sisa tagihan (Rp {{ formatRupiah($sisa) }}).</span>
        </div>
    </div>

    <!-- Berita / Keterangan Transaksi -->
    <div class="field-group">
        <label for="berita_bayar" class="block text-[11px] font-bold text-slate-700 mb-1">
            Berita / Keterangan Pembayaran <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                <i class="ti ti-note text-sm"></i>
            </div>
            <textarea id="berita_bayar"
                      name="berita"
                      rows="3"
                      class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition"
                      placeholder="Contoh: Pembayaran Cicilan Pembiayaan Akad {{ $no_akad }}">Pembayaran Angsuran Pembiayaan {{ $no_akad }}</textarea>
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95"
                data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit"
                id="btnSimpanBayar"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Pembayaran</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formPembiayaanBayar');
        const $tanggal = $form.find('#tanggal_transaksi_bayar');
        const $jumlah = $form.find('#jumlah_bayar');
        const $berita = $form.find('#berita_bayar');
        const sisaTagihan = {{ $sisa }};

        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        $jumlah.maskMoney({
            thousands: '.',
            decimal: ',',
            precision: 0
        });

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

        $tanggal.on('change input', function() { clearErr(this); });
        $jumlah.on('input keyup change', function() { clearErr(this); });
        $berita.on('input', function() { clearErr(this); });

        $form.on('submit', function(e) {
            const tanggalVal = ($tanggal.val() || '').trim();
            const jumlahRaw = ($jumlah.val() || '').trim();
            const jumlahNum = parseInt(jumlahRaw.replace(/\./g, '')) || 0;
            const beritaVal = ($berita.val() || '').trim();
            let $firstErr = null;

            clearErr($tanggal);
            clearErr($jumlah);
            clearErr($berita);

            if (!tanggalVal) {
                setErr($tanggal, 'Tanggal pembayaran wajib diisi.');
                $firstErr = $firstErr || $tanggal;
            }

            if (!jumlahRaw || jumlahNum <= 0) {
                setErr($jumlah, 'Jumlah bayar wajib diisi dan lebih dari Rp 0.');
                $firstErr = $firstErr || $jumlah;
            } else if (jumlahNum > sisaTagihan) {
                setErr($jumlah, 'Jumlah melebihi sisa tagihan (Rp ' + sisaTagihan.toLocaleString('id-ID') + ').');
                $firstErr = $firstErr || $jumlah;
            }

            if (!beritaVal) {
                setErr($berita, 'Berita atau keterangan pembayaran wajib diisi.');
                $firstErr = $firstErr || $berita;
            } else if (beritaVal.length < 3) {
                setErr($berita, 'Berita atau keterangan minimal 3 karakter.');
                $firstErr = $firstErr || $berita;
            }

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $form.find('#btnSimpanBayar');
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
