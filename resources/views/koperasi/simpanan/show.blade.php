@extends('layouts.app')
@section('titlepage', 'Buku Simpanan Anggota')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <i class="ti ti-book-2 text-2xl" style="color: {{ $themeColor1 }};"></i>
                <span>Buku Simpanan Anggota</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Ringkasan saldo saat ini dan riwayat mutasi transaksi simpanan per periode
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <a href="{{ route('simpanan.index') }}" class="hover:text-slate-700 transition">Simpanan</a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Buku</span>
            </nav>

            <a href="{{ route('simpanan.index') }}"
                class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95">
                <i class="ti ti-arrow-left text-sm"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- ================= 2. MEMBER HERO CARD ================= -->
    <div class="rounded-xl p-4 text-white shadow-xs" style="background-color: {{ $themeColor1 }};">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="relative shrink-0">
                    <div class="w-12 h-12 rounded-xl bg-white text-slate-900 flex items-center justify-center font-black text-lg border-2 border-white/80 shadow-xs">
                        {{ mb_strtoupper(mb_substr($anggota->nama_lengkap, 0, 1)) }}
                    </div>
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-400 border-2 border-white flex items-center justify-center text-emerald-950 text-[8px] font-black">
                        <i class="ti ti-check"></i>
                    </span>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ route('anggota.show', Crypt::encrypt($anggota->no_anggota)) }}"
                            class="text-base font-black text-white uppercase tracking-tight hover:underline truncate">
                            {{ $anggota->nama_lengkap }}
                        </a>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-white/15 text-white border border-white/25 tabular-nums">
                            {{ $anggota->no_anggota }}
                        </span>
                    </div>
                    <div class="flex items-center gap-x-3 gap-y-1 flex-wrap text-[11px] text-white/80 mt-1">
                        <span class="inline-flex items-center gap-1"><i class="ti ti-id text-xs text-white/65"></i> NIK: <strong class="text-white tabular-nums">{{ $anggota->nik ?: '-' }}</strong></span>
                        @if($anggota->no_hp)
                            <span class="text-white/40">&bull;</span>
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $anggota->no_hp)) }}" target="_blank" class="hover:text-white inline-flex items-center gap-1">
                                <i class="ti ti-brand-whatsapp text-xs"></i>
                                <span class="tabular-nums">{{ $anggota->no_hp }}</span>
                            </a>
                        @endif
                        @if($anggota->regency_name || $anggota->alamat)
                            <span class="text-white/40">&bull;</span>
                            <span class="inline-flex items-center gap-1 truncate max-w-[260px]"><i class="ti ti-map-pin text-xs text-white/65"></i> {{ $anggota->regency_name ?: $anggota->alamat }}</span>
                        @endif
                    </div>
                </div>
            </div>

            @can('simpanan.create')
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                        class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer"
                        data-dialog-title="Input Setoran"
                        data-url="{{ route('simpanan.create', [Crypt::encrypt($anggota->no_anggota), 'S']) }}">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Setoran</span>
                    </button>
                    <button type="button"
                        class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white/15 hover:bg-white/25 text-white border border-white/25 font-bold rounded-lg text-xs transition active:scale-95 cursor-pointer"
                        data-dialog-title="Input Penarikan"
                        data-url="{{ route('simpanan.create', [Crypt::encrypt($anggota->no_anggota), 'T']) }}">
                        <i class="ti ti-minus text-sm"></i>
                        <span>Penarikan</span>
                    </button>
                </div>
            @endcan
        </div>
    </div>

    <!-- ================= 3. BALANCES STRIP ================= -->
    @include('koperasi.simpanan.balances', ['total' => $saldosimpanan->total_saldo ?? 0])

    <!-- ================= 4. PERIOD FILTER TOOLBAR ================= -->
    <form method="GET" class="w-full bg-white border border-slate-200/90 rounded-xl p-2 shadow-2xs">
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['dari' => ['Dari Tanggal', now()->subDays(30)], 'sampai' => ['Sampai Tanggal', now()]] as $key => [$label, $date])
                <div class="relative flex-1 min-w-[160px]">
                    <i class="ti ti-calendar text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                    <input type="text" name="{{ $key }}" aria-label="{{ $label }}"
                        value="{{ request($key, $date->toDateString()) }}" readonly placeholder="{{ $label }}"
                        class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/60 border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition cursor-pointer">
                </div>
            @endforeach
            <button type="submit"
                class="h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-search text-sm"></i>
                <span>Tampilkan</span>
            </button>
            @if(request()->hasAny(['dari', 'sampai']))
                <a href="{{ url()->current() }}"
                    class="h-[36px] px-3 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center"
                    title="Reset Periode">
                    <i class="ti ti-refresh text-sm"></i>
                </a>
            @endif
        </div>
    </form>

    <!-- ================= 5. MUTASI TABLE ================= -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-4 py-3 flex items-center justify-between gap-2 text-white" style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center text-xs font-bold border border-white/20">
                    <i class="ti ti-history"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-extrabold text-white tracking-tight m-0">Mutasi Simpanan</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white border border-white/25">
                    {{ $simpanan->count() }} transaksi
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 text-emerald-100">No. Transaksi</th>
                        <th class="py-2 px-3 text-emerald-100">Tanggal</th>
                        <th class="py-2 px-3 text-emerald-100">Jenis</th>
                        <th class="py-2 px-3 text-emerald-100">Keterangan</th>
                        <th class="py-2 px-3 text-emerald-100">Petugas</th>
                        <th class="py-2 px-3 text-end text-emerald-100">Setoran (Rp)</th>
                        <th class="py-2 px-3 text-end text-emerald-100">Penarikan (Rp)</th>
                        <th class="py-2 px-3 text-end text-emerald-100">Saldo (Rp)</th>
                        <th class="py-2 px-3 text-center text-emerald-100">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 bg-white">
                    <tr class="bg-slate-50/90 font-bold text-slate-800">
                        <td colspan="7" class="py-2 px-3 text-[11px] uppercase tracking-wider text-slate-600">Saldo Awal Periode</td>
                        <td class="py-2 px-3 text-end font-extrabold text-slate-900 tabular-nums">{{ formatRupiah($saldo_awal) }}</td>
                        <td></td>
                    </tr>
                    @forelse($simpanan as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3">
                                <span class="px-1.5 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200 tabular-nums">
                                    {{ $d->no_transaksi }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-slate-600">{{ DateToIndo($d->tanggal) }}</td>
                            <td class="py-1.5 px-3" title="{{ $d->jenis_simpanan }}">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                    {{ $d->kode_simpanan }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3">
                                <button type="button" class="block max-w-[180px] truncate hover:underline text-left text-slate-600 cursor-pointer"
                                    data-dialog-title="Keterangan Transaksi" data-note="{{ $d->berita }}">
                                    {{ $d->berita ?: '-' }}
                                </button>
                            </td>
                            <td class="py-1.5 px-3 text-slate-600">{{ $d->name ?: '-' }}</td>
                            <td class="py-1.5 px-3 text-end font-bold text-emerald-700 tabular-nums">
                                {{ $d->jenis_transaksi === 'S' ? formatRupiah($d->jumlah) : '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-end font-bold text-rose-600 tabular-nums">
                                {{ $d->jenis_transaksi === 'T' ? formatRupiah($d->jumlah) : '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-end font-extrabold text-slate-900 tabular-nums">
                                {{ formatRupiah($d->saldo) }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="inline-flex items-center justify-center gap-1">
                                    @can('simpanan.create')
                                        <a href="{{ route('simpanan.cetakkwitansi', Crypt::encrypt($d->no_transaksi)) }}"
                                            target="_blank" rel="noopener"
                                            class="w-[26px] h-[26px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center justify-center transition active:scale-95"
                                            title="Cetak Kuitansi">
                                            <i class="ti ti-printer text-xs"></i>
                                        </a>
                                    @endcan
                                    <button type="button"
                                        class="w-[26px] h-[26px] rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                        title="Lihat Keterangan"
                                        data-dialog-title="Keterangan Transaksi"
                                        data-note="{{ $d->berita }}">
                                        <i class="ti ti-message text-xs"></i>
                                    </button>
                                    @can('simpanan.delete')
                                        @if($lasttransaksi && $d->no_transaksi == $lasttransaksi->no_transaksi && $d->tanggal == date('Y-m-d'))
                                            <form class="inline m-0" method="POST" action="{{ route('simpanan.delete', Crypt::encrypt($d->no_transaksi)) }}"
                                                onsubmit="event.preventDefault(); window.showDeleteConfirm({title:'Hapus Transaksi Terakhir?', itemName:this.dataset.id, itemSub:this.dataset.amount, warningNote:'Saldo simpanan akan disesuaikan kembali.', onConfirm:()=>this.submit()})"
                                                data-id="{{ $d->no_transaksi }}" data-amount="Rp {{ formatRupiah($d->jumlah) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                    title="Hapus Transaksi">
                                                    <i class="ti ti-trash text-xs"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">
                                <i class="ti ti-receipt-off text-2xl block mb-1"></i>
                                <span class="text-xs font-semibold">Tidak ada transaksi pada periode ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('koperasi.simpanan.dialog', ['owner' => $anggota->nama_lengkap . ' · ' . $anggota->no_anggota])
</div>
@endsection
