@extends('layouts.app')
@section('titlepage', 'Simpanan Koperasi')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4" x-data="{ viewMode: '{{ request('view') === 'card' ? 'card' : 'table' }}' }">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <i class="ti ti-piggy-bank text-2xl" style="color: {{ $themeColor1 }};"></i>
                <span>Simpanan Koperasi</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Cari anggota dan buka buku simpanan untuk mencatat transaksi setoran maupun penarikan
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500 flex items-center gap-1">
                    <i class="ti ti-building-bank text-sm"></i>
                    <span>Koperasi</span>
                </span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Simpanan</span>
            </nav>

            @can('jenissimpanan.index')
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('jenissimpanan.index') }}"
                        class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-layers-intersect text-sm"></i>
                        <span>Jenis Simpanan</span>
                    </a>
                </div>
            @endcan
        </div>
    </div>

    <!-- ================= 2. EXECUTIVE STATISTIC STRIP (SOLID THEME) ================= -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        @foreach([
            ['Total Anggota', formatRupiah($total_anggota), 'ti ti-users', 'Terdaftar di Koperasi'],
            ['Anggota Dengan Saldo', formatRupiah($anggota_dengan_saldo), 'ti ti-user-check', 'Memiliki Saldo Aktif'],
            ['Total Simpanan', 'Rp ' . formatRupiah($total_saldo_simpanan), 'ti ti-wallet', 'Akumulasi Saldo Berjalan'],
        ] as [$label, $value, $icon, $sub])
            <div class="rounded-xl p-3.5 text-white shadow-xs flex items-center justify-between gap-3" style="background-color: {{ $themeColor1 }};">
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-white/75">{{ $label }}</div>
                    <div class="text-lg sm:text-xl font-black text-white tracking-tight mt-0.5 truncate tabular-nums">{{ $value }}</div>
                    <div class="text-[10px] text-white/70 mt-0.5">{{ $sub }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-lg shrink-0">
                    <i class="{{ $icon }}"></i>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ================= 3. FILTER & SEARCH TOOLBAR ================= -->
    <form method="GET" action="{{ route('simpanan.index') }}" class="w-full">
        <input type="hidden" name="view" :value="viewMode">
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full">
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                <input type="text"
                    name="nama_lengkap"
                    value="{{ request('nama_lengkap') }}"
                    placeholder="Cari Nama Anggota, No. Anggota, NIK, atau No. HP..."
                    class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:border-emerald-600 transition">
            </div>

            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                    class="flex-1 sm:flex-initial h-[38px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                    style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(request()->filled('nama_lengkap'))
                    <a :href="'?view=' + viewMode"
                        class="h-[38px] px-3 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0"
                        title="Reset Pencarian">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif

                <div class="inline-flex items-center bg-slate-100 p-1 rounded-lg border border-slate-200/80 h-[38px]">
                    <button type="button"
                        @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                        class="h-[28px] px-2.5 rounded-md text-[11px] font-bold inline-flex items-center gap-1 transition cursor-pointer">
                        <i class="ti ti-list text-xs"></i>
                        <span>Tabel</span>
                    </button>
                    <button type="button"
                        @click="viewMode = 'card'"
                        :class="viewMode === 'card' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                        class="h-[28px] px-2.5 rounded-md text-[11px] font-bold inline-flex items-center gap-1 transition cursor-pointer">
                        <i class="ti ti-layout-grid text-xs"></i>
                        <span>Kartu</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- ================= 4. DATA VIEW ================= -->
    @if($anggota->isEmpty())
        <div class="bg-white border border-slate-200/90 rounded-2xl p-10 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                <i class="ti ti-users-minus"></i>
            </div>
            <h4 class="text-sm font-bold text-slate-700">Anggota Tidak Ditemukan</h4>
            <p class="text-xs text-slate-400 mt-1">Tidak ada data anggota yang sesuai dengan kata kunci pencarian.</p>
        </div>
    @else
        <!-- Card View -->
        <div x-show="viewMode === 'card'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
            @foreach($anggota as $d)
                <a href="{{ route('simpanan.show', Crypt::encrypt($d->no_anggota)) }}"
                    class="bg-white border border-slate-200/90 rounded-xl p-3.5 hover:border-emerald-300 hover:shadow-sm transition group flex flex-col justify-between gap-2.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-lg text-white flex items-center justify-center font-black text-sm shrink-0" style="background-color: {{ $themeColor1 }};">
                            {{ mb_strtoupper(mb_substr($d->nama_lengkap, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="text-xs font-extrabold text-slate-900 uppercase truncate group-hover:text-emerald-700 transition m-0">{{ $d->nama_lengkap }}</h2>
                            <span class="text-[11px] font-bold text-slate-400 tabular-nums">{{ $d->no_anggota }}</span>
                        </div>
                        <i class="ti ti-chevron-right text-slate-300 group-hover:text-emerald-600 transition"></i>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-500 border-t border-slate-100 pt-2">
                        <span class="tabular-nums">NIK: {{ $d->nik ?: '-' }}</span>
                        <span class="tabular-nums">{{ $d->no_hp ?: '-' }}</span>
                    </div>
                    <div class="rounded-lg bg-emerald-50/70 border border-emerald-200/70 px-3 py-2 flex items-center justify-between text-xs">
                        <span class="font-semibold text-emerald-900">Saldo Simpanan</span>
                        <strong class="font-black text-emerald-800 tabular-nums">Rp {{ formatRupiah($d->jml_saldo ?? 0) }}</strong>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Table View -->
        <div x-show="viewMode === 'table'" class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white" style="background-color: {{ $themeColor1 }};">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center text-xs font-bold border border-white/20">
                        <i class="ti ti-book-2"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm font-extrabold text-white tracking-tight m-0">Buku Simpanan Anggota</h3>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white border border-white/25">
                        {{ $anggota->total() }} data
                    </span>
                </div>
                <span class="text-[11px] text-white/80 font-medium">Klik anggota untuk melihat mutasi &amp; transaksi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                    <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                        <tr>
                            <th class="py-2 px-3 w-10 text-center text-emerald-100">No</th>
                            <th class="py-2 px-3 text-emerald-100">No. Anggota</th>
                            <th class="py-2 px-3 text-emerald-100">Nama Anggota</th>
                            <th class="py-2 px-3 text-emerald-100">NIK</th>
                            <th class="py-2 px-3 text-emerald-100">Tempat, Tanggal Lahir</th>
                            <th class="py-2 px-3 text-emerald-100">No. HP</th>
                            <th class="py-2 px-3 text-end text-emerald-100">Saldo (Rp)</th>
                            <th class="py-2 px-3 text-center w-20 text-emerald-100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                        @foreach($anggota as $d)
                            @php($url = route('simpanan.show', Crypt::encrypt($d->no_anggota)))
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="py-1.5 px-3 text-center text-slate-400 font-bold">
                                    {{ $anggota->firstItem() + $loop->index }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200/80 tabular-nums">
                                        {{ $d->no_anggota }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3">
                                    <a href="{{ $url }}" class="font-bold text-slate-900 uppercase hover:text-emerald-700 transition">
                                        {{ $d->nama_lengkap }}
                                    </a>
                                </td>
                                <td class="py-1.5 px-3 text-slate-600 tabular-nums">{{ $d->nik ?: '-' }}</td>
                                <td class="py-1.5 px-3 text-slate-600">
                                    {{ $d->tempat_lahir ? $d->tempat_lahir . ', ' : '' }}{{ $d->tanggal_lahir ? DateToIndo($d->tanggal_lahir) : '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-600 tabular-nums">{{ $d->no_hp ?: '-' }}</td>
                                <td class="py-1.5 px-3 text-end font-extrabold text-emerald-700 tabular-nums">
                                    {{ formatRupiah($d->jml_saldo ?? 0) }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <a href="{{ $url }}"
                                        class="w-[26px] h-[26px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center justify-center transition active:scale-95"
                                        title="Buka Buku Simpanan">
                                        <i class="ti ti-book-2 text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($anggota->hasPages() || $anggota->total() > 0)
                <div class="px-4 py-3 border-t border-slate-200/80 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                    <div>
                        Menampilkan <span class="font-bold text-slate-700">{{ $anggota->firstItem() ?? 0 }}</span> - <span class="font-bold text-slate-700">{{ $anggota->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $anggota->total() }}</span> anggota
                    </div>
                    <nav class="flex gap-1 flex-wrap" aria-label="Halaman anggota">
                        @foreach(array_unique([1, ...range(max(1,$anggota->currentPage()-2), min($anggota->lastPage(),$anggota->currentPage()+2)), $anggota->lastPage()]) as $page)
                            @if(!$loop->first && $page > $previous + 1)
                                <span class="px-1.5 py-1 text-slate-400">…</span>
                            @endif
                            <a class="h-[28px] min-w-[28px] px-2 rounded-md text-xs font-bold inline-flex items-center justify-center transition {{ $anggota->currentPage() === $page ? 'text-white shadow-2xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}"
                                @if($anggota->currentPage() === $page) style="background-color: {{ $themeColor1 }};" @endif
                                href="{{ $anggota->url($page) }}"
                                @click.prevent="const url = new URL($el.href); url.searchParams.set('view', viewMode); window.location.assign(url)">{{ $page }}</a>
                            @php($previous = $page)
                        @endforeach
                    </nav>
                </div>
            @endif
        </div>

        <!-- Pagination for Card Mode -->
        <div x-show="viewMode === 'card'" x-cloak class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 pt-1">
            <div>
                Menampilkan <span class="font-bold text-slate-700">{{ $anggota->firstItem() ?? 0 }}</span> - <span class="font-bold text-slate-700">{{ $anggota->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $anggota->total() }}</span> anggota
            </div>
            <nav class="flex gap-1 flex-wrap" aria-label="Halaman anggota">
                @foreach(array_unique([1, ...range(max(1,$anggota->currentPage()-2), min($anggota->lastPage(),$anggota->currentPage()+2)), $anggota->lastPage()]) as $page)
                    @if(!$loop->first && $page > $previousCard + 1)
                        <span class="px-1.5 py-1 text-slate-400">…</span>
                    @endif
                    <a class="h-[28px] min-w-[28px] px-2 rounded-md text-xs font-bold inline-flex items-center justify-center transition {{ $anggota->currentPage() === $page ? 'text-white shadow-2xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}"
                        @if($anggota->currentPage() === $page) style="background-color: {{ $themeColor1 }};" @endif
                        href="{{ $anggota->url($page) }}"
                        @click.prevent="const url = new URL($el.href); url.searchParams.set('view', viewMode); window.location.assign(url)">{{ $page }}</a>
                    @php($previousCard = $page)
                @endforeach
            </nav>
        </div>
    @endif

</div>
@endsection
