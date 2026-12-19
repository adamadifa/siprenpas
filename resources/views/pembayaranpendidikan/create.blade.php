@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="#" id="formDetailbayar" method="POST" class="space-y-3" autocomplete="off" novalidate>
    @csrf
    <input type="hidden" name="no_pendaftaran" id="no_pendaftaran" value="{{ Crypt::encrypt($no_pendaftaran) }}">

    {{-- 1. Transaction Meta Header --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="no_bukti" class="block text-[11px] font-bold text-slate-700 mb-1">Nomor Bukti Transaksi</label>
            <div class="relative">
                <i class="ti ti-hash text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="no_bukti" name="no_bukti" value="Auto Generate (Otomatis)" disabled
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 bg-slate-100 text-xs font-mono font-bold text-slate-500 cursor-not-allowed">
            </div>
        </div>

        <div class="field-group">
            <label for="tanggal" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tanggal Pembayaran <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar-event text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="tanggal" name="tanggal" value="{{ date('Y-m-d') }}" required placeholder="Pilih Tanggal..."
                    class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
            </div>
        </div>
        <div id="detailbayar-error-slot"></div>
    </div>

    {{-- 2. Item Builder Card --}}
    <div class="bg-slate-50/70 border border-slate-200/80 rounded-xl p-3.5 space-y-3">
        <div class="flex items-center justify-between pb-2 border-b border-slate-200/70">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md text-white flex items-center justify-center text-xs font-bold" style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-plus"></i>
                </div>
                <div>
                    <h6 class="text-xs font-extrabold text-slate-800 m-0">Tambah Item Pembayaran</h6>
                    <p class="text-[10px] text-slate-400 m-0">Pilih pos biaya &amp; tentukan jumlah bayar</p>
                </div>
            </div>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Multi-item</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
            <div class="sm:col-span-6 field-group">
                <label for="kode_biaya" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Pos / Jenis Biaya <span class="text-rose-500">*</span>
                </label>
                <div class="relative select2-icon-wrapper">
                    <i class="ti ti-receipt-2 text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                    <select name="kode_biaya" id="kode_biaya" class="select2-biaya w-full">
                        <option value="">-- Pilih Pos / Jenis Biaya --</option>
                        @foreach ($biaya as $d)
                            <option value="{{ $d->kode_jenis_biaya . '|' . $d->kode_biaya }}">
                                {{ $d->jenis_biaya }} {{ in_array($d->kode_jenis_biaya, ['B01', 'B07']) ? '(' . $d->tahun_ajaran . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="sm:col-span-3 field-group">
                <label for="sisa_tagihan" class="block text-[11px] font-bold text-slate-500 mb-1">Sisa Tagihan</label>
                <div class="relative">
                    <span class="text-[11px] font-mono font-bold text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">Rp</span>
                    <input type="text" id="sisa_tagihan" name="sisa_tagihan" placeholder="0" readonly
                        class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 bg-slate-100 text-xs font-mono font-bold text-right text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="sm:col-span-3 field-group">
                <label for="jumlah" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Jumlah Bayar <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="text-[11px] font-mono font-bold text-emerald-700 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">Rp</span>
                    <input type="text" id="jumlah" name="jumlah" placeholder="0"
                        class="money w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 bg-white text-xs font-mono font-extrabold text-right text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
            <div class="sm:col-span-8 field-group">
                <label for="keterangan" class="block text-[11px] font-bold text-slate-700 mb-1">Catatan Item (Opsional)</label>
                <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Cicilan ke-1 / Tunai..."
                    class="w-full h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>
            <div class="sm:col-span-4">
                <button type="button" id="btnTambahdetailbayar"
                    class="w-full h-[34px] px-3 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer"
                    style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-plus text-sm"></i>
                    <span>Tambah ke Keranjang</span>
                </button>
            </div>
        </div>
        <div id="detailbayar-error-slot"></div>
    </div>

    <!-- ================= 3. TABEL ITEM KERANJANG ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <i class="ti ti-shopping-cart text-sm"></i>
                <h6 class="text-xs font-extrabold text-white tracking-tight m-0">Daftar Item yang Akan Dibayar</h6>
            </div>
            <span class="text-[10px] font-semibold text-white/80">Item Terpilih</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse" id="tableDetailbayar">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-1.5 px-3">Jenis Biaya</th>
                        <th class="py-1.5 px-3 text-end w-40">Jumlah Bayar</th>
                        <th class="py-1.5 px-3">Keterangan</th>
                        <th class="py-1.5 px-3 text-center w-16">Aksi</th>
                    </tr>
                </thead>
                <tbody id="detailbayar" class="divide-y divide-slate-100 bg-white"></tbody>
                <tfoot class="text-white font-bold text-xs" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <td class="py-2 px-3 text-end uppercase tracking-wider text-white/85 font-extrabold">TOTAL PEMBAYARAN</td>
                        <td class="py-2 px-3 text-end font-mono font-black text-amber-300 text-sm" id="totalbayar">Rp 0</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div id="detailbayar-error-slot"></div>
    </div>

    {{-- 4. Metode Pembayaran --}}
    <div class="field-group">
        <label for="metode_pembayaran" class="block text-[11px] font-bold text-slate-700 mb-1">
            Metode Pembayaran <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-credit-card text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <select name="metode_pembayaran" id="metode_pembayaran" required
                class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="TF">TRANSFER BANK</option>
                <option value="TN">TUNAI / CASH</option>
            </select>
            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        </div>
        <div id="detailbayar-error-slot"></div>
    </div>

    {{-- 5. Footer --}}
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer" data-bs-dismiss="modal">Batal</button>
        <button type="submit" id="btnSimpan"
            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Pembayaran</span>
        </button>
    </div>
</form>

<style>
    .flatpickr-calendar { z-index: 9999 !important; }
    .select2-container--default .select2-selection--single {
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.5rem !important;
        height: 36px !important;
        padding: 3px 8px !important;
        display: flex !important;
        align-items: center !important;
    }
    .select2-icon-wrapper .select2-container--default .select2-selection--single { padding-left: 28px !important; }
    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: {{ $themeColor1 }} !important;
        outline: none !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding-left: 4px !important;
        line-height: 28px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 34px !important; right: 8px !important; }
    .select2-dropdown { border: 1px solid #e2e8f0 !important; border-radius: 0.5rem !important; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important; z-index: 99999 !important; }
    .select2-results__option { font-size: 0.75rem !important; font-weight: 600 !important; padding: 7px 12px !important; }
    .select2-container--default .select2-results__option--highlighted[aria-selected] { background-color: {{ $themeColor1 }} !important; color: #ffffff !important; }
</style>

<script>
    $(function() {
        let sisatagihan;

        // Initialize Select2 with Modal dropdownParent
        if ($.fn.select2) {
            $('.select2-biaya').select2({
                dropdownParent: $('#modalpembayaran'),
                width: '100%',
                placeholder: '-- Pilih Pos / Jenis Biaya --',
                allowClear: true
            });
        }

        function convertToRupiah(number) {
            if (number) {
                var rupiah = "";
                var numberrev = number
                    .toString()
                    .split("")
                    .reverse()
                    .join("");
                for (var i = 0; i < numberrev.length; i++)
                    if (i % 3 == 0) rupiah += numberrev.substr(i, 3) + ".";
                return (
                    rupiah
                    .split("", rupiah.length - 1)
                    .reverse()
                    .join("")
                );
            } else {
                return number;
            }
        }

        $("#jumlah").maskMoney({
            thousands: '.',
            decimal: ',',
            precision: 0
        });

        $(".flatpickr-date").flatpickr({
            altInput: true,
            altFormat: "d F Y",
            dateFormat: "Y-m-d",
            defaultDate: "today"
        });

        function getsisatagihan() {
            let val = $("#formDetailbayar").find("#kode_biaya").val();
            if (!val) {
                $("#formDetailbayar").find("#sisa_tagihan").val('');
                return;
            }
            let biaya = val.split("|");
            let kode_jenis_biaya = biaya[0];
            let kode_biaya = biaya[1];
            let no_pendaftaran = $("#formDetailbayar").find("#no_pendaftaran").val();

            $.ajax({
                type: 'POST',
                url: "{{ route('pembayaranpendidikan.getsisatagihan') }}",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    no_pendaftaran: no_pendaftaran,
                    kode_jenis_biaya: kode_jenis_biaya,
                    kode_biaya: kode_biaya
                },
                success: function(data) {
                    $("#formDetailbayar").find("#sisa_tagihan").val(convertToRupiah(data.sisatagihan));
                    sisatagihan = data.sisatagihan;
                }
            });
        }

        $("#kode_biaya").on("change select2:select select2:clear", function() {
            if ($(this).val() != "") {
                getsisatagihan();
            } else {
                $("#formDetailbayar").find("#sisa_tagihan").val('');
            }
        });
    });
</script>
