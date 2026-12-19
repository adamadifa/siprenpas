@forelse ($historibayar as $d)
    <tr class="hover:bg-emerald-50/40 transition-colors">
        <td class="py-1 px-2.5">
            <span class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-slate-100 text-slate-800 border border-slate-200">
                {{ $d->no_bukti }}
            </span>
        </td>
        <td class="py-1 px-2.5 whitespace-nowrap text-slate-700 font-medium text-[11px]">
            {{ DateToIndo($d->tanggal) }}
        </td>
        <td class="text-end py-1 px-2.5 font-mono font-black text-emerald-700 whitespace-nowrap text-[11px]">
            {{ formatAngka($d->jumlah) }}
        </td>
        <td class="py-1 px-2.5 text-slate-600 text-[11px]">
            {{ $d->keterangan ?: '-' }}
        </td>
        <td class="py-1 px-2.5 whitespace-nowrap text-[11px]">
            <span class="inline-flex items-center gap-1 text-slate-700 font-medium">
                <i class="ti ti-user text-[11px] text-slate-400"></i> {{ $d->name }}
            </span>
        </td>
        <td class="py-1 px-2.5 text-center">
            <div class="inline-flex items-center justify-center gap-1">
                <!-- Detail Kwitansi -->
                <a href="#" class="btnDetailbayar w-[22px] h-[22px] rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs" 
                    no_bukti="{{ Crypt::encrypt($d->no_bukti) }}" title="Lihat Detail Transaksi">
                    <i class="ti ti-file-description text-[11px]"></i>
                </a>

                <!-- Cetak Kwitansi -->
                <a href="{{ route('pembayaranpendidikan.cetak', Crypt::encrypt($d->no_bukti)) }}" 
                    class="btnPrint w-[22px] h-[22px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 flex items-center justify-center transition active:scale-95 shadow-2xs" 
                    target="_blank" title="Cetak Kwitansi">
                    <i class="ti ti-printer text-[11px]"></i>
                </a>

                <!-- Hapus (Only last transaction) -->
                @if ($loop->iteration == 1)
                    <a href="#" class="btnDeletebayar w-[22px] h-[22px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs" 
                        key="{{ Crypt::encrypt($d->no_bukti) }}" title="Hapus Pembayaran Terakhir">
                        <i class="ti ti-trash text-[11px]"></i>
                    </a>
                @endif
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center py-5">
            <div class="flex flex-col items-center justify-center">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-1.5">
                    <i class="ti ti-receipt-off text-xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-700">Belum ada riwayat transaksi pembayaran</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Klik tombol "Input Pembayaran Baru" untuk merekam pembayaran.</p>
            </div>
        </td>
    </tr>
@endforelse
