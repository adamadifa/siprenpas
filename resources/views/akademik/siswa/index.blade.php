@extends('layouts.app')
@section('titlepage', 'Data Siswa')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
    $isU06 = auth()->user()->kode_unit == 'U06';
    $totalSiswa = $stats['total_siswa'] ?? 0;
    $lakiPersen = $totalSiswa > 0 ? round((($stats['total_laki'] ?? 0) / $totalSiswa) * 100) : 0;
    $perempuanPersen = $totalSiswa > 0 ? round((($stats['total_perempuan'] ?? 0) / $totalSiswa) * 100) : 0;
    $kelasPersen = $totalSiswa > 0 ? round((($stats['sudah_kelas'] ?? 0) / $totalSiswa) * 100) : 0;
    $rfidPersen = $totalSiswa > 0 ? round((($stats['rfid_ready'] ?? 0) / $totalSiswa) * 100) : 0;
    $hasFilter = Request('nama_lengkap') || Request('kode_unit') || Request('tingkat') || Request('kode_kelas') || Request('kode_ta');
@endphp

@section('content')
<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ti ti-school text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Siswa Akademik</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Manajemen data siswa aktif berdasarkan pembiayaan, rombongan belajar (kelas), dan integrasi kartu RFID
            </p>
        </div>

        <!-- Right Side: Breadcrumb -->
        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500 flex items-center gap-1">
                    <i class="ti ti-school text-sm"></i>
                    <span>Akademik</span>
                </span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Data Siswa</span>
            </nav>
        </div>
    </div>

    <!-- ================= 2. STATISTIC CARDS STRIP (SOLID) ================= -->
    <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
         style="background-color: {{ $themeColor1 }};">
        <div class="grid grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
            <!-- Total Siswa Aktif -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Siswa Aktif</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($totalSiswa) }}</span>
                    <span class="text-[10px] text-white/60 block">TA: {{ $tahun_ajaran->tahun_ajaran ?? '-' }} (100%)</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-school text-3xl"></i>
                </div>
            </div>

            <!-- Santriwan (L) -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Santriwan (L)</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($stats['total_laki'] ?? 0) }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $lakiPersen }}% proporsi putra</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-gender-male text-3xl"></i>
                </div>
            </div>

            <!-- Santriwati (P) -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Santriwati (P)</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($stats['total_perempuan'] ?? 0) }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $perempuanPersen }}% proporsi putri</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-gender-female text-3xl"></i>
                </div>
            </div>

            <!-- Sudah Kelas -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Sudah Kelas</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($stats['sudah_kelas'] ?? 0) }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $kelasPersen }}% (belum: {{ number_format($stats['belum_kelas'] ?? 0) }})</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-door-enter text-3xl"></i>
                </div>
            </div>

            <!-- Smart Card RFID -->
            <div class="col-span-2 lg:col-span-1 p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Smart Card RFID</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($stats['rfid_ready'] ?? 0) }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $rfidPersen }}% terpasang RFID</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-id-badge text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 2B. INTERACTIVE UNIT DISTRIBUTION STRIP (SOLID SECONDARY) ================= -->
    @if ($isU06 && $rekap_unit->count() > 0)
        <div class="rounded-xl shadow-xs text-white p-3.5 sm:p-4 relative overflow-hidden"
             style="background-color: {{ $themeColor2 }};">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2.5 mb-3 border-b border-white/15">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-white/15 border border-white/20 text-white flex items-center justify-center text-sm font-bold">
                        <i class="ti ti-layout-grid"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white leading-tight">
                            Distribusi Santri per Unit Pendidikan
                        </h3>
                        <p class="text-[11px] text-white/75">Klik unit di bawah untuk memfilter data santri secara instan</p>
                    </div>
                </div>

                @if(Request('kode_unit'))
                    <a href="{{ route('akademiksiswa.index', array_merge(request()->except('kode_unit', 'page'))) }}"
                       class="inline-flex items-center gap-1.5 h-[30px] px-3 rounded-lg bg-white text-slate-800 text-xs font-bold transition hover:bg-slate-100 active:scale-95">
                        <i class="ti ti-filter-off text-sm"></i>
                        <span>Reset Filter Unit</span>
                    </a>
                @else
                    <span class="text-[11px] font-bold text-white bg-white/15 border border-white/20 px-2.5 py-1 rounded-lg font-mono tabular-nums">
                        Total: {{ number_format($totalSiswa) }} Santri
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2">
                @php
                    $unitIcons = [
                        'U01' => 'ti-mood-smile',
                        'U02' => 'ti-school',
                        'U03' => 'ti-book-2',
                        'U04' => 'ti-building-community',
                        'U05' => 'ti-certificate',
                    ];
                @endphp

                @foreach ($rekap_unit as $r)
                    @php
                        $icon = $unitIcons[$r->kode_unit] ?? 'ti-school';
                        $persen = $totalSiswa > 0 ? round(($r->jumlah / $totalSiswa) * 100, 1) : 0;
                        $isSelected = Request('kode_unit') == $r->kode_unit;
                    @endphp
                    <a href="{{ route('akademiksiswa.index', array_merge(request()->query(), ['kode_unit' => $isSelected ? '' : $r->kode_unit, 'page' => 1])) }}"
                       class="p-2.5 rounded-lg transition-all duration-150 cursor-pointer group flex flex-col justify-between border {{ $isSelected ? 'bg-white/25 border-white/50 shadow-xs' : 'bg-white/10 border-white/15 hover:bg-white/15' }}"
                       title="Klik untuk memfilter unit {{ $r->nama_unit }}">
                        <div class="flex items-center justify-between gap-1.5">
                            <span class="text-[10.5px] font-bold uppercase tracking-wider text-white/90 truncate">
                                {{ $r->nama_unit }}
                            </span>
                            <span class="px-1.5 py-0.5 rounded text-[9.5px] font-mono font-bold {{ $isSelected ? 'bg-white text-slate-900' : 'bg-white/15 text-white' }}">
                                {{ $isSelected ? 'Aktif' : $r->kode_unit }}
                            </span>
                        </div>
                        <div class="mt-1.5 flex items-baseline justify-between">
                            <span class="text-lg font-black text-white font-mono tabular-nums">{{ number_format($r->jumlah) }}</span>
                            <span class="text-[10px] font-bold text-white/80 font-mono">{{ $persen }}%</span>
                        </div>
                        <div class="w-full h-1 bg-black/20 rounded-full overflow-hidden mt-1.5">
                            <div class="h-full bg-white/90 rounded-full" style="width: {{ min(100, max(4, $persen)) }}%"></div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- ================= 3. FILTER TOOLBAR & VIEW SWITCHER ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <form action="{{ route('akademiksiswa.index') }}" method="GET" class="flex flex-col lg:flex-row items-center gap-2 w-full">
            <!-- Search Input -->
            <div class="flex-1 min-w-0 w-full relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-search text-sm"></i>
                </div>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ Request('nama_lengkap') }}"
                       placeholder="Cari Nama / NIS / NISN / No. Daftar / RFID..."
                       class="w-full h-[34px] pl-8 pr-4 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
            </div>

            <!-- Unit Filter (If U06) -->
            @if ($isU06)
                <div class="w-full lg:w-44 shrink-0 relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                        <i class="ti ti-building text-sm"></i>
                    </div>
                    <select name="kode_unit" id="kode_unit_search"
                            class="w-full h-[34px] appearance-none pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                        <option value="">Semua Unit</option>
                        @foreach ($unit as $d)
                            <option value="{{ $d->kode_unit }}" {{ Request('kode_unit') == $d->kode_unit ? 'selected' : '' }}>
                                {{ $d->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400">
                        <i class="ti ti-chevron-down text-xs"></i>
                    </div>
                </div>
            @endif

            <!-- Tingkat Filter -->
            <div class="w-full lg:w-32 shrink-0 relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-chart-bar text-sm"></i>
                </div>
                <select name="tingkat" id="tingkat"
                        class="w-full h-[34px] appearance-none pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">Tingkat</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400">
                    <i class="ti ti-chevron-down text-xs"></i>
                </div>
            </div>

            <!-- Kelas Filter -->
            <div class="w-full lg:w-32 shrink-0 relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-door-enter text-sm"></i>
                </div>
                <select name="kode_kelas" id="kode_kelas_search"
                        class="w-full h-[34px] appearance-none pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">Kelas</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400">
                    <i class="ti ti-chevron-down text-xs"></i>
                </div>
            </div>

            <!-- Tahun Ajaran Filter -->
            <div class="w-full lg:w-40 shrink-0 relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-calendar text-sm"></i>
                </div>
                <select name="kode_ta" id="kode_ta_search"
                        class="w-full h-[34px] appearance-none pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">Tahun Ajaran</option>
                    @foreach ($tahunajaran as $d)
                        <option value="{{ $d->kode_ta }}"
                            @if(!empty(Request('kode_ta')))
                                {{ Request('kode_ta') == $d->kode_ta ? 'selected' : '' }}
                            @else
                                {{ $d->kode_ta == ($tahun_ajaran->kode_ta ?? '') ? 'selected' : '' }}
                            @endif
                        >
                            {{ $d->tahun_ajaran }}
                        </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400">
                    <i class="ti ti-chevron-down text-xs"></i>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full lg:w-auto">
                <button type="submit"
                        class="flex-1 lg:flex-none h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                        style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if($hasFilter)
                    <a href="{{ route('akademiksiswa.index') }}"
                       class="h-[34px] w-[34px] shrink-0 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 inline-flex items-center justify-center transition active:scale-95"
                       title="Reset Filter">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Info & View Switcher -->
        <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->firstItem() ?? 0 }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->total() }}</strong> siswa
            </div>

            <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80">
                <button type="button"
                        @click="viewMode = 'list'"
                        :class="viewMode === 'list' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-700 font-semibold'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] transition cursor-pointer">
                    <i class="ti ti-layout-list text-xs"></i>
                    <span>Kartu</span>
                </button>
                <button type="button"
                        @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-700 font-semibold'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] transition cursor-pointer">
                    <i class="ti ti-table text-xs"></i>
                    <span>Tabel</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= 4A. COMPACT FULL-WIDTH CARDS VIEW ================= -->
    <div x-show="viewMode === 'list'" class="space-y-2.5">
        @forelse ($pendaftaran as $d)
            <div class="bg-white border border-slate-200/80 hover:border-emerald-300/90 rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <!-- Left: Identity & Details -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="hidden sm:flex w-7 h-7 rounded-lg bg-slate-100/90 text-slate-500 text-xs font-mono font-bold items-center justify-center shrink-0 tabular-nums">
                            {{ $loop->iteration + $pendaftaran->firstItem() - 1 }}
                        </div>

                        <!-- Photo Thumbnail with Gender Dot -->
                        <div class="relative shrink-0">
                            @if (!empty($d->foto_pendaftaran) && Storage::disk('public')->exists('photos/pendaftaran/' . $d->foto_pendaftaran))
                                <img src="{{ asset('storage/photos/pendaftaran/' . $d->foto_pendaftaran) }}" alt="{{ $d->nama_lengkap }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200/80 shadow-2xs">
                            @else
                                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center font-extrabold text-sm shadow-2xs"
                                     style="color: {{ $themeColor1 }};">
                                    {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                            @if($d->jenis_kelamin == 'L')
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-blue-600 ring-2 ring-white flex items-center justify-center text-white text-[8px]" title="Laki-laki">
                                    <i class="ti ti-gender-male"></i>
                                </span>
                            @else
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-rose-500 ring-2 ring-white flex items-center justify-center text-white text-[8px]" title="Perempuan">
                                    <i class="ti ti-gender-female"></i>
                                </span>
                            @endif
                        </div>

                        <!-- 2-Line Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h4 class="text-sm font-bold text-slate-900 truncate max-w-[220px] sm:max-w-xs md:max-w-sm" title="{{ $d->nama_lengkap }}">
                                    {{ textCamelCase($d->nama_lengkap) }}
                                </h4>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->nama_unit }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/70 inline-flex items-center gap-1">
                                    <i class="ti ti-chart-bar text-xs"></i>
                                    <span>Tingkat {{ $d->tingkat }}</span>
                                </span>
                                @if(!empty($d->nama_kelas))
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 bg-teal-50 text-teal-700 border border-teal-200/80">
                                        <i class="ti ti-door-enter text-xs"></i>
                                        <span>Kelas {{ $d->nama_kelas }}</span>
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200/80">
                                        <i class="ti ti-alert-circle text-xs"></i>
                                        <span>Belum Ada Kelas</span>
                                    </span>
                                @endif
                                @if(!empty($d->rfid_code))
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80 inline-flex items-center gap-1">
                                        <i class="ti ti-id-badge text-xs"></i>
                                        <span>RFID: {{ $d->rfid_code }}</span>
                                    </span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200/80 inline-flex items-center gap-1">
                                        <i class="ti ti-id-badge-2 text-xs"></i>
                                        <span>Belum RFID</span>
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-1 text-[11px] text-slate-500">
                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                    <span class="text-slate-400">No. Daftar:</span>
                                    <span class="font-mono font-bold text-slate-700">{{ $d->no_pendaftaran }}</span>
                                </span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                    <span class="text-slate-400">ID:</span>
                                    <span class="font-mono font-bold text-emerald-800">{{ $d->id_siswa }}</span>
                                </span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                    <span class="text-slate-400">NISN/NIS:</span>
                                    <span class="font-semibold text-slate-700">{{ $d->nisn ?: '-' }} / {{ $d->nis ?: '-' }}</span>
                                </span>
                                @if(!empty($d->tanggal_lahir))
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-cake text-slate-400"></i>
                                        <span>{{ !empty($d->tempat_lahir) ? $d->tempat_lahir . ', ' : '' }}{{ DateToIndo($d->tanggal_lahir) }}</span>
                                    </span>
                                @endif
                                @if(!empty($d->desa) || !empty($d->kecamatan))
                                    <span class="inline-flex items-center gap-1 text-slate-500 truncate max-w-[200px] sm:max-w-xs">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-map-pin text-slate-400"></i>
                                        <span class="truncate">{{ $d->desa ? $d->desa . ', ' : '' }}{{ $d->kecamatan ?? '' }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right: Action Buttons Toolbar -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        @can('pendaftaran.edit')
                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-200 hover:border-amber-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95 btnRfid cursor-pointer"
                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                    nama_siswa="{{ $d->nama_lengkap }}"
                                    rfid_code="{{ $d->rfid_code ?? '' }}"
                                    title="{{ !empty($d->rfid_code) ? 'Edit Smart Card RFID' : 'Tambah Kartu RFID' }}">
                                <i class="ti ti-id-badge text-sm {{ !empty($d->rfid_code) ? 'text-blue-600' : 'text-amber-600' }}"></i>
                                <span class="hidden sm:inline">{{ !empty($d->rfid_code) ? 'RFID' : 'Set RFID' }}</span>
                            </button>
                        @endcan

                        @can('pendaftaran.show')
                            <a href="{{ route('pendaftaran.cetak-id-card', Crypt::encrypt($d->no_pendaftaran)) }}"
                               target="_blank"
                               class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95"
                               title="Cetak Kartu Siswa / ID Card">
                                <i class="ti ti-printer text-sm text-indigo-600"></i>
                                <span class="hidden sm:inline">ID Card</span>
                            </a>

                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95 btnShow cursor-pointer"
                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                    title="Lihat Detail Data Siswa">
                                <i class="ti ti-file-description text-sm text-blue-600"></i>
                                <span class="hidden sm:inline">Detail</span>
                            </button>
                        @endcan

                        @can('pendaftaran.edit')
                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95 btnEdit cursor-pointer"
                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                    title="Edit Data Pendaftaran Siswa">
                                <i class="ti ti-edit text-sm text-emerald-600"></i>
                                <span class="hidden sm:inline">Edit</span>
                            </button>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/80 rounded-xl p-12 text-center shadow-2xs">
                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-2.5 text-xl border border-slate-200">
                    <i class="ti ti-users-off"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Data Siswa</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                    Data siswa tidak ditemukan untuk kriteria filter yang Anda pilih. Silakan sesuaikan unit, tingkat, kelas, atau kata kunci pencarian.
                </p>
                <a href="{{ route('akademiksiswa.index') }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 hover:opacity-90"
                   style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-refresh text-sm"></i>
                    <span>Reset Filter Pencarian</span>
                </a>
            </div>
        @endforelse
    </div>

    <!-- ================= 4B. TABLE VIEW (2-ROW SOLID HEADER) ================= -->
    <div x-show="viewMode === 'table'" x-cloak class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="9" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-school text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Siswa Akademik</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 font-mono tabular-nums">
                                    {{ $pendaftaran->total() }} data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-10 text-center">No</th>
                        <th class="py-2 px-3">No. Daftar</th>
                        <th class="py-2 px-3">ID Siswa</th>
                        <th class="py-2 px-3 min-w-[180px]">Nama Lengkap</th>
                        <th class="py-2 px-3">Unit</th>
                        <th class="py-2 px-3 text-center">Tingkat</th>
                        <th class="py-2 px-3">Kelas</th>
                        <th class="py-2 px-3">RFID</th>
                        <th class="py-2 px-3 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700 font-medium bg-white">
                    @forelse ($pendaftaran as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono tabular-nums text-slate-500">
                                {{ $loop->iteration + $pendaftaran->firstItem() - 1 }}
                            </td>
                            <td class="py-1.5 px-3 font-mono font-bold text-slate-800">
                                {{ $d->no_pendaftaran }}
                            </td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">
                                {{ $d->id_siswa }}
                            </td>
                            <td class="py-1.5 px-3 font-bold text-slate-900">
                                {{ textCamelCase($d->nama_lengkap) }}
                            </td>
                            <td class="py-1.5 px-3 text-slate-700">
                                {{ $d->nama_unit }}
                            </td>
                            <td class="py-1.5 px-3 text-center font-mono font-bold text-slate-700">
                                {{ $d->tingkat }}
                            </td>
                            <td class="py-1.5 px-3">
                                @if(!empty($d->nama_kelas))
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200/80">
                                        {{ $d->nama_kelas }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">
                                {{ $d->rfid_code ?: '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('pendaftaran.edit')
                                        <button type="button"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 inline-flex items-center justify-center transition active:scale-95 btnRfid cursor-pointer"
                                                no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                                nama_siswa="{{ $d->nama_lengkap }}"
                                                rfid_code="{{ $d->rfid_code ?? '' }}"
                                                title="Atur RFID">
                                            <i class="ti ti-id-badge text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('pendaftaran.show')
                                        <a href="{{ route('pendaftaran.cetak-id-card', Crypt::encrypt($d->no_pendaftaran)) }}"
                                           target="_blank"
                                           class="w-6 h-6 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 inline-flex items-center justify-center transition active:scale-95"
                                           title="Cetak ID Card">
                                            <i class="ti ti-printer text-xs"></i>
                                        </a>
                                        <button type="button"
                                                class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 inline-flex items-center justify-center transition active:scale-95 btnShow cursor-pointer"
                                                no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                                title="Detail Siswa">
                                            <i class="ti ti-eye text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('pendaftaran.edit')
                                        <button type="button"
                                                class="w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center justify-center transition active:scale-95 btnEdit cursor-pointer"
                                                no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                                title="Edit Siswa">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">
                                <i class="ti ti-users-off text-2xl block mb-1"></i>
                                <span class="text-xs font-semibold">Belum ada data siswa</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($pendaftaran->hasPages())
        <div class="bg-white border border-slate-200/80 rounded-xl p-3 shadow-2xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->firstItem() }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->total() }}</strong> total data
            </div>
            <div>
                {{ $pendaftaran->links('vendor.pagination.custom-tailwind') }}
            </div>
        </div>
    @endif

</div>

<!-- ================= MODALS ================= -->
<x-modal-form id="modal" size="modal-xl" show="loadmodal" title="" icon="ti ti-user" />
<x-modal-form id="modalSekolah" size="modal-md" show="loadmodal" title="" icon="ti ti-school" />
<x-modal-form id="modalRfid" size="modal-md" show="loadmodalRfid" title="Atur Smart Card RFID" icon="ti ti-id-badge" />

@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-8 text-center bg-white">
                <div class="w-8 h-8 border-3 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <p class="text-xs font-bold text-slate-700">Memuat Formulir...</p>
            </div>
        `;

        // Edit Pendaftaran Modal
        $(document).on("click", ".btnEdit", function(e) {
            e.preventDefault();
            const no_pendaftaran = $(this).attr("no_pendaftaran");
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $("#modal").find(".modal-title").text("Edit Data Siswa / Pendaftaran");
            $("#loadmodal").load(`/pendaftaran/${no_pendaftaran}/edit`);
        });

        // Detail Pendaftaran Modal
        $(document).on("click", ".btnShow", function(e) {
            e.preventDefault();
            const no_pendaftaran = $(this).attr("no_pendaftaran");
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $("#modal").find(".modal-title").text("Detail Data Siswa / Pendaftaran");
            $("#loadmodal").load(`/pendaftaran/${no_pendaftaran}/show`);
        });

        // RFID Modal Trigger
        $(document).on("click", ".btnRfid", function(e) {
            e.preventDefault();
            const no_pendaftaran = $(this).attr("no_pendaftaran");
            const namaSiswa = $(this).attr("nama_siswa");
            const rfidCode = $(this).attr("rfid_code");

            $("#modalRfid").modal("show");
            $("#modalRfid").find("#loadmodalRfid").html(`
                <form id="formRfid" onsubmit="event.preventDefault(); saveRfid('${no_pendaftaran}');" class="space-y-3.5">
                    <div class="field-group">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Siswa</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="ti ti-user text-base"></i>
                            </div>
                            <input type="text" class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-100 border border-slate-200 rounded-lg text-slate-700 font-bold cursor-not-allowed" value="${namaSiswa}" readonly>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Kode RFID (Smart Card)</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="ti ti-id-badge text-base"></i>
                            </div>
                            <input type="text" class="w-full h-[36px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-mono font-semibold focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition" id="rfid_input" value="${rfidCode}" placeholder="Tempelkan kartu pada scanner atau ketik kode RFID" autocomplete="off">
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Kosongkan kolom di atas jika ingin menghapus RFID yang sudah terdaftar.</p>
                    </div>
                    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
                        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="button" id="btnSaveRfid" class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95" style="background-color: {{ $themeColor1 }};" onclick="saveRfid('${no_pendaftaran}')">
                            <i class="ti ti-device-floppy text-sm"></i>
                            <span>Simpan RFID</span>
                        </button>
                    </div>
                </form>
            `);
            setTimeout(() => $("#rfid_input").focus(), 400);
        });

        // Save RFID Function
        window.saveRfid = function(no_pendaftaran) {
            const rfidInput = document.getElementById('rfid_input');
            const rfidCode = rfidInput ? rfidInput.value.trim() : '';
            const $btn = $("#btnSaveRfid");
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');

            fetch(`/pendaftaran/${no_pendaftaran}/update-rfid`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ rfid_code: rfidCode })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    $("#modalRfid").modal("hide");
                    if (typeof window.showSuccessToast === 'function') {
                        window.showSuccessToast(data.message || 'RFID berhasil diperbarui');
                    }
                    setTimeout(() => location.reload(), 800);
                } else {
                    $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-device-floppy text-sm"></i> <span>Simpan RFID</span>');
                    if (typeof window.showErrorToast === 'function') {
                        window.showErrorToast(data.message || 'Gagal memperbarui RFID');
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message || 'Gagal memperbarui RFID' });
                    }
                }
            })
            .catch(() => {
                $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-device-floppy text-sm"></i> <span>Simpan RFID</span>');
                if (typeof window.showErrorToast === 'function') {
                    window.showErrorToast('Terjadi kesalahan sistem saat memperbarui RFID!');
                }
            });
        };

        // Dependent dropdown: get Tingkat by Unit
        function getTingkatByUnit(kode_unit, selected = '') {
            selected = selected || "{{ Request('tingkat') }}";
            $.ajax({
                type: "POST",
                url: "{{ route('unit.gettingkatbyunit') }}",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_unit: kode_unit,
                    selected: selected
                },
                success: function(respond) {
                    $("#tingkat").html(respond);
                }
            });
        }

        // Dependent dropdown: get Kelas by Tingkat
        function getKelasByTingkat(kode_unit, tingkat, kode_ta, selected = '') {
            selected = selected || "{{ Request('kode_kelas') }}";
            $.ajax({
                type: "POST",
                url: "{{ route('unit.getkelasbytingkat') }}",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_unit: kode_unit,
                    tingkat: tingkat,
                    kode_ta: kode_ta,
                    selected: selected
                },
                success: function(respond) {
                    $("#kode_kelas_search").html(respond);
                }
            });
        }

        // Dropdown change handlers
        $(document).on('change', '#kode_unit_search', function() {
            const kode_unit = $(this).val();
            getTingkatByUnit(kode_unit);
            getKelasByTingkat(kode_unit, '', $('#kode_ta_search').val());
        });

        $(document).on('change', '#tingkat', function() {
            const tingkat = $(this).val();
            const kode_unit = $('#kode_unit_search').length ? $('#kode_unit_search').val() : "{{ auth()->user()->kode_unit }}";
            const kode_ta = $('#kode_ta_search').val();
            getKelasByTingkat(kode_unit, tingkat, kode_ta);
        });

        $(document).on('change', '#kode_ta_search', function() {
            const kode_ta = $(this).val();
            const kode_unit = $('#kode_unit_search').length ? $('#kode_unit_search').val() : "{{ auth()->user()->kode_unit }}";
            const tingkat = $('#tingkat').val();
            getKelasByTingkat(kode_unit, tingkat, kode_ta);
        });

        // Initialize dependent dropdowns on page load
        @if ($isU06)
            getTingkatByUnit("{{ Request('kode_unit') }}");
            getKelasByTingkat("{{ Request('kode_unit') }}", "{{ Request('tingkat') }}", "{{ Request('kode_ta') ?: ($tahun_ajaran->kode_ta ?? '') }}");
        @else
            getTingkatByUnit("{{ auth()->user()->kode_unit }}");
            getKelasByTingkat("{{ auth()->user()->kode_unit }}", "{{ Request('tingkat') }}", "{{ Request('kode_ta') ?: ($tahun_ajaran->kode_ta ?? '') }}");
        @endif
    });
</script>
@endpush
