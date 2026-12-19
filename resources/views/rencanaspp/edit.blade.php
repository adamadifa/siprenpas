@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp
<form action="#" method="POST" id="formEditrencanaspp" class="space-y-3" novalidate>
    @csrf
    <input type="hidden" name="kode_rencana_spp" value="{{ $rencana_spp->kode_rencana_spp }}">

    <div class="bg-white border border-slate-200/90 rounded-xl overflow-hidden shadow-xs">
        <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <i class="ti ti-calendar-stats text-sm"></i>
                <h6 class="text-xs font-extrabold text-white tracking-tight m-0">Penyesuaian Jadwal Tagihan SPP</h6>
            </div>
            <div class="text-[11px] font-bold text-white/80">
                Target: <span id="tagihanspppertahun" class="text-amber-300 font-mono font-black">{{ formatAngka($biaya->jumlah - $biaya->jumlah_potongan - $biaya->jumlah_mutasi) }}</span>
            </div>
        </div>

        <div class="overflow-x-auto max-h-[340px]">
            <table class="w-full text-left text-[11px] border-collapse">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15 sticky top-0 z-10" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-1.5 px-3 text-emerald-100">Bulan / Tahun</th>
                        <th class="py-1.5 px-3 text-end w-44 text-emerald-100">Nominal Tagihan (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($detailrencanaspp as $d)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-1 px-3 font-bold text-slate-800">
                                {{ $listbulan[$d->bulan] }} {{ $d->tahun }}
                                <input type="hidden" name="bulan[]" value="{{ $d->bulan }}">
                                <input type="hidden" name="tahun[]" value="{{ $d->tahun }}">
                            </td>
                            <td class="py-1 px-3 text-end">
                                <div class="relative">
                                    <span class="text-[10px] font-bold text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">Rp</span>
                                    <input type="text"
                                        name="jumlah[]"
                                        value="{{ formatAngka($d->jumlah) }}"
                                        class="money jmlsppperbulan w-full h-[30px] pl-7 pr-2.5 text-[11px] font-mono font-bold text-right text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors">
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="text-white font-bold sticky bottom-0" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <td class="py-2 px-3 text-end uppercase tracking-wider text-emerald-100 text-[10px] font-extrabold">TOTAL RENCANA SPP</td>
                        <td class="py-2 px-3 text-end font-mono font-black text-amber-300 text-xs" id="totalspppertahun">0</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Footer Actions -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSimpan" class="h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95" style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(document).ready(function() {
        $(".money").maskMoney({
            thousands: '.',
            decimal: ',',
            precision: 0
        });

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

        function hitungTotalSPP() {
            let totalSPP = 0;
            $(".jmlsppperbulan").each(function() {
                let val = $(this).val().replace(/[^0-9]/g, '');
                if (val) {
                    totalSPP += parseInt(val);
                }
            });
            $("#totalspppertahun").text(convertToRupiah(totalSPP));
        }

        hitungTotalSPP();

        $(".jmlsppperbulan").on('input keyup change', function() {
            hitungTotalSPP();
        });
    });
</script>
