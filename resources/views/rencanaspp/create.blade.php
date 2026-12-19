@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp
<form action="" id="formBuatrencanaspp" class="space-y-3" novalidate>
    @csrf
    <input type="hidden" name="no_pendaftaran" value="{{ $no_pendaftaran }}" id="no_pendaftaran">

    <div class="rounded-lg border border-emerald-200/80 bg-emerald-50/70 px-3 py-2 text-[11px] text-emerald-900 flex items-center gap-2">
        <i class="ti ti-sparkles text-sm shrink-0 text-emerald-700"></i>
        <span>Pilih Tahun Ajaran untuk menghitung nominal tagihan SPP bulanan secara otomatis.</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- Tahun Ajaran -->
        <div class="field-group">
            <label for="kode_biaya" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tahun Ajaran <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar-event text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="kode_biaya" id="kode_biaya"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-semibold text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer" required>
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    @foreach ($biayaSiswa as $d)
                        <option value="{{ $d->kode_biaya }}">{{ $d->tahun_ajaran }}</option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <!-- Total SPP -->
        <div class="field-group">
            <label for="jumlah_spp" class="block text-[11px] font-bold text-slate-500 mb-1">
                Jumlah SPP Total (Rp)
            </label>
            <div class="relative">
                <span class="text-[11px] font-bold text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">Rp</span>
                <input type="text"
                    id="jumlah_spp"
                    name="jumlah_spp"
                    readonly
                    placeholder="0"
                    class="money w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-right text-slate-600 bg-slate-100/90 cursor-not-allowed select-none">
            </div>
        </div>

        <!-- Mulai Pembayaran Bulan -->
        <div class="field-group">
            <label for="mulai_pembayaran" class="block text-[11px] font-bold text-slate-700 mb-1">
                Mulai Pembayaran Bulan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="mulai_pembayaran" id="mulai_pembayaran"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-semibold text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer" required>
                    <option value="">-- Pilih Bulan Mulai --</option>
                    @foreach ($list_bulan as $d)
                        <option value="{{ $d['kode_bulan'] }}" {{ $d['kode_bulan'] == 7 ? 'selected' : '' }}>{{ $d['nama_bulan'] }}</option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <!-- Jumlah Bulan -->
        <div class="field-group">
            <label for="jumlah_bulan" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jumlah Bulan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-clock-hour-4 text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="number"
                    id="jumlah_bulan"
                    name="jumlah_bulan"
                    value="12"
                    min="1"
                    max="12"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-right text-slate-800 bg-white focus:outline-none focus:border-emerald-600 transition-colors">
            </div>
        </div>
    </div>

    <!-- SPP Per Bulan Highlight -->
    <div class="field-group rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-3">
        <div class="flex items-center justify-between gap-3">
            <div>
                <span class="block text-[11px] font-extrabold text-emerald-900">Nominal SPP / Bulan</span>
                <span class="text-[10px] text-emerald-700/80">Dihitung otomatis dari total SPP &divide; jumlah bulan</span>
            </div>
            <div class="relative w-44 sm:w-52 shrink-0">
                <span class="text-[11px] font-bold text-emerald-700 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">Rp</span>
                <input type="text"
                    id="jumlah_spp_perbulan"
                    name="jumlah_spp_perbulan"
                    readonly
                    placeholder="0"
                    class="money w-full h-[36px] pl-9 pr-3 rounded-lg border border-emerald-200 text-xs font-mono font-black text-right text-emerald-800 bg-white cursor-not-allowed select-none shadow-2xs">
            </div>
        </div>
    </div>

    <!-- Footer Actions -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" class="h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95" style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-progress text-sm"></i>
            <span>Generate Rencana SPP</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        $("#jumlah_spp_perbulan").maskMoney({
            thousands: '.',
            decimal: ',',
            precision: 0
        });
        const formRencanaspp = $("#formBuatrencanaspp");

        function hitungsppperbulan() {
            let jumlah_spp = toNumber(formRencanaspp.find("#jumlah_spp").val());
            let jumlah_bulan = toNumber(formRencanaspp.find("#jumlah_bulan").val());
            if (jumlah_bulan > 0) {
                let jumlah_spp_perbulan = parseInt(jumlah_spp) / parseInt(jumlah_bulan);
                formRencanaspp.find("#jumlah_spp_perbulan").val(convertToRupiah(Math.round(jumlah_spp_perbulan)));
            }
        }

        formRencanaspp.find("#jumlah_bulan").on('input keyup change', function() {
            hitungsppperbulan();
        });

        function getSPP() {
            let kode_biaya = formRencanaspp.find("#kode_biaya").val();
            let no_pendaftaran = formRencanaspp.find("#no_pendaftaran").val();
            if (!kode_biaya) {
                formRencanaspp.find("#jumlah_spp").val('');
                formRencanaspp.find("#jumlah_spp_perbulan").val('');
                return;
            }
            $.ajax({
                type: 'POST',
                url: "{{ route('rencanaspp.getspp') }}",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_biaya: kode_biaya,
                    no_pendaftaran: no_pendaftaran
                },
                success: function(response) {
                    if (response.status) {
                        formRencanaspp.find("#jumlah_spp").val(convertToRupiah(response.jumlah_spp));
                        hitungsppperbulan();
                    } else {
                        if (typeof window.showWarningAlert === 'function') {
                            window.showWarningAlert(response.message, 'Perhatian');
                        }
                        formRencanaspp.find("#kode_biaya").val('').focus();
                    }
                }
            });
        }

        formRencanaspp.find("#kode_biaya").change(function() {
            getSPP();
        });

        function toNumber(value) {
            if (!value) return 0;
            let cleanValue = value.toString().replace(/\./g, '');
            return parseInt(cleanValue) || 0;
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
                return "0";
            }
        }
    });
</script>
