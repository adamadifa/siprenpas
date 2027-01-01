@extends('layouts.app')
@section('titlepage', 'Detail Pembiayaan')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $margin_nominal = $pembiayaan->jumlah * ($pembiayaan->persentase / 100);
    $jumlah_pembiayaan = $pembiayaan->jumlah + $margin_nominal;
    $total_bayar_akumulasi = $histori->sum('jumlah');
    $sisa_tagihan_total = max(0, $jumlah_pembiayaan - $total_bayar_akumulasi);
    $progressPercent = $jumlah_pembiayaan > 0 ? min(100, round(($total_bayar_akumulasi / $jumlah_pembiayaan) * 100, 1)) : 0;
    $isLunas = $sisa_tagihan_total <= 0;
@endphp

<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-cash-banknote text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Detail Pembiayaan</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Monitoring rincian akad, rencana angsuran cicilan, dan rekam histori pembayaran nasabah
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-[11px] text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-xs"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <a href="{{ route('pembiayaan.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-cash-banknote text-xs"></i>
                    <span>Pembiayaan</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="font-bold text-slate-700">Detail</span>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('pembiayaan.index') }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-arrow-left text-sm"></i>
                    <span>Kembali</span>
                </a>
                <a href="{{ route('anggota.show', Crypt::encrypt($anggota->no_anggota)) }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-user text-sm"></i>
                    <span>Profil Anggota</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= 2. MEMBER HERO CARD ================= -->
    <div class="rounded-xl shadow-xs p-4 text-white" style="background-color: {{ $themeColor1 }};">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
            <!-- Left: Avatar & Identity -->
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="relative shrink-0">
                    @if ($anggota->foto && Storage::disk('public')->exists('/anggota/' . $anggota->foto))
                        <img src="{{ getfotoKaryawan($anggota->foto) }}" alt="{{ $anggota->nama_lengkap }}"
                             class="w-12 h-12 rounded-xl object-cover shadow-xs border-2 border-white/80">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-white text-slate-900 flex items-center justify-center font-black text-lg border-2 border-white/80 shadow-xs">
                            {{ mb_strtoupper(mb_substr($anggota->nama_lengkap, 0, 1)) }}
                        </div>
                    @endif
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
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isLunas ? 'bg-white text-emerald-800' : 'bg-amber-400 text-amber-950' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $isLunas ? 'bg-emerald-600' : 'bg-amber-800' }}"></span>
                            {{ $isLunas ? 'Akad Lunas' : 'Akad Berjalan' }}
                        </span>
                    </div>

                    <div class="flex items-center gap-x-3 gap-y-1 flex-wrap text-[11px] text-white/80 mt-1">
                        <span class="inline-flex items-center gap-1"><i class="ti ti-id text-xs text-white/65"></i> NIK: <strong class="text-white tabular-nums">{{ $anggota->nik ?: '-' }}</strong></span>
                        @if ($anggota->no_hp)
                            <span class="text-white/40">&bull;</span>
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $anggota->no_hp)) }}"
                               target="_blank"
                               class="hover:text-white inline-flex items-center gap-1">
                                <i class="ti ti-brand-whatsapp text-xs"></i>
                                <span class="tabular-nums">{{ $anggota->no_hp }}</span>
                            </a>
                        @endif
                        @if ($anggota->regency_name || $anggota->alamat)
                            <span class="text-white/40">&bull;</span>
                            <span class="inline-flex items-center gap-1 truncate max-w-[260px]"><i class="ti ti-map-pin text-xs text-white/65"></i> {{ $anggota->regency_name ?: $anggota->alamat }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Quick Actions -->
            <div class="flex flex-wrap items-center gap-2 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-white/15">
                <a href="{{ route('pembiayaan.updaterencana', Crypt::encrypt($pembiayaan->no_akad)) }}"
                   id="btnupdateRencana"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3 bg-white/15 hover:bg-white/25 text-white font-bold rounded-lg text-xs border border-white/25 transition active:scale-95 cursor-pointer">
                    <i class="ti ti-refresh text-sm"></i>
                    <span>Update Rencana</span>
                </a>

                @if ($pembiayaan->jmlbayar == 0)
                    <button type="button"
                            id="btnEditrencana"
                            no_akad="{{ Crypt::encrypt($pembiayaan->no_akad) }}"
                            class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3 bg-white/15 hover:bg-white/25 text-white font-bold rounded-lg text-xs border border-white/25 transition active:scale-95 cursor-pointer">
                        <i class="ti ti-edit text-sm"></i>
                        <span>Edit Rencana</span>
                    </button>
                @endif

                @if (!$isLunas)
                    <button type="button"
                            id="btncreateBayar"
                            class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Input Pembayaran</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Akad Metadata Strip -->
        <div class="mt-3.5 pt-3 border-t border-white/15 grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs text-white/85">
            <div class="flex items-center gap-2 min-w-0">
                <i class="ti ti-file-certificate text-white/70 text-base shrink-0"></i>
                <div class="min-w-0">
                    <span class="text-white/70 block text-[10px] font-medium leading-tight">No. Akad</span>
                    <span class="font-bold text-white text-xs truncate block tabular-nums">{{ $pembiayaan->no_akad }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 min-w-0">
                <i class="ti ti-tags text-white/70 text-base shrink-0"></i>
                <div class="min-w-0">
                    <span class="text-white/70 block text-[10px] font-medium leading-tight">Jenis Pembiayaan</span>
                    <span class="font-bold text-white text-xs truncate block">{{ $pembiayaan->jenis_pembiayaan }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 min-w-0">
                <i class="ti ti-calendar-event text-white/70 text-base shrink-0"></i>
                <div class="min-w-0">
                    <span class="text-white/70 block text-[10px] font-medium leading-tight">Tanggal Akad</span>
                    <span class="font-bold text-white text-xs truncate block tabular-nums">{{ DateToIndo($pembiayaan->tanggal) }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 min-w-0">
                <i class="ti ti-shield-check text-white/70 text-base shrink-0"></i>
                <div class="min-w-0">
                    <span class="text-white/70 block text-[10px] font-medium leading-tight">Keperluan & Jaminan</span>
                    <span class="font-bold text-white text-xs truncate block" title="{{ $pembiayaan->keperluan }}">
                        {{ $pembiayaan->keperluan ?: '-' }} ({{ $pembiayaan->jaminan ?: '-' }})
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FINANCIAL METRICS STRIP ================= -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <!-- Metric 1: Pokok -->
        <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider">Pokok Pembiayaan</div>
                <div class="text-base sm:text-lg font-extrabold text-slate-900 tabular-nums mt-0.5">
                    Rp {{ formatRupiah($pembiayaan->jumlah) }}
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5 tabular-nums">
                    Margin <strong class="text-slate-700">{{ $pembiayaan->persentase }}%</strong> &bull; <strong class="text-slate-700">{{ $pembiayaan->jangka_waktu }} Bln</strong>
                </div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-base shrink-0 border border-slate-200/80">
                <i class="ti ti-coin"></i>
            </div>
        </div>

        <!-- Metric 2: Total Tagihan -->
        <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider">Total Tagihan</div>
                <div class="text-base sm:text-lg font-extrabold tabular-nums mt-0.5" style="color: {{ $themeColor1 }};">
                    Rp {{ formatRupiah($jumlah_pembiayaan) }}
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5 tabular-nums truncate">
                    Jasa: Rp {{ formatRupiah($margin_nominal) }}
                </div>
            </div>
            <div class="w-9 h-9 rounded-lg text-white flex items-center justify-center text-base shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-receipt"></i>
            </div>
        </div>

        <!-- Metric 3: Total Terbayar -->
        <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider">Total Terbayar</div>
                    <div class="text-base sm:text-lg font-extrabold text-emerald-700 tabular-nums mt-0.5">
                        Rp {{ formatRupiah($total_bayar_akumulasi) }}
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                    {{ $progressPercent }}%
                </span>
            </div>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2">
                <div class="h-full rounded-full transition-all duration-300" style="width: {{ $progressPercent }}%; background-color: {{ $themeColor1 }};"></div>
            </div>
        </div>

        <!-- Metric 4: Sisa Tagihan -->
        <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider">Sisa Tagihan</div>
                <div class="text-base sm:text-lg font-extrabold {{ $isLunas ? 'text-emerald-700' : 'text-rose-600' }} tabular-nums mt-0.5">
                    Rp {{ formatRupiah($sisa_tagihan_total) }}
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">
                    {{ $isLunas ? 'Semua cicilan lunas' : count($rencana->where('bayar', '<', 'jumlah')) . ' angsuran tersisa' }}
                </div>
            </div>
            <div class="w-9 h-9 rounded-lg {{ $isLunas ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-600 border-rose-200' }} border flex items-center justify-center text-base shrink-0">
                <i class="ti {{ $isLunas ? 'ti-check' : 'ti-alert-circle' }}"></i>
            </div>
        </div>
    </div>

    <!-- ================= 4. RENCANA ANGSURAN & HISTORI PEMBAYARAN TABLES ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

        <!-- Left: Rencana Angsuran Table Card (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-2.5 flex items-center justify-between text-white"
                     style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                            <i class="ti ti-list-check"></i>
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Rencana Angsuran Cicilan</h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                        {{ count($rencana) }} cicilan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                        <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                               style="background-color: {{ $themeColor1 }};">
                            <tr>
                                <th class="py-2 px-3 w-12 text-center text-white/85">Ke</th>
                                <th class="py-2 px-3 text-white/85">Jatuh Tempo</th>
                                <th class="py-2 px-3 text-right text-white/85">Tagihan (Rp)</th>
                                <th class="py-2 px-3 text-right text-white/85">Bayar (Rp)</th>
                                <th class="py-2 px-3 text-right text-white/85">Sisa (Rp)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                            @php $total_rencana = 0; $total_bayar = 0; $total_sisa = 0; @endphp
                            @forelse ($rencana as $d)
                                @php
                                    $bulanCicilan = (int)$d->bulan;
                                    $tahunCicilan = (int)$d->tahun;
                                    if ($bulanCicilan > 12) {
                                        $tahunCicilan += intdiv($bulanCicilan - 1, 12);
                                        $bulanCicilan = (($bulanCicilan - 1) % 12) + 1;
                                    }
                                    $jatuh_tempo = sprintf('%04d-%02d-05', $tahunCicilan, $bulanCicilan);
                                    $sisa_tagihan = $d->jumlah - $d->bayar;
                                    $total_rencana += $d->jumlah;
                                    $total_bayar += $d->bayar;
                                    $total_sisa += $sisa_tagihan;
                                    $isRowLunas = ($sisa_tagihan <= 0);
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors {{ $isRowLunas ? 'bg-emerald-50/25' : '' }}">
                                    <td class="py-1.5 px-3 text-center font-bold text-slate-500 tabular-nums">
                                        {{ $d->cicilan_ke }}
                                    </td>
                                    <td class="py-1.5 px-3 text-slate-700 tabular-nums">
                                        {{ DateToIndo($jatuh_tempo) }}
                                    </td>
                                    <td class="py-1.5 px-3 text-right font-bold text-slate-800 tabular-nums">
                                        {{ formatRupiah($d->jumlah) }}
                                    </td>
                                    <td class="py-1.5 px-3 text-right font-bold text-emerald-700 tabular-nums">
                                        {{ $d->bayar > 0 ? formatRupiah($d->bayar) : '-' }}
                                    </td>
                                    <td class="py-1.5 px-3 text-right font-bold {{ $sisa_tagihan > 0 ? 'text-rose-600' : 'text-slate-400' }} tabular-nums">
                                        {{ formatRupiah($sisa_tagihan) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada rencana angsuran yang digenerate.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($rencana) > 0)
                            <tfoot class="bg-slate-50 font-bold border-t border-slate-200 text-xs text-slate-800">
                                <tr>
                                    <td colspan="2" class="py-2 px-3 text-center uppercase tracking-wider text-[10.5px] text-slate-600">Total</td>
                                    <td class="py-2 px-3 text-right text-slate-900 tabular-nums">{{ formatRupiah($total_rencana) }}</td>
                                    <td class="py-2 px-3 text-right text-emerald-700 tabular-nums">{{ formatRupiah($total_bayar) }}</td>
                                    <td class="py-2 px-3 text-right text-rose-600 tabular-nums">{{ formatRupiah($total_sisa) }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Histori Bayar Table Card (5 cols) -->
        <div class="lg:col-span-5">
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-2.5 flex items-center justify-between text-white"
                     style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                            <i class="ti ti-history"></i>
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Histori Pembayaran</h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                        {{ count($histori) }} data
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                        <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                               style="background-color: {{ $themeColor1 }};">
                            <tr>
                                <th class="py-2 px-3 text-white/85">Tanggal</th>
                                <th class="py-2 px-3 text-right text-white/85">Jumlah (Rp)</th>
                                <th class="py-2 px-3 text-center w-20 text-white/85">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                            @forelse ($histori as $d)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-1.5 px-3 text-slate-700 tabular-nums">
                                        {{ DateToIndo($d->tanggal) }}
                                    </td>
                                    <td class="py-1.5 px-3 text-right font-bold text-emerald-700 tabular-nums">
                                        Rp {{ formatRupiah($d->jumlah) }}
                                    </td>
                                    <td class="py-1.5 px-3 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('pembiayaan.cetakkwitansi', Crypt::encrypt($d->no_transaksi)) }}"
                                               target="_blank"
                                               class="w-[26px] h-[26px] rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200/70 flex items-center justify-center transition active:scale-95"
                                               title="Cetak Kwitansi">
                                                <i class="ti ti-printer text-xs"></i>
                                            </a>

                                            @can('pembiayaan.delete')
                                                @if ($lasttransaksi && $d->no_transaksi == $lasttransaksi->no_transaksi && date('Y-m-d', strtotime($d->created_at)) == date('Y-m-d'))
                                                    <form method="POST" class="inline-flex m-0 p-0 deleteform"
                                                          action="{{ route('pembiayaan.deletebayar', Crypt::encrypt($d->no_transaksi)) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                class="delete-confirm w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                                data-kode="{{ $d->no_transaksi }}"
                                                                title="Hapus Pembayaran">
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
                                    <td colspan="3" class="py-8 text-center text-slate-400 text-xs">Belum ada histori transaksi pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Modals -->
<x-modal-form id="mdlBerita" size="" show="loadmodalberita" title="" icon="ti ti-file-text" />
<x-modal-form id="mdlPembiayaan" size="" show="loadmodalPembiayaan" title="" icon="ti ti-wallet" />
<x-modal-form id="mdlRencanapembiayaan" size="" show="loadrencanapembiayaan" title="" icon="ti ti-edit" />
@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-8 h-8 border-2 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-semibold text-slate-600">Memuat Form...</div>
            </div>
        `;

        $(document).on('click', '.btnShowberita', function(e) {
            e.preventDefault();
            var berita = $(this).attr("berita");
            $("#mdlBerita").modal("show");
            $("#mdlBerita").find(".modal-title").text("Keterangan");
            $("#loadmodalberita").html(`
                <div class="p-3.5 text-slate-800 text-xs leading-relaxed bg-slate-50 rounded-lg border border-slate-200/80">
                    <div class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider mb-1">Isi Berita:</div>
                    <div class="font-medium text-slate-700">${berita || 'Tidak ada keterangan tambahan.'}</div>
                </div>
            `);
        });

        $(document).on('click', '#btncreateBayar', function(e) {
            e.preventDefault();
            let no_akad = "{{ Crypt::encrypt($pembiayaan->no_akad) }}";
            $('#mdlPembiayaan').modal("show");
            $("#loadmodalPembiayaan").html(loading);
            $("#mdlPembiayaan").find(".modal-title").text("Input Pembayaran Angsuran");
            $("#loadmodalPembiayaan").load("/pembiayaan/" + no_akad + "/createbayar");
        });

        $(document).on('click', '#btnEditrencana', function(e) {
            e.preventDefault();
            let no_akad = "{{ Crypt::encrypt($pembiayaan->no_akad) }}";
            $('#mdlRencanapembiayaan').modal("show");
            $("#loadrencanapembiayaan").html(loading);
            $("#mdlRencanapembiayaan").find(".modal-title").text("Edit Rencana Pembayaran");
            $("#loadrencanapembiayaan").load("/pembiayaan/" + no_akad + "/editrencana");
        });

        // Delete Confirm (V2)
        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const kode = $(this).data('kode') || '';

            window.showDeleteConfirm({
                title: 'Hapus Pembayaran?',
                message: 'Data pembayaran terakhir akan dihapus secara permanen dan sisa tagihan akan disesuaikan.',
                itemName: kode ? `Transaksi ${kode}` : 'Pembayaran Terakhir',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
