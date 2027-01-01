@php
    $summary = $summary ?? false;
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
    <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
        <div class="flex items-center gap-1.5">
            <i class="ti ti-history text-sm"></i>
            <h6 class="text-xs font-extrabold text-white tracking-tight m-0">
                {{ $summary ? 'Transaksi Terbaru' : 'Saldo Saat Ini · Rp ' . formatRupiah($saldo_simpanan->jumlah ?? 0) }}
            </h6>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
            <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                <tr>
                    <th class="py-1.5 px-3 text-emerald-100">Tanggal</th>
                    <th class="py-1.5 px-3 text-emerald-100">{{ $summary ? 'Jenis Simpanan' : 'No. Transaksi' }}</th>
                    <th class="py-1.5 px-3 text-emerald-100">Transaksi</th>
                    <th class="py-1.5 px-3 text-end text-emerald-100">Nominal (Rp)</th>
                    @unless($summary)
                        <th class="py-1.5 px-3 text-end text-emerald-100">Saldo Total (Rp)</th>
                    @endunless
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700 bg-white">
                @forelse($mutasi as $d)
                    @php($deposit = in_array($d->jenis_transaksi, ['S','D']))
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-1.5 px-3 text-slate-600">{{ DateToIndo($d->tanggal) }}</td>
                        <td class="py-1.5 px-3 font-semibold text-slate-800">{{ $summary ? $d->jenis_simpanan : $d->no_transaksi }}</td>
                        <td class="py-1.5 px-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $deposit ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-rose-50 text-rose-700 border border-rose-200/80' }}">
                                {{ $deposit ? 'Setoran' : 'Penarikan' }}
                            </span>
                        </td>
                        <td class="py-1.5 px-3 text-end font-bold tabular-nums {{ $deposit ? 'text-emerald-700' : 'text-rose-600' }}">
                            {{ $deposit ? '+' : '−' }} {{ formatRupiah($d->jumlah) }}
                        </td>
                        @unless($summary)
                            <td class="py-1.5 px-3 text-end font-bold text-slate-900 tabular-nums">{{ formatRupiah($d->saldo) }}</td>
                        @endunless
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $summary ? 4 : 5 }}" class="py-8 text-center text-slate-400 text-xs">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
