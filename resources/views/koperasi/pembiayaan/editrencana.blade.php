@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $jumlah_pembiayaan = $pembiayaan->jumlah + ($pembiayaan->persentase / 100) * $pembiayaan->jumlah;
@endphp

<form action="{{ route('pembiayaan.updaterencanacicilan', Crypt::encrypt($pembiayaan->no_akad)) }}"
      method="POST"
      id="formEditRencanapembiayaan"
      class="space-y-3 v2-validate"
      novalidate>
    @csrf
    @method('PUT')

    <!-- Overview Box -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm font-bold shadow-2xs shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-edit"></i>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-slate-800">Edit Rencana Cicilan</div>
                <div class="text-[11px] text-slate-500 tabular-nums">No. Akad: <strong class="text-slate-700">{{ $pembiayaan->no_akad }}</strong> ({{ $pembiayaan->jenis_pembiayaan }})</div>
            </div>
        </div>
        <div class="text-right shrink-0">
            <span class="text-[10px] text-slate-500 font-medium block">Total Pembiayaan</span>
            <span class="text-xs font-extrabold tabular-nums" style="color: {{ $themeColor1 }};" id="totalpembiayaan">{{ formatRupiah($jumlah_pembiayaan) }}</span>
        </div>
    </div>

    <!-- Summary Details Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-2.5 bg-slate-50/70 border border-slate-200/80 rounded-lg text-xs">
        <div>
            <span class="text-slate-400 block text-[10px] font-bold uppercase">Pokok</span>
            <span class="font-bold text-slate-800 tabular-nums">Rp {{ formatRupiah($pembiayaan->jumlah) }}</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[10px] font-bold uppercase">Margin</span>
            <span class="font-bold text-slate-800 tabular-nums">{{ $pembiayaan->persentase }}%</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[10px] font-bold uppercase">No. Anggota</span>
            <span class="font-bold text-slate-800 tabular-nums">{{ $pembiayaan->no_anggota }}</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[10px] font-bold uppercase">Nasabah</span>
            <span class="font-bold text-slate-800 truncate block">{{ $pembiayaan->nama_lengkap ?? '-' }}</span>
        </div>
    </div>

    <!-- Inline Error Alert -->
    <div id="rencanaErrorBanner" class="hidden p-2.5 bg-rose-50 border border-rose-200 rounded-lg text-[11px] font-semibold text-rose-700 flex items-center gap-2">
        <i class="ti ti-alert-circle text-sm shrink-0"></i>
        <span id="rencanaErrorText"></span>
    </div>

    <!-- Cicilan Table -->
    <div class="overflow-x-auto border border-slate-200 rounded-xl shadow-2xs bg-white">
        <table class="w-full text-left text-xs border-collapse">
            <thead class="text-white font-bold uppercase text-[10px] tracking-wider"
                   style="background-color: {{ $themeColor1 }};">
                <tr>
                    <th class="py-2 px-3 w-12 text-center text-white/85">Ke</th>
                    <th class="py-2 px-3 text-white/85">Jatuh Tempo</th>
                    <th class="py-2 px-3 text-right text-white/85 w-44">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @php $total = 0; @endphp
                @foreach ($rencana as $d)
                    @php
                        $bulanCicilan = (int)$d->bulan;
                        $tahunCicilan = (int)$d->tahun;
                        if ($bulanCicilan > 12) {
                            $tahunCicilan += intdiv($bulanCicilan - 1, 12);
                            $bulanCicilan = (($bulanCicilan - 1) % 12) + 1;
                        }
                        $jatuh_tempo = sprintf('%04d-%02d-05', $tahunCicilan, $bulanCicilan);
                        $total += $d->jumlah;
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-1.5 px-3 text-center font-bold text-slate-500 tabular-nums">
                            <input type="hidden" name="cicilan_ke[]" value="{{ $d->cicilan_ke }}" class="cicilan_ke">
                            {{ $d->cicilan_ke }}
                        </td>
                        <td class="py-1.5 px-3 text-slate-700 font-medium whitespace-nowrap tabular-nums">
                            <input type="hidden" name="tahun[]" value="{{ $d->tahun }}" class="tahun">
                            <input type="hidden" name="bulan[]" value="{{ $d->bulan }}" class="bulan">
                            {{ DateToIndo($jatuh_tempo) }}
                        </td>
                        <td class="py-1 px-3 text-right">
                            <input type="text"
                                   name="jumlah[]"
                                   value="{{ formatRupiah($d->jumlah) }}"
                                   class="money jumlah w-full h-[32px] px-2.5 text-xs font-bold tabular-nums text-right text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 font-bold border-t border-slate-200 text-xs">
                <tr>
                    <td colspan="2" class="py-2 px-3 text-center uppercase tracking-wider text-[10.5px] text-slate-600">Total Rencana Baru</td>
                    <td class="py-2 px-3 text-right font-extrabold text-sm tabular-nums" style="color: {{ $themeColor1 }};" id="totalrencanapembiayaan">Rp {{ formatRupiah($total) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Actions Footer -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95"
                data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit"
                id="btnSimpanRencana"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formEditRencanapembiayaan');
        const $errBanner = $form.find('#rencanaErrorBanner');
        const $errText = $form.find('#rencanaErrorText');

        $(".jumlah").maskMoney({
            thousands: '.',
            decimal: ',',
            precision: 0
        });

        function convertToRupiah(number) {
            if (number) {
                var rupiah = "";
                var numberrev = number.toString().split("").reverse().join("");
                for (var i = 0; i < numberrev.length; i++)
                    if (i % 3 == 0) rupiah += numberrev.substr(i, 3) + ".";
                return rupiah.split("", rupiah.length - 1).reverse().join("");
            } else {
                return '0';
            }
        }

        function updateTotalPembiayaan() {
            let total = 0;
            $form.find('.jumlah').each(function() {
                let jumlah = $(this).val().toString().replace(/\./g, '');
                total += parseInt(jumlah) || 0;
            });
            $form.find('#totalrencanapembiayaan').text('Rp ' + convertToRupiah(total));
            $errBanner.addClass('hidden');
        }

        updateTotalPembiayaan();
        $form.find('.jumlah').on('input keyup keydown change', function() {
            updateTotalPembiayaan();
        });

        $form.on('submit', function(e) {
            let total_pembiayaan = parseInt("{{ $jumlah_pembiayaan }}") || 0;
            let totalrencanapembiayaan = 0;
            $form.find('.jumlah').each(function() {
                let jumlah = $(this).val().toString().replace(/\./g, '');
                totalrencanapembiayaan += parseInt(jumlah) || 0;
            });

            if (total_pembiayaan !== totalrencanapembiayaan) {
                e.preventDefault();
                $errText.text(`Total rencana cicilan (Rp ${totalrencanapembiayaan.toLocaleString('id-ID')}) harus sama dengan total pembiayaan (Rp ${total_pembiayaan.toLocaleString('id-ID')}).`);
                $errBanner.removeClass('hidden');
                return false;
            }

            const $btn = $("#btnSimpanRencana");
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
