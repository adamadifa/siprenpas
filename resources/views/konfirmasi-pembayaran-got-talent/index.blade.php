@extends('layouts.app')
@section('titlepage', 'Konfirmasi Pembayaran Got Talent')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
@endphp

@section('content')
<div class="space-y-4">

    {{-- 1. PAGE HEADER & BREADCRUMB --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-receipt-tax text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Konfirmasi Pembayaran Got Talent</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Verifikasi bukti transfer dan pembayaran registrasi peserta Al Amin Got Talent
            </p>
        </div>

        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
            <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                <i class="ti ti-smart-home text-xs"></i> Dashboard
            </a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span>Al Amin Got Talent</span>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span class="font-bold text-slate-800">Konfirmasi Pembayaran</span>
        </nav>
    </div>

    {{-- 2. EXECUTIVE STATISTICS SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        {{-- Total Konfirmasi --}}
        <div class="text-white rounded-xl p-4 shadow-xs hover:shadow-md transition-all relative overflow-hidden flex flex-col justify-between"
             style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
            <div class="absolute -right-2 -bottom-4 text-white/[0.08] pointer-events-none">
                <i class="ti ti-receipt-tax text-[68px]"></i>
            </div>
            <div class="relative z-10 flex items-start justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-300 block truncate">Total Konfirmasi</span>
                    <div class="text-2xl font-extrabold text-white tracking-tight mt-1 flex items-baseline gap-1.5 tabular-nums">
                        <span>{{ $totalKonfirmasi ?? 0 }}</span>
                        <span class="text-[11px] font-medium text-slate-300">transaksi</span>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center text-base shrink-0">
                    <i class="ti ti-receipt-tax"></i>
                </div>
            </div>
            <div class="relative z-10 mt-3 pt-2 border-t border-white/15 text-slate-300 flex items-center justify-between text-[11px]">
                <span>Total pengajuan masuk</span>
                <span class="font-bold text-white">Semua</span>
            </div>
        </div>

        {{-- Menunggu Verifikasi --}}
        <div class="text-white rounded-xl p-4 shadow-xs hover:shadow-md transition-all relative overflow-hidden flex flex-col justify-between"
             style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
            <div class="absolute -right-2 -bottom-4 text-white/[0.08] pointer-events-none">
                <i class="ti ti-clock-hour-4 text-[68px]"></i>
            </div>
            <div class="relative z-10 flex items-start justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-amber-100 block truncate">Menunggu Verifikasi</span>
                    <div class="text-2xl font-extrabold text-white tracking-tight mt-1 flex items-baseline gap-1.5 tabular-nums">
                        <span>{{ $totalPending ?? 0 }}</span>
                        <span class="text-[11px] font-medium text-amber-100">pending</span>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center text-base shrink-0">
                    <i class="ti ti-clock-hour-4"></i>
                </div>
            </div>
            <div class="relative z-10 mt-3 pt-2 border-t border-white/15 text-amber-100 flex items-center justify-between text-[11px]">
                <span>Perlu diperiksa admin</span>
                <span class="font-bold bg-white/20 px-2 py-0.5 rounded-md text-[10px] text-white">Action</span>
            </div>
        </div>

        {{-- Diverifikasi Valid --}}
        <div class="text-white rounded-xl p-4 shadow-xs hover:shadow-md transition-all relative overflow-hidden flex flex-col justify-between"
             style="background: linear-gradient(135deg, {{ $themeColor1 }} 0%, {{ $themeColor2 }} 100%);">
            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
            <div class="absolute -right-2 -bottom-4 text-white/[0.08] pointer-events-none">
                <i class="ti ti-circle-check text-[68px]"></i>
            </div>
            <div class="relative z-10 flex items-start justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-white/80 block truncate">Diverifikasi (Valid)</span>
                    <div class="text-2xl font-extrabold text-white tracking-tight mt-1 flex items-baseline gap-1.5 tabular-nums">
                        <span>{{ $totalDiverifikasi ?? 0 }}</span>
                        <span class="text-[11px] font-medium text-white/75">disetujui</span>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center text-base shrink-0">
                    <i class="ti ti-circle-check"></i>
                </div>
            </div>
            <div class="relative z-10 mt-3 pt-2 border-t border-white/15 text-white/85 flex items-center justify-between text-[11px] tabular-nums">
                <span>Total Dana Valid:</span>
                <span class="font-bold text-white">Rp {{ formatRupiah($totalDanaMasuk ?? 0) }}</span>
            </div>
        </div>

        {{-- Ditolak --}}
        <div class="text-white rounded-xl p-4 shadow-xs hover:shadow-md transition-all relative overflow-hidden flex flex-col justify-between"
             style="background: linear-gradient(135deg, #e11d48 0%, #9f1239 100%);">
            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
            <div class="absolute -right-2 -bottom-4 text-white/[0.08] pointer-events-none">
                <i class="ti ti-circle-x text-[68px]"></i>
            </div>
            <div class="relative z-10 flex items-start justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-rose-100 block truncate">Ditolak / Tidak Valid</span>
                    <div class="text-2xl font-extrabold text-white tracking-tight mt-1 flex items-baseline gap-1.5 tabular-nums">
                        <span>{{ $totalDitolak ?? 0 }}</span>
                        <span class="text-[11px] font-medium text-rose-100">transaksi</span>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center text-base shrink-0">
                    <i class="ti ti-circle-x"></i>
                </div>
            </div>
            <div class="relative z-10 mt-3 pt-2 border-t border-white/15 text-rose-100 flex items-center justify-between text-[11px]">
                <span>Bukti tidak sesuai</span>
                <span class="font-bold text-white">Ditolak</span>
            </div>
        </div>
    </div>

    {{-- 3. FILTER & SEARCH TOOLBAR --}}
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3">
        <form action="{{ route('konfirmasi-pembayaran-got-talent.index') }}" method="GET" class="w-full">
            <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full">
                <div class="flex-1 min-w-0 w-full relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="search"
                           value="{{ Request('search') }}"
                           placeholder="Cari Nama Lengkap, No. Register, atau Email..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                <div class="w-full sm:w-52 shrink-0 relative">
                    <i class="ti ti-filter absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <select name="status"
                            class="w-full h-[36px] pl-9 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ Request('status') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                        <option value="diverifikasi" {{ Request('status') == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                        <option value="ditolak" {{ Request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                    <button type="submit"
                            class="w-full sm:w-auto h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-search text-sm"></i>
                        <span>Cari</span>
                    </button>
                    @if(Request('search') || Request('status'))
                        <a href="{{ route('konfirmasi-pembayaran-got-talent.index') }}"
                           class="h-[36px] w-[36px] bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0"
                           title="Reset Filter">
                            <i class="ti ti-refresh text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- 4. DATA TABLE SECTION --}}
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="9" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-receipt-2 text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Konfirmasi Pembayaran</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 tabular-nums">Total: {{ $konfirmasi->total() }} Data</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-10 text-center">No</th>
                        <th class="py-2 px-3 w-28">Tgl Bayar</th>
                        <th class="py-2 px-3 w-28">No. Register</th>
                        <th class="py-2 px-3">Nama Peserta</th>
                        <th class="py-2 px-3 w-28">Jenjang</th>
                        <th class="py-2 px-3 w-32 text-right">Jumlah</th>
                        <th class="py-2 px-3 w-24">Metode</th>
                        <th class="py-2 px-3 text-center w-24">Status</th>
                        <th class="py-2 px-3 text-center w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                    @forelse ($konfirmasi as $d)
                        <tr class="even:bg-slate-50/50 hover:bg-slate-50 transition-colors">
                            <td class="py-2 px-3 text-center text-slate-400 font-bold text-[11px] tabular-nums">
                                {{ $loop->iteration + ($konfirmasi->currentPage() - 1) * $konfirmasi->perPage() }}
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap tabular-nums">
                                <span class="text-xs text-slate-600 font-medium">
                                    {{ $d->tanggal_pembayaran ? DateToIndo($d->tanggal_pembayaran) : '-' }}
                                </span>
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap tabular-nums">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200/80">
                                    {{ $d->pendaftaran->nomor_register ?? '-' }}
                                </span>
                            </td>

                            <td class="py-2 px-3">
                                <span class="font-bold text-slate-800 text-xs line-clamp-1">
                                    {{ $d->pendaftaran->nama_lengkap ?? '-' }}
                                </span>
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap">
                                @if(!empty($d->pendaftaran->jenjangPendidikan))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10.5px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $d->pendaftaran->jenjangPendidikan->jenjang_pendidikan }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic text-xs">-</span>
                                @endif
                            </td>

                            <td class="py-2 px-3 text-right whitespace-nowrap tabular-nums">
                                <span class="font-bold text-xs text-slate-800">
                                    Rp {{ formatRupiah($d->jumlah_pembayaran) }}
                                </span>
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10.5px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    <i class="ti ti-credit-card text-xs text-slate-500"></i>
                                    <span>{{ ucfirst($d->metode_pembayaran ?? 'Transfer') }}</span>
                                </span>
                            </td>

                            <td class="py-2 px-3 text-center whitespace-nowrap">
                                @if ($d->status == 'pending')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="ti ti-clock-hour-4 text-[10px]"></i>
                                        <span>Pending</span>
                                    </span>
                                @elseif ($d->status == 'diverifikasi')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="ti ti-circle-check text-[10px]"></i>
                                        <span>Diverifikasi</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="ti ti-circle-x text-[10px]"></i>
                                        <span>Ditolak</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-2 px-3 text-center whitespace-nowrap">
                                <a href="{{ route('konfirmasi-pembayaran-got-talent.show', Crypt::encrypt($d->id)) }}"
                                   class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-indigo-50 text-indigo-600 border border-slate-200 hover:border-indigo-200 inline-flex items-center justify-center transition"
                                   title="Lihat Detail &amp; Verifikasi">
                                    <i class="ti ti-eye text-sm"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 text-2xl mb-2.5">
                                        <i class="ti ti-receipt-off"></i>
                                    </div>
                                    <p class="font-bold text-slate-700 text-xs sm:text-sm">Belum Ada Data Konfirmasi Pembayaran</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Belum ada peserta yang mengunggah bukti pembayaran atau data tidak cocok dengan filter.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($konfirmasi->hasPages())
            <div class="px-4 py-3 bg-slate-50/70 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="text-[11px] text-slate-500 tabular-nums">
                    Menampilkan <span class="font-bold text-slate-800">{{ $konfirmasi->firstItem() }}</span> - <span class="font-bold text-slate-800">{{ $konfirmasi->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ $konfirmasi->total() }}</span> data
                </div>
                <div>
                    {{ $konfirmasi->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
