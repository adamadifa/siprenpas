@extends('layouts.app')
@section('titlepage', 'Data Guru')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
    $isSuperAdmin = auth()->user()->hasRole('super admin');
    $totalGuru = $stats['total_guru'] ?? 0;
    $aktifPersen = $totalGuru > 0 ? round((($stats['aktif'] ?? 0) / $totalGuru) * 100) : 0;
    $nonaktifPersen = $totalGuru > 0 ? round((($stats['nonaktif'] ?? 0) / $totalGuru) * 100) : 0;
    $ttdPersen = $totalGuru > 0 ? round((($stats['ttd_ready'] ?? 0) / $totalGuru) * 100) : 0;
    $hasFilter = Request('nama_lengkap') || Request('kode_unit') || (Request('status_aktif_ajar') !== null && Request('status_aktif_ajar') !== '');
@endphp

@section('content')
<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ti ti-school text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Tenaga Pendidik (Guru)</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Manajemen data pendidik, unit homebase, jabatan akademik, status mengajar, dan TTD digital
            </p>
        </div>

        <!-- Right Side: Breadcrumb & Actions -->
        <div class="flex flex-col md:items-end gap-2">
            <!-- Breadcrumb Navigation -->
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
                <span class="font-bold text-slate-800">Data Guru</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                @can('guru.create')
                    <button type="button" id="btnCreateGuru"
                            class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Data Guru</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. STATISTIC CARDS STRIP (SOLID) ================= -->
    <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
         style="background-color: {{ $themeColor1 }};">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
            <!-- Total Guru -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Guru</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($totalGuru) }}</span>
                    <span class="text-[10px] text-white/60 block">Semua pendidik (100%)</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-users text-4xl"></i>
                </div>
            </div>

            <!-- Aktif Mengajar -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Aktif Mengajar</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($stats['aktif'] ?? 0) }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $aktifPersen }}% status aktif</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-school text-4xl"></i>
                </div>
            </div>

            <!-- Nonaktif / Off -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Nonaktif / Off</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($stats['nonaktif'] ?? 0) }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $nonaktifPersen }}% status off</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-user-x text-4xl"></i>
                </div>
            </div>

            <!-- TTD Digital Ready -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">TTD Digital</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ number_format($stats['ttd_ready'] ?? 0) }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $ttdPersen }}% scan TTD siap</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-file-certificate text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER TOOLBAR & VIEW SWITCHER ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <form action="{{ route('guru.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-2 w-full">
            <!-- Search Input -->
            <div class="flex-1 min-w-0 w-full relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-search text-sm"></i>
                </div>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ Request('nama_lengkap') }}"
                       placeholder="Cari Nama Guru / NPP / NIP / NUPTK..."
                       class="w-full h-[34px] pl-8 pr-4 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
            </div>

            <!-- Unit Filter (If Super Admin) -->
            @if ($isSuperAdmin)
                <div class="w-full md:w-52 shrink-0 relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                        <i class="ti ti-building text-sm"></i>
                    </div>
                    <select name="kode_unit"
                            class="w-full h-[34px] appearance-none pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                        <option value="">Semua Unit</option>
                        @foreach ($unit as $u)
                            <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                                {{ $u->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400">
                        <i class="ti ti-chevron-down text-xs"></i>
                    </div>
                </div>
            @endif

            <!-- Status Mengajar Filter -->
            <div class="w-full md:w-44 shrink-0 relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-activity text-sm"></i>
                </div>
                <select name="status_aktif_ajar"
                        class="w-full h-[34px] appearance-none pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="1" {{ Request('status_aktif_ajar') === '1' ? 'selected' : '' }}>Aktif Mengajar</option>
                    <option value="0" {{ Request('status_aktif_ajar') === '0' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400">
                    <i class="ti ti-chevron-down text-xs"></i>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full md:w-auto">
                <button type="submit"
                        class="flex-1 md:flex-none h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                        style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if($hasFilter)
                    <a href="{{ route('guru.index') }}"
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
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $guru->firstItem() ?? 0 }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $guru->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $guru->total() }}</strong> pendidik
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
        @forelse ($guru as $d)
            <div class="bg-white border {{ $d->status_aktif_ajar == 1 ? 'border-slate-200/80 hover:border-emerald-300/90' : 'border-rose-200/80 hover:border-rose-300' }} rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <!-- Left: Identity & Details -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="hidden sm:flex w-7 h-7 rounded-lg bg-slate-100/90 text-slate-500 text-xs font-mono font-bold items-center justify-center shrink-0 tabular-nums">
                            {{ $loop->iteration + $guru->firstItem() - 1 }}
                        </div>

                        <!-- Photo Thumbnail with Status Dot -->
                        <div class="relative shrink-0">
                            @if (!empty($d->foto) && Storage::disk('public')->exists('photos/karyawan/' . $d->foto))
                                <img src="{{ getfotoKaryawan($d->foto) }}" alt="{{ $d->nama_lengkap }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200/80 shadow-2xs">
                            @else
                                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center font-extrabold text-sm shadow-2xs"
                                     style="color: {{ $themeColor1 }};">
                                    {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                            @if($d->status_aktif_ajar == 1)
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white" title="Status Aktif Mengajar"></span>
                            @else
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-rose-500 ring-2 ring-white" title="Status Non-Aktif"></span>
                            @endif
                        </div>

                        <!-- 2-Line Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h4 class="text-sm font-bold text-slate-900 truncate max-w-[220px] sm:max-w-xs md:max-w-sm" title="{{ $d->nama_lengkap }}">
                                    {{ textCamelCase($d->nama_lengkap) }}
                                </h4>
                                <span class="px-1.5 py-0.5 rounded text-[10.5px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->npp }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->nama_unit }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200/70 inline-flex items-center gap-1">
                                    <i class="ti ti-award text-xs"></i>
                                    <span>{{ $d->nama_jabatan ?: 'Pendidik' }}</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 {{ $d->status_aktif_ajar == 1 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-rose-50 text-rose-700 border border-rose-200/80' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $d->status_aktif_ajar == 1 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    <span>{{ $d->status_aktif_ajar == 1 ? 'Aktif' : 'Non-Aktif' }}</span>
                                </span>
                                @if (!empty($d->file_ttd))
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80 inline-flex items-center gap-1">
                                        <i class="ti ti-file-check text-xs"></i>
                                        <span>TTD Siap</span>
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-1 text-[11px] text-slate-500">
                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                    <span class="text-slate-400">NIP/NUPTK:</span>
                                    <span class="font-mono font-semibold text-slate-700">{{ $d->nomor_kemenag_dinas ?: '-' }}</span>
                                </span>
                                @if(!empty($d->jenis_kelamin))
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti {{ $d->jenis_kelamin == 'L' ? 'ti-gender-male text-blue-500' : 'ti-gender-female text-rose-500' }}"></i>
                                        <span>{{ $d->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                    </span>
                                @endif
                                @if(!empty($d->no_hp))
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-phone text-slate-400"></i>
                                        <span>{{ $d->no_hp }}</span>
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1 text-slate-500">
                                    <span class="text-slate-300">&bull;</span>
                                    <i class="ti {{ !empty($d->password) ? 'ti-lock-check text-emerald-600' : 'ti-key text-slate-400' }}"></i>
                                    <span>{{ !empty($d->password) ? 'Akun Aktif' : 'Default NPP' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Action Buttons Toolbar -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        @if (!empty($d->file_ttd))
                            <a href="{{ asset('storage/uploads/ttd_guru/' . $d->file_ttd) }}" target="_blank"
                               class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95"
                               title="Lihat Tanda Tangan Digital">
                                <i class="ti ti-file-certificate text-sm text-blue-600"></i>
                                <span class="hidden sm:inline">TTD</span>
                            </a>
                        @endif

                        @can('guru.create')
                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-200 hover:border-amber-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95 createUserGuru cursor-pointer"
                                    id="{{ Crypt::encrypt($d->id) }}"
                                    title="Kelola Password / Akun Guru">
                                <i class="ti {{ empty($d->password) ? 'ti-key text-amber-600' : 'ti-lock-check text-emerald-600' }} text-sm"></i>
                                <span class="hidden sm:inline">Password</span>
                            </button>
                        @endcan

                        @can('guru.edit')
                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95 editGuru cursor-pointer"
                                    id="{{ Crypt::encrypt($d->id) }}"
                                    title="Edit Data Guru">
                                <i class="ti ti-edit text-sm text-emerald-600"></i>
                                <span class="hidden sm:inline">Edit</span>
                            </button>
                        @endcan

                        @can('guru.delete')
                            <form method="POST" class="deleteform inline-flex m-0 p-0" action="{{ route('guru.delete', Crypt::encrypt($d->id)) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 inline-flex items-center justify-center transition active:scale-95 delete-confirm cursor-pointer"
                                        data-name="{{ $d->nama_lengkap }}"
                                        data-npp="{{ $d->npp }}"
                                        title="Hapus Data Guru">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/80 rounded-xl p-12 text-center shadow-2xs">
                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-2.5 text-xl border border-slate-200">
                    <i class="ti ti-school-off"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Data Guru</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                    Data tenaga pendidik belum ditemukan. Silakan tambahkan tenaga pendidik baru dari master pegawai.
                </p>
                @can('guru.create')
                    <button type="button" onclick="$('#btnCreateGuru').click()"
                            class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Data Guru Pertama</span>
                    </button>
                @endcan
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
                                    <span class="text-xs font-bold">Daftar Tenaga Pendidik (Guru)</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 font-mono tabular-nums">
                                    {{ $guru->total() }} data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-10 text-center">No</th>
                        <th class="py-2 px-3">NPP</th>
                        <th class="py-2 px-3 min-w-[180px]">Nama Lengkap</th>
                        <th class="py-2 px-3">Unit</th>
                        <th class="py-2 px-3">Jabatan</th>
                        <th class="py-2 px-3">NIP / NUPTK</th>
                        <th class="py-2 px-3 text-center">Status</th>
                        <th class="py-2 px-3 text-center">TTD</th>
                        <th class="py-2 px-3 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700 font-medium bg-white">
                    @forelse ($guru as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono tabular-nums text-slate-500">
                                {{ $loop->iteration + $guru->firstItem() - 1 }}
                            </td>
                            <td class="py-1.5 px-3 font-mono font-bold text-slate-800">
                                {{ $d->npp }}
                            </td>
                            <td class="py-1.5 px-3 font-bold text-slate-900">
                                {{ textCamelCase($d->nama_lengkap) }}
                            </td>
                            <td class="py-1.5 px-3 text-slate-700">
                                {{ $d->nama_unit }}
                            </td>
                            <td class="py-1.5 px-3 text-slate-700">
                                {{ $d->nama_jabatan ?: 'Pendidik' }}
                            </td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">
                                {{ $d->nomor_kemenag_dinas ?: '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->status_aktif_ajar == 1)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if (!empty($d->file_ttd))
                                    <a href="{{ asset('storage/uploads/ttd_guru/' . $d->file_ttd) }}" target="_blank"
                                       class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80 hover:bg-blue-100">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('guru.create')
                                        <button type="button"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 inline-flex items-center justify-center transition active:scale-95 createUserGuru cursor-pointer"
                                                id="{{ Crypt::encrypt($d->id) }}"
                                                title="Kelola Password">
                                            <i class="ti ti-key text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('guru.edit')
                                        <button type="button"
                                                class="w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center justify-center transition active:scale-95 editGuru cursor-pointer"
                                                id="{{ Crypt::encrypt($d->id) }}"
                                                title="Edit Guru">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('guru.delete')
                                        <form method="POST" class="deleteform inline-flex m-0 p-0" action="{{ route('guru.delete', Crypt::encrypt($d->id)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 delete-confirm cursor-pointer"
                                                    data-name="{{ $d->nama_lengkap }}"
                                                    data-npp="{{ $d->npp }}"
                                                    title="Hapus Guru">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">
                                <i class="ti ti-school-off text-2xl block mb-1"></i>
                                <span class="text-xs font-semibold">Belum ada data guru</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($guru->hasPages())
        <div class="bg-white border border-slate-200/80 rounded-xl p-3 shadow-2xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $guru->firstItem() }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $guru->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $guru->total() }}</strong> total data
            </div>
            <div>
                {{ $guru->links('vendor.pagination.custom-tailwind') }}
            </div>
        </div>
    @endif

</div>

<!-- ================= MODALS ================= -->
<x-modal-form id="mdlCreateGuru" size="modal-lg" show="loadCreateGuru" title="Tambah Data Guru" icon="ti ti-user-plus" />
<x-modal-form id="mdlEditGuru" size="modal-lg" show="loadEditGuru" title="Edit Data Guru" icon="ti ti-user-edit" />
<x-modal-form id="mdlCreateUserGuru" size="modal-md" show="loadCreateUserGuru" title="Kelola Password Guru" icon="ti ti-key" />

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

        // Create Guru Modal
        $("#btnCreateGuru").click(function(e) {
            e.preventDefault();
            $('#mdlCreateGuru').modal("show");
            $("#loadCreateGuru").html(loading);
            $("#mdlCreateGuru").find(".modal-title").text("Tambah Data Guru Baru");
            $("#loadCreateGuru").load('/guru/create', function() {
                if (typeof $.fn.select2 !== 'undefined') {
                    $('#npp').select2({
                        placeholder: '-- Cari & Pilih Pegawai (Nama / NPP) --',
                        dropdownParent: $('#mdlCreateGuru'),
                        allowClear: true,
                        width: '100%'
                    });
                }
            });
        });

        $('#mdlCreateGuru').on('shown.bs.modal', function() {
            if (typeof $.fn.select2 !== 'undefined') {
                const selectKaryawan = $('#npp');
                if (selectKaryawan.length && !selectKaryawan.hasClass('select2-hidden-accessible')) {
                    selectKaryawan.select2({
                        placeholder: '-- Cari & Pilih Pegawai (Nama / NPP) --',
                        dropdownParent: $('#mdlCreateGuru'),
                        allowClear: true,
                        width: '100%'
                    });
                }
            }
        });

        // Edit Guru Modal
        $(document).on("click", ".editGuru", function(e) {
            e.preventDefault();
            var id = $(this).attr("id");
            $('#mdlEditGuru').modal("show");
            $("#loadEditGuru").html(loading);
            $("#mdlEditGuru").find(".modal-title").text("Edit Data Guru");
            $("#loadEditGuru").load('/guru/' + id + '/edit');
        });

        // Manage Password Guru Modal
        $(document).on("click", ".createUserGuru", function(e) {
            e.preventDefault();
            var id = $(this).attr("id");
            $('#mdlCreateUserGuru').modal("show");
            $("#loadCreateUserGuru").html(loading);
            $("#mdlCreateUserGuru").find(".modal-title").text("Kelola Password & Akses Login");
            $("#loadCreateUserGuru").load('/guru/' + id + '/create-user');
        });

        // V2 SweetAlert2 Confirmation Delete
        $(document).on('click', ".delete-confirm", function(e) {
            e.preventDefault();
            e.stopPropagation();
            var form = $(this).closest("form");
            var name = $(this).data('name') || 'guru ini';
            var npp = $(this).data('npp') || '';

            if (typeof window.showDeleteConfirm === 'function') {
                window.showDeleteConfirm({
                    title: 'Hapus Data Guru?',
                    message: 'Apakah Anda yakin ingin menghapus data tenaga pendidik berikut?',
                    itemName: name,
                    itemSub: npp ? `NPP: ${npp}` : '',
                    warningNote: 'Data penugasan akademik dan tanda tangan digital akan dihapus dari sistem.',
                    confirmText: 'Ya, Hapus',
                    onConfirm: () => form.submit()
                });
            } else {
                form.submit();
            }
        });
    });
</script>
@endpush
