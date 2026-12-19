@extends('layouts.app')
@section('titlepage', 'Data Karyawan')

@php
    $themeColor1 = '#064e3b';
    $themeColor2 = '#0f766e';
@endphp

@section('content')
<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">

    <!-- ================= 1. PAGE HEADER (STANDARD V2) ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ti ti-id-badge-2 text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Karyawan</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Manajemen data pegawai, jabatan, unit penempatan, jadwal kerja, dan akun akses sistem
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2 shrink-0">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500">Master Data</span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Karyawan</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('karyawan.create')
                    <button type="button" id="btncreateKaryawan"
                            style="background-color: {{ $themeColor1 }};"
                            class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Karyawan</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. STATISTIC CARDS STRIP (SOLID THEME COLOR) ================= -->
    <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
         style="background-color: {{ $themeColor1 }};">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Total Karyawan</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ number_format($stats['total_karyawan']) }}
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">Semua Pegawai (100%)</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-users text-3xl"></i>
                </div>
            </div>

            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Karyawan Aktif</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ number_format($stats['aktif']) }}
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">
                        {{ $stats['total_karyawan'] > 0 ? round(($stats['aktif'] / $stats['total_karyawan']) * 100) : 0 }}% Status Bekerja
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-user-check text-3xl"></i>
                </div>
            </div>

            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Nonaktif / Off</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ number_format($stats['nonaktif']) }}
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">
                        {{ $stats['total_karyawan'] > 0 ? round(($stats['nonaktif'] / $stats['total_karyawan']) * 100) : 0 }}% Status Berhenti
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-user-x text-3xl"></i>
                </div>
            </div>

            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Total Unit</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ number_format($stats['total_unit']) }}
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">Unit Kerja Terdaftar</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-building text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER TOOLBAR & VIEW SWITCHER (FULL WIDTH, NO WASTED SPACE) ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <form action="{{ route('karyawan.index') }}" method="GET" class="w-full">
            @php
                $isU06 = auth()->user()->kode_unit == 'U06';
                $hasFilter = Request('nama_lengkap') || Request('kode_unit') || Request('kode_dept');
            @endphp

            <div class="flex flex-col md:flex-row items-center gap-2 w-full">
                <!-- Search Input (flex-1 fills all remaining width) -->
                <div class="flex-1 min-w-0 w-full relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-search text-sm"></i>
                    </div>
                    <input type="text"
                           name="nama_lengkap"
                           value="{{ Request('nama_lengkap') }}"
                           placeholder="Cari Nama Karyawan / NPP / No. KTP..."
                           class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
                </div>

                <!-- Unit Filter (If U06) -->
                @if ($isU06)
                    <div class="w-full md:w-48 lg:w-52 shrink-0 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-building text-sm"></i>
                        </div>
                        <select name="kode_unit" id="kode_unit_search"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                            <option value="">Semua Unit</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ti ti-chevron-down text-xs"></i>
                        </div>
                    </div>
                @endif

                <!-- Departemen Filter -->
                <div class="w-full md:w-48 lg:w-52 shrink-0 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-layout-grid text-sm"></i>
                    </div>
                    <select name="kode_dept" id="kode_dept_search"
                            class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                        <option value="">Semua Departemen</option>
                        @foreach ($departemen as $dept)
                            <option value="{{ $dept->kode_dept }}" {{ Request('kode_dept') == $dept->kode_dept ? 'selected' : '' }}>
                                {{ $dept->nama_dept }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                        <i class="ti ti-chevron-down text-xs"></i>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-1.5 shrink-0 w-full md:w-auto">
                    <button type="submit"
                            style="background-color: {{ $themeColor1 }};"
                            class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer whitespace-nowrap">
                        <i class="ti ti-search text-sm"></i>
                        <span>Cari</span>
                    </button>
                    @if($hasFilter)
                        <a href="{{ route('karyawan.index') }}"
                           class="h-[34px] w-[34px] shrink-0 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 inline-flex items-center justify-center transition"
                           title="Reset Filter">
                            <i class="ti ti-refresh text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Info & View Switcher Row -->
        <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <i class="ti ti-id-badge text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $karyawan->firstItem() ?? 0 }}-{{ $karyawan->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $karyawan->total() }}</strong> pegawai</span>
                <span class="text-slate-300 hidden sm:inline">&bull;</span>
                <span class="hidden sm:inline text-[11px]">Aktif: <strong class="text-emerald-700">{{ $stats['aktif'] }}</strong> | Nonaktif: <strong class="text-rose-600">{{ $stats['nonaktif'] }}</strong></span>
            </div>

            <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80">
                <button type="button"
                        @click="viewMode = 'list'"
                        :class="viewMode === 'list' ? 'bg-white text-slate-900 font-bold shadow-2xs' : 'text-slate-500 hover:text-slate-700 font-medium'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] transition cursor-pointer">
                    <i class="ti ti-layout-list text-xs"></i>
                    <span>Kartu</span>
                </button>
                <button type="button"
                        @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'bg-white text-slate-900 font-bold shadow-2xs' : 'text-slate-500 hover:text-slate-700 font-medium'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] transition cursor-pointer">
                    <i class="ti ti-table text-xs"></i>
                    <span>Tabel</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= 4. FULL-WIDTH COMPACT CARDS VIEW (viewMode === 'list') ================= -->
    <div x-show="viewMode === 'list'" class="space-y-2.5">
        @forelse ($karyawan as $d)
            <div class="bg-white border {{ $d->status == 1 ? 'border-slate-200/80 hover:border-emerald-300/90' : 'border-rose-200/80 hover:border-rose-300' }} rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    
                    <!-- Left: Identity & Details -->
                    <div class="flex items-center gap-3 sm:gap-3.5 flex-1 min-w-0">
                        <div class="hidden sm:flex w-7 h-7 rounded-lg bg-slate-100/90 text-slate-500 text-[11px] font-bold tabular-nums items-center justify-center shrink-0 border border-slate-200/70">
                            {{ $loop->iteration + $karyawan->firstItem() - 1 }}
                        </div>

                        <div class="relative shrink-0">
                            @if (!empty($d->foto) && Storage::disk('public')->exists('photos/karyawan/' . $d->foto))
                                <img src="{{ getfotoKaryawan($d->foto) }}" alt="{{ $d->nama_lengkap }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200/90 shadow-2xs">
                            @else
                                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center text-emerald-800 font-extrabold text-sm shadow-2xs">
                                    {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                            @if($d->status == 1)
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white" title="Status Aktif"></span>
                            @else
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-rose-500 ring-2 ring-white" title="Status Nonaktif"></span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                <h4 class="text-sm font-bold text-slate-800 group-hover:text-emerald-800 transition truncate max-w-[200px] sm:max-w-xs md:max-w-sm" title="{{ $d->nama_lengkap }}">
                                    {{ textCamelCase($d->nama_lengkap) }}
                                </h4>

                                <span class="px-2 py-0.5 rounded-md text-[10.5px] font-mono font-bold text-white shadow-2xs tabular-nums"
                                      style="background-color: {{ $themeColor1 }};" title="Nomor Pokok Pegawai">
                                    {{ $d->npp }}
                                </span>

                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200/70 inline-flex items-center gap-1">
                                    <i class="ti ti-briefcase text-xs"></i>
                                    <span>{{ $d->nama_jabatan ?? 'Belum Ditentukan' }}</span>
                                </span>

                                <a href="{{ route('karyawan.updatestatus', Crypt::encrypt($d->npp)) }}"
                                   class="px-2 py-0.5 rounded-full text-[10px] font-bold transition inline-flex items-center gap-1 {{ $d->status == 1 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-200/80 hover:bg-rose-100' }}"
                                   title="Klik untuk mengubah status aktif/nonaktif">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $d->status == 1 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    <span>{{ $d->status == 1 ? 'Aktif' : 'Nonaktif' }}</span>
                                </a>

                                @if (!empty($d->id_user))
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200 inline-flex items-center gap-0.5" title="User Login Terdaftar">
                                        <i class="ti ti-user-check text-xs"></i>
                                        <span>User</span>
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 mt-1 text-[11px] text-slate-500">
                                <span class="inline-flex items-center gap-1 font-semibold text-slate-700">
                                    <i class="ti ti-building text-slate-400"></i>
                                    <span>{{ $d->nama_unit }}</span>
                                </span>

                                @if (!empty($d->nama_dept))
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-layout-grid text-slate-400"></i>
                                        <span>{{ $d->nama_dept }}</span>
                                    </span>
                                @endif

                                @if (!empty($d->no_hp))
                                    <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-phone text-slate-400"></i>
                                        <span>{{ $d->no_hp }}</span>
                                    </span>
                                @endif

                                @if(!empty($d->tmt))
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-calendar text-slate-400"></i>
                                        <span>TMT: {{ DateToIndo($d->tmt) }}</span>
                                    </span>
                                @endif

                                @if(!empty($d->hari_kerja))
                                    <span class="inline-flex items-center gap-1 text-slate-400 max-w-[180px] sm:max-w-xs truncate" title="Hari Kerja: {{ $d->hari_kerja }}">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-clock text-slate-400"></i>
                                        <span class="truncate">{{ $d->hari_kerja }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right: Action Buttons Toolbar -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        @can('karyawan.show')
                            <a href="{{ route('karyawan.show', Crypt::encrypt($d->npp)) }}"
                               class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold transition active:scale-95 inline-flex items-center gap-1 shadow-2xs"
                               title="Lihat Detail Profil">
                                <i class="ti ti-file-description text-sm text-blue-600"></i>
                                <span>Detail</span>
                            </a>
                        @endcan

                        @can('karyawan.edit')
                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold transition active:scale-95 editKaryawan inline-flex items-center gap-1 shadow-2xs cursor-pointer"
                                    npp="{{ Crypt::encrypt($d->npp) }}"
                                    title="Edit Data Karyawan">
                                <i class="ti ti-edit text-sm text-emerald-600"></i>
                                <span>Edit</span>
                            </button>
                        @endcan

                        @can('karyawan.create')
                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-200 text-xs font-semibold transition active:scale-95 btnSetJamkerja inline-flex items-center gap-1 shadow-2xs cursor-pointer"
                                    npp="{{ Crypt::encrypt($d->npp) }}"
                                    title="Atur Shift & Jam Kerja">
                                <i class="ti ti-clock text-sm text-indigo-600"></i>
                                <span class="hidden sm:inline">Jam Kerja</span>
                            </button>

                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-200 hover:border-amber-200 text-xs font-semibold transition active:scale-95 btnSetharikerja inline-flex items-center gap-1 shadow-2xs cursor-pointer"
                                    npp="{{ Crypt::encrypt($d->npp) }}"
                                    title="Atur Hari Kerja Mingguan">
                                <i class="ti ti-calendar text-sm text-amber-600"></i>
                                <span class="hidden sm:inline">Hari Kerja</span>
                            </button>
                        @endcan

                        @if (!empty($d->id_user))
                            @can('karyawan.create')
                                <a href="{{ route('karyawan.resetuser', Crypt::encrypt($d->npp)) }}"
                                   class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-amber-50 text-slate-500 hover:text-amber-700 border border-slate-200 hover:border-amber-300 flex items-center justify-center transition active:scale-95 reset-user-confirm shadow-2xs cursor-pointer"
                                   data-name="{{ $d->nama_lengkap }}"
                                   title="Reset Password Default (12345678)">
                                    <i class="ti ti-rotate text-sm text-amber-600"></i>
                                </a>

                                <a href="{{ route('karyawan.deleteuser', Crypt::encrypt($d->npp)) }}"
                                   class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-500 hover:text-rose-700 border border-slate-200 hover:border-rose-300 flex items-center justify-center transition active:scale-95 delete-user-confirm shadow-2xs cursor-pointer"
                                   data-name="{{ $d->nama_lengkap }}"
                                   title="Hapus Akses User Login">
                                    <i class="ti ti-user-x text-sm text-rose-500"></i>
                                </a>
                            @endcan
                        @else
                            @can('karyawan.create')
                                <a href="{{ route('karyawan.createuser', Crypt::encrypt($d->npp)) }}"
                                   class="h-8 px-2.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-semibold transition active:scale-95 inline-flex items-center gap-1 shadow-2xs cursor-pointer"
                                   title="Buat Akun User Login">
                                    <i class="ti ti-user-plus text-sm"></i>
                                    <span class="hidden sm:inline">Buat User</span>
                                </a>
                            @endcan
                        @endif

                        @can('karyawan.delete')
                            <form method="POST" class="deleteform inline-flex m-0 p-0" action="{{ route('karyawan.delete', Crypt::encrypt($d->npp)) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-300 flex items-center justify-center transition active:scale-95 btn-delete-karyawan shadow-2xs cursor-pointer"
                                        data-name="{{ $d->nama_lengkap }}"
                                        data-npp="{{ $d->npp }}"
                                        title="Hapus Data Karyawan">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </form>
                        @endcan
                    </div>

                </div>
            </div>
        @empty
            <div class="py-12 text-center bg-white rounded-xl border border-slate-200/80 shadow-2xs text-slate-400">
                <i class="ti ti-users-off text-3xl block mb-2 mx-auto"></i>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Data Karyawan</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Silakan sesuaikan filter pencarian atau klik Tambah Karyawan.</p>
            </div>
        @endforelse
    </div>

    <!-- ================= 5. TABLE VIEW (viewMode === 'table', 2-ROW THEAD) ================= -->
    <div x-show="viewMode === 'table'" class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="8" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-id-badge text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Karyawan</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 tabular-nums">Total: {{ $karyawan->total() }} Data</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 text-center w-10">No</th>
                        <th class="py-2 px-3">NPP</th>
                        <th class="py-2 px-3">Nama Lengkap</th>
                        <th class="py-2 px-3">Jabatan</th>
                        <th class="py-2 px-3">Unit</th>
                        <th class="py-2 px-3">No. HP</th>
                        <th class="py-2 px-3 text-center">Status</th>
                        <th class="py-2 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($karyawan as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center tabular-nums text-slate-500">{{ $loop->iteration + $karyawan->firstItem() - 1 }}</td>
                            <td class="py-1.5 px-3 font-mono font-bold text-slate-800">{{ $d->npp }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800">{{ textCamelCase($d->nama_lengkap) }}</td>
                            <td class="py-1.5 px-3 text-slate-600">{{ $d->nama_jabatan ?? '-' }}</td>
                            <td class="py-1.5 px-3 text-slate-600">{{ $d->nama_unit }}</td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">{{ $d->no_hp ?: '-' }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $d->status == 1 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $d->status == 1 ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3">
                                <div class="flex items-center justify-center gap-1">
                                    @can('karyawan.show')
                                        <a href="{{ route('karyawan.show', Crypt::encrypt($d->npp)) }}" class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition" title="Detail">
                                            <i class="ti ti-eye text-xs"></i>
                                        </a>
                                    @endcan
                                    @can('karyawan.edit')
                                        <button type="button" class="editKaryawan w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer" npp="{{ Crypt::encrypt($d->npp) }}" title="Edit">
                                            <i class="ti ti-pencil text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('karyawan.create')
                                        <button type="button" class="btnSetJamkerja w-6 h-6 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-600 flex items-center justify-center transition cursor-pointer" npp="{{ Crypt::encrypt($d->npp) }}" title="Jam Kerja">
                                            <i class="ti ti-clock text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('karyawan.delete')
                                        <form method="POST" class="deleteform inline-flex m-0 p-0" action="{{ route('karyawan.delete', Crypt::encrypt($d->npp)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-delete-karyawan w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer" data-name="{{ $d->nama_lengkap }}" data-npp="{{ $d->npp }}" title="Hapus">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400 text-xs">Belum ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= 6. PAGINATION ================= -->
    @if ($karyawan->hasPages())
        <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 shadow-2xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $karyawan->firstItem() }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $karyawan->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $karyawan->total() }}</strong> data
            </div>
            <div>
                {{ $karyawan->links('vendor.pagination.custom-tailwind') }}
            </div>
        </div>
    @endif

</div>

<!-- ================= MODAL CONTAINERS ================= -->
<x-modal-form id="mdlcreateKaryawan" size="modal-lg" show="loadcreateKaryawan" title="" icon="ti ti-user-plus" />
<x-modal-form id="mdleditKaryawan" size="modal-lg" show="loadeditKaryawan" title="" icon="ti ti-user-edit" />
<x-modal-form id="mdlsetharikerja" size="modal-lg" show="loadsetharikerja" title="" icon="ti ti-calendar-check" />
<x-modal-form id="modalSetJamkerja" size="modal-lg" show="loadmodalSetJamkerja" title="" icon="ti ti-clock-plus" />
@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-9 h-9 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                <div class="text-xs font-bold text-slate-700">Memuat Data Karyawan...</div>
            </div>
        `;

        $("#btncreateKaryawan").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#mdlcreateKaryawan').modal("show");
            $("#mdlcreateKaryawan").find("#loadcreateKaryawan").html(loading);
            $("#mdlcreateKaryawan").find(".modal-title").text("Tambah Data Karyawan Baru");
            $("#loadcreateKaryawan").load('/karyawan/create');
        });

        $(document).on('click', '.editKaryawan', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var npp = $(this).attr("npp");
            $('#mdleditKaryawan').modal("show");
            $("#mdleditKaryawan").find("#loadeditKaryawan").html(loading);
            $("#mdleditKaryawan").find(".modal-title").text("Edit Profil & Data Karyawan");
            $("#loadeditKaryawan").load('/karyawan/' + npp + '/edit');
        });

        $(document).on('click', ".btnSetharikerja", function(e) {
            e.preventDefault();
            e.stopPropagation();
            var npp = $(this).attr("npp");
            $('#mdlsetharikerja').modal("show");
            $("#mdlsetharikerja").find("#loadsetharikerja").html(loading);
            $("#mdlsetharikerja").find(".modal-title").text("Atur Hari Kerja Pegawai");
            $("#loadsetharikerja").load('/karyawan/' + npp + '/setharikerja');
        });

        $(document).on('click', ".btnSetJamkerja", function(e) {
            e.preventDefault();
            e.stopPropagation();
            const npp = $(this).attr("npp");
            $("#modalSetJamkerja").modal("show");
            $("#modalSetJamkerja").find("#loadmodalSetJamkerja").html(loading);
            $("#modalSetJamkerja").find(".modal-title").text("Atur Shift & Jadwal Jam Kerja");
            $("#loadmodalSetJamkerja").load(`/karyawan/${npp}/setjamkerja`);
        });

        // Delete Confirm with Tailwind V2 Confirm
        $(document).on('click', ".btn-delete-karyawan", function(e) {
            e.preventDefault();
            e.stopPropagation();
            var form = $(this).closest('form');
            var name = $(this).data('name') || 'karyawan ini';
            var npp = $(this).data('npp') || '';

            window.showDeleteConfirm({
                title: 'Hapus Data Karyawan?',
                message: 'Apakah Anda yakin ingin menghapus data pegawai:',
                itemName: name,
                itemSub: npp ? `NPP: ${npp}` : '',
                warningNote: 'Seluruh data presensi, akun login, dan riwayat akan dihapus permanen.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });

        // Reset User Confirm
        $(document).on('click', ".reset-user-confirm", function(e) {
            e.preventDefault();
            e.stopPropagation();
            var url = $(this).attr('href');
            var name = $(this).data('name') || 'karyawan ini';

            window.showDeleteConfirm({
                title: 'Reset Password User?',
                message: 'Password akun login akan di-reset ke default (12345678) untuk:',
                itemName: name,
                warningNote: 'User dapat login kembali menggunakan password default 12345678.',
                confirmText: 'Ya, Reset',
                variant: 'primary',
                onConfirm: () => { window.location.href = url; }
            });
        });

        // Delete User Confirm
        $(document).on('click', ".delete-user-confirm", function(e) {
            e.preventDefault();
            e.stopPropagation();
            var url = $(this).attr('href');
            var name = $(this).data('name') || 'karyawan ini';

            window.showDeleteConfirm({
                title: 'Hapus Akses User?',
                message: 'Akun login sistem akan dihapus untuk pegawai:',
                itemName: name,
                warningNote: 'Data profil karyawan tetap tersimpan, hanya akses login yang dihapus.',
                confirmText: 'Ya, Hapus Akses',
                onConfirm: () => { window.location.href = url; }
            });
        });
    });
</script>
@endpush
