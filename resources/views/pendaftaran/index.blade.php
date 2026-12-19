@extends('layouts.app')
@section('titlepage', 'Data Pendaftaran')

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
                <i class="ti ti-clipboard-list text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Pendaftaran</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Manajemen pendaftaran santri baru, biodata lengkap, dan kartu identitas santri
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2 shrink-0">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500">Akademik</span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Pendaftaran</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('pendaftaran.create')
                    <button type="button" id="btnCreate"
                            style="background-color: {{ $themeColor1 }};"
                            class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Pendaftaran</span>
                    </button>
                @endcan
                <a href="{{ route('pendaftaran.export', request()->all()) }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 font-bold rounded-lg text-xs shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-file-spreadsheet text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>Export Excel</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= 2. STATISTIC CARDS STRIP (SINGLE GRADIENT STRIP) ================= -->
    @php
        $filteredUnits = isset($rekap_unit) ? $rekap_unit->filter(function($r) {
            $nama = strtolower($r->nama_unit);
            return !str_contains($nama, 'asrama') && !str_contains($nama, 'pesantren');
        }) : collect();
        $totalPendaftarUnit = $filteredUnits->sum('jumlah');
        $colCount = min(6, $filteredUnits->count() + 1);
    @endphp

    @if ($filteredUnits->count() > 0)
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-{{ $colCount }} divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <!-- Total Semua Unit -->
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Total Pendaftar</span>
                        <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                            {{ number_format($totalPendaftarUnit, 0, ',', '.') }}
                        </span>
                        <span class="text-[10px] text-white/60 block truncate">TA {{ $tahun_ajaran->tahun_ajaran ?? '-' }} (100%)</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i class="ti ti-clipboard-check text-3xl"></i>
                    </div>
                </div>

                @foreach ($filteredUnits as $r)
                    @php
                        $persen = $totalPendaftarUnit > 0 ? round(($r->jumlah / $totalPendaftarUnit) * 100) : 0;
                    @endphp
                    <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                        <div class="space-y-0.5 min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate" title="{{ $r->nama_unit }}">
                                {{ $r->nama_unit }}
                            </span>
                            <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                                {{ number_format($r->jumlah, 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] text-white/60 block truncate">{{ $r->kode_unit }} &bull; {{ $persen }}%</span>
                        </div>
                        <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                            <i class="ti ti-school text-3xl"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- ================= 3. FILTER TOOLBAR & VIEW SWITCHER (FULL WIDTH, NO WASTED SPACE) ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <form action="{{ route('pendaftaran.index') }}" method="GET" class="w-full">
            @php
                $isU06 = auth()->user()->kode_unit == 'U06';
                $hasFilter = Request('nama_lengkap') || Request('kode_unit') || (Request('kode_ta') && Request('kode_ta') != ($tahun_ajaran->kode_ta ?? ''));
            @endphp

            <div class="flex flex-col md:flex-row items-center gap-2 w-full">
                <!-- Search Nama / No. Daftar / NISN (flex-1 fills all remaining width) -->
                <div class="flex-1 min-w-0 w-full relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-search text-sm"></i>
                    </div>
                    <input type="text"
                           name="nama_lengkap"
                           value="{{ Request('nama_lengkap') }}"
                           placeholder="Cari Nama Siswa / No. Daftar / NISN..."
                           class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
                </div>

                <!-- Unit Filter (If U06) -->
                @if ($isU06)
                    <div class="w-full md:w-52 lg:w-56 shrink-0 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-school text-sm"></i>
                        </div>
                        <select name="kode_unit" id="kode_unit_search"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                            <option value="">Semua Unit</option>
                            @foreach ($unit as $d)
                                <option value="{{ $d->kode_unit }}" {{ Request('kode_unit') == $d->kode_unit ? 'selected' : '' }}>
                                    {{ $d->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ti ti-chevron-down text-xs"></i>
                        </div>
                    </div>
                @endif

                <!-- Tahun Ajaran Filter -->
                <div class="w-full md:w-44 lg:w-48 shrink-0 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-calendar text-sm"></i>
                    </div>
                    <select name="kode_ta" id="kode_ta_search"
                            class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                        <option value="">Semua TA</option>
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
                        <a href="{{ route('pendaftaran.index') }}"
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
                <i class="ti ti-users text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->firstItem() ?? 0 }}-{{ $pendaftaran->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->total() }}</strong> santri</span>
                <span class="text-slate-300 hidden sm:inline">&bull;</span>
                <span class="hidden sm:inline text-[11px] text-slate-400">TA {{ $tahun_ajaran->tahun_ajaran ?? '-' }}</span>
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
        @forelse ($pendaftaran as $d)
            <div class="bg-white border border-slate-200/80 hover:border-emerald-300/90 rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    
                    <!-- Left: Avatar & Identity -->
                    <div class="flex items-center gap-3 sm:gap-3.5 flex-1 min-w-0">
                        <!-- Index Pill -->
                        <div class="hidden sm:flex w-7 h-7 rounded-lg bg-slate-100/90 text-slate-500 text-[11px] font-bold tabular-nums items-center justify-center shrink-0 border border-slate-200/70">
                            {{ $loop->iteration + $pendaftaran->firstItem() - 1 }}
                        </div>

                        <!-- Cute Rounded Avatar with Gender Dot -->
                        <div class="relative shrink-0">
                            @if ($d->foto_pendaftaran && Storage::disk('public')->exists('photos/pendaftaran/' . $d->foto_pendaftaran))
                                <img src="{{ asset('storage/photos/pendaftaran/' . $d->foto_pendaftaran) }}" alt="{{ $d->nama_lengkap }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200/90 shadow-2xs">
                            @else
                                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center text-emerald-800 font-extrabold text-sm shadow-2xs">
                                    {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif
                            <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full {{ $d->jenis_kelamin == 'L' ? 'bg-blue-500' : 'bg-rose-500' }} text-white flex items-center justify-center text-[9px] ring-2 ring-white shadow-2xs" title="{{ $d->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}">
                                <i class="ti {{ $d->jenis_kelamin == 'L' ? 'ti-gender-male' : 'ti-gender-female' }}"></i>
                            </span>
                        </div>

                        <!-- Info 2-Row Neat Hierarchy -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                <h4 class="text-sm font-bold text-slate-800 group-hover:text-emerald-800 transition truncate max-w-[220px] sm:max-w-sm" title="{{ $d->nama_lengkap }}">
                                    {{ ucwords(strtolower($d->nama_lengkap)) }}
                                </h4>

                                <!-- No Daftar Pill -->
                                <span class="px-2 py-0.5 rounded-md text-[10.5px] font-mono font-bold text-white shadow-2xs tabular-nums"
                                      style="background-color: {{ $themeColor1 }};">
                                    {{ $d->no_pendaftaran }}
                                </span>

                                <!-- Unit Badge -->
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                    {{ $d->nama_unit }}
                                </span>

                                <!-- Gender Pill -->
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $d->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-700 border border-blue-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                    {{ $d->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>

                                <!-- RFID Badge -->
                                @if(!empty($d->rfid_code))
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80 inline-flex items-center gap-1">
                                        <i class="ti ti-nfc text-xs"></i>
                                        <span>{{ $d->rfid_code }}</span>
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 mt-1 text-[11px] text-slate-500">
                                <span class="inline-flex items-center gap-1 font-medium text-slate-600">
                                    <span class="text-slate-400">ID Siswa:</span>
                                    <code class="font-mono font-bold text-emerald-800 bg-emerald-50/80 px-1.5 py-0.2 rounded border border-emerald-200/60 text-[10.5px]">{{ $d->id_siswa }}</code>
                                </span>

                                <span class="inline-flex items-center gap-1 text-slate-600">
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="text-slate-400">NISN:</span>
                                    <span class="font-mono font-semibold text-slate-700">{{ $d->nisn ?: '-' }}</span>
                                </span>

                                @if(!empty($d->tanggal_pendaftaran))
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-calendar text-slate-400"></i>
                                        <span>Daftar: {{ DateToIndo($d->tanggal_pendaftaran) }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right: Elegant Action Toolbar -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        @can('pendaftaran.show')
                            <a href="{{ route('pendaftaran.cetak-id-card', Crypt::encrypt($d->no_pendaftaran)) }}"
                               target="_blank"
                               class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 shadow-2xs"
                               title="Cetak ID Card">
                                <i class="ti ti-id-badge text-sm text-indigo-600"></i>
                                <span class="hidden sm:inline">ID Card</span>
                            </a>

                            <button type="button"
                                    class="btnShow h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 cursor-pointer shadow-2xs"
                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                    title="Lihat Detail">
                                <i class="ti ti-file-description text-sm text-blue-600"></i>
                                <span class="hidden sm:inline">Detail</span>
                            </button>
                        @endcan

                        @can('pendaftaran.edit')
                            <button type="button"
                                    class="btnRfid h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-200 hover:border-amber-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 cursor-pointer shadow-2xs"
                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                    nama_siswa="{{ $d->nama_lengkap }}"
                                    rfid_code="{{ $d->rfid_code ?? '' }}"
                                    title="Atur Kartu RFID">
                                <i class="ti ti-nfc text-sm {{ !empty($d->rfid_code) ? 'text-amber-600' : 'text-slate-400' }}"></i>
                                <span class="hidden sm:inline">RFID</span>
                            </button>

                            <button type="button"
                                    class="btnEdit h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 cursor-pointer shadow-2xs"
                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}"
                                    title="Edit Pendaftaran">
                                <i class="ti ti-edit text-sm text-emerald-600"></i>
                                <span class="hidden sm:inline">Edit</span>
                            </button>
                        @endcan

                        @can('pendaftaran.delete')
                            <form method="POST" class="inline-flex m-0 p-0 deleteform" action="/pendaftaran/{{ Crypt::encrypt($d->no_pendaftaran) }}/delete">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btn-delete-pendaftaran w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs"
                                        data-name="{{ $d->nama_lengkap }}"
                                        data-no="{{ $d->no_pendaftaran }}"
                                        title="Hapus Pendaftaran">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </form>
                        @endcan
                    </div>

                </div>
            </div>
        @empty
            <div class="py-12 text-center bg-white rounded-xl border border-slate-200/80 shadow-2xs text-slate-400">
                <i class="ti ti-folder-off text-3xl block mb-2 mx-auto"></i>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Data Pendaftaran</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Silakan sesuaikan filter pencarian atau klik Tambah Pendaftaran.</p>
            </div>
        @endforelse
    </div>

    <!-- ================= 5. TABLE VIEW (viewMode === 'table', 2-ROW THEAD) ================= -->
    <div x-show="viewMode === 'table'" class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="9" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-clipboard-list text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Santri Pendaftar</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 tabular-nums">Total: {{ $pendaftaran->total() }} Data</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 text-center w-10">No</th>
                        <th class="py-2 px-3">No. Daftar</th>
                        <th class="py-2 px-3">ID Siswa</th>
                        <th class="py-2 px-3">Nama Lengkap</th>
                        <th class="py-2 px-3">Unit</th>
                        <th class="py-2 px-3 text-center">L/P</th>
                        <th class="py-2 px-3">NISN</th>
                        <th class="py-2 px-3">RFID</th>
                        <th class="py-2 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($pendaftaran as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center tabular-nums text-slate-500">{{ $loop->iteration + $pendaftaran->firstItem() - 1 }}</td>
                            <td class="py-1.5 px-3 font-mono font-bold text-slate-800">{{ $d->no_pendaftaran }}</td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">{{ $d->id_siswa }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800">{{ ucwords(strtolower($d->nama_lengkap)) }}</td>
                            <td class="py-1.5 px-3 text-slate-600">{{ $d->nama_unit }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold {{ $d->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $d->jenis_kelamin }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">{{ $d->nisn ?? '-' }}</td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">{{ $d->rfid_code ?: '-' }}</td>
                            <td class="py-1.5 px-3">
                                <div class="flex items-center justify-center gap-1">
                                    @can('pendaftaran.show')
                                        <button type="button" class="btnShow w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition cursor-pointer" no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}" title="Detail">
                                            <i class="ti ti-eye text-xs"></i>
                                        </button>
                                        <a href="{{ route('pendaftaran.cetak-id-card', Crypt::encrypt($d->no_pendaftaran)) }}" target="_blank" class="w-6 h-6 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-600 flex items-center justify-center transition" title="ID Card">
                                            <i class="ti ti-id-badge text-xs"></i>
                                        </a>
                                    @endcan
                                    @can('pendaftaran.edit')
                                        <button type="button" class="btnRfid w-6 h-6 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition cursor-pointer" no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}" nama_siswa="{{ $d->nama_lengkap }}" rfid_code="{{ $d->rfid_code ?? '' }}" title="RFID">
                                            <i class="ti ti-nfc text-xs"></i>
                                        </button>
                                        <button type="button" class="btnEdit w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer" no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}" title="Edit">
                                            <i class="ti ti-pencil text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('pendaftaran.delete')
                                        <form method="POST" class="inline-flex m-0 p-0 deleteform" action="/pendaftaran/{{ Crypt::encrypt($d->no_pendaftaran) }}/delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-delete-pendaftaran w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer" data-name="{{ $d->nama_lengkap }}" data-no="{{ $d->no_pendaftaran }}" title="Hapus">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400 text-xs">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= 6. PAGINATION ================= -->
    @if ($pendaftaran->hasPages())
        <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 shadow-2xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->firstItem() }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $pendaftaran->total() }}</strong> data
            </div>
            <div>
                {{ $pendaftaran->links('vendor.pagination.custom-tailwind') }}
            </div>
        </div>
    @endif

</div>

<!-- ================= MODAL CONTAINERS ================= -->
<x-modal-form id="modal" size="modal-xl" show="loadmodal" title="" icon="ti ti-clipboard-list" />
<x-modal-form id="modalSekolah" size="modal-lg" show="loadmodalSekolah" title="" icon="ti ti-building-skyscraper" />
<x-modal-form id="modalRfid" size="modal-md" show="loadmodalRfid" title="" icon="ti ti-id-badge" />

<div class="modal fade" id="modalSiswa" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border border-slate-200/80 shadow-2xl rounded-xl overflow-hidden bg-white">
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-base shrink-0 font-bold"
                         style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-users"></i>
                    </div>
                    <h5 class="modal-title text-sm sm:text-base font-bold text-slate-900 tracking-tight mb-0">Pilih Data Siswa</h5>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>
            <div class="modal-body p-5 bg-white">
                <div class="table-responsive">
                    <table class="w-full text-left border-collapse whitespace-nowrap" id="tabelsiswa">
                        <thead>
                            <tr class="text-[11px] font-bold uppercase tracking-wider text-white" style="background-color: {{ $themeColor1 }};">
                                <th class="py-2 px-3">ID Siswa</th>
                                <th class="py-2 px-3">Nama Lengkap</th>
                                <th class="py-2 px-3">Jenis Kelamin</th>
                                <th class="py-2 px-3">Tahun Masuk</th>
                                <th class="py-2 px-3 text-center">#</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-9 h-9 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                <div class="text-xs font-bold text-slate-700">Memuat Formulir Pendaftaran...</div>
            </div>
        `;

        $("#btnCreate").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            const tahun_ajaran = "{{ $tahun_ajaran->tahun_ajaran ?? '' }}";
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $("#modal").find(".modal-title").text("Pendaftaran Santri Baru - TA " + tahun_ajaran);
            $("#loadmodal").load(`/pendaftaran/create`);
        });

        $(document).on('click', '.btnEdit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const no_pendaftaran = $(this).attr("no_pendaftaran");
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $("#modal").find(".modal-title").text("Edit Data Pendaftaran Santri");
            $("#loadmodal").load(`/pendaftaran/${no_pendaftaran}/edit`);
        });

        $(document).on('click', '.btnShow', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const no_pendaftaran = $(this).attr("no_pendaftaran");
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $("#modal").find(".modal-title").text("Detail Formulir Pendaftaran");
            $("#loadmodal").load(`/pendaftaran/${no_pendaftaran}/show`);
        });

        $(document).on('click', '.btnRfid', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const no_pendaftaran = $(this).attr("no_pendaftaran");
            const namaSiswa = $(this).attr("nama_siswa");
            const rfidCode = $(this).attr("rfid_code") || '';

            $("#modalRfid").modal("show");
            $("#modalRfid").find(".modal-title").text("Atur Kartu RFID Santri");
            $("#modalRfid").find("#loadmodalRfid").html(`
                <form id="formRfid" onsubmit="event.preventDefault(); saveRfid('${no_pendaftaran}');" class="space-y-3" novalidate>
                    @csrf
                    <div class="field-group">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap Santri</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400 z-10">
                                <i class="ti ti-user text-sm"></i>
                            </div>
                            <input type="text"
                                   value="${namaSiswa}"
                                   readonly
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-600 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed">
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="rfid_input" class="block text-[11px] font-bold text-slate-700 mb-1">Kode Kartu RFID <span class="text-slate-400 font-normal">(Scan / Ketik)</span></label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400 z-10">
                                <i class="ti ti-nfc text-sm"></i>
                            </div>
                            <input type="text"
                                   id="rfid_input"
                                   value="${rfidCode}"
                                   placeholder="Tempelkan kartu pada scanner atau ketik kode..."
                                   autocomplete="off"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
                        </div>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50/80 px-3 py-2.5 text-xs text-blue-700 flex items-start gap-2.5">
                        <i class="ti ti-info-circle text-sm shrink-0 mt-0.5"></i>
                        <span class="leading-relaxed">Tempelkan kartu RFID pada alat scan, atau ketikkan kode secara manual. Kosongkan isian jika ingin menghapus kaitan kartu dari santri ini.</span>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition cursor-pointer" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" id="btnSaveRfid"
                                style="background-color: {{ $themeColor1 }};"
                                class="h-[34px] px-4 text-xs font-bold text-white rounded-lg shadow-xs hover:opacity-90 inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                            <i class="ti ti-device-floppy text-sm"></i>
                            <span>Simpan RFID</span>
                        </button>
                    </div>
                </form>
            `);
            setTimeout(() => $("#rfid_input").focus(), 300);
        });

        if (typeof $.fn.DataTable !== 'undefined' && $('#tabelsiswa').length) {
            $('#tabelsiswa').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("pendaftaran.getsiswa") }}',
                columns: [
                    { data: 'id_siswa', name: 'id_siswa' },
                    { data: 'nama_lengkap', name: 'nama_lengkap' },
                    { data: 'jenis_kelamin', name: 'jenis_kelamin' },
                    { data: 'tahun_masuk', name: 'tahun_masuk' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                language: {
                    search: "Cari Siswa:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
                }
            });
        }

        // Konfirmasi Delete Pendaftaran with Tailwind V2 Confirm
        $(document).on('click', '.btn-delete-pendaftaran', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const form = $(this).closest('form');
            const name = $(this).data('name') || 'santri ini';
            const noDaftar = $(this).data('no') || '';

            window.showDeleteConfirm({
                title: 'Hapus Data Pendaftaran?',
                message: 'Apakah Anda yakin ingin menghapus data pendaftaran untuk:',
                itemName: name,
                itemSub: noDaftar ? `No. Daftar: ${noDaftar}` : '',
                warningNote: 'Seluruh data santri dan berkas persyaratan akan dihapus permanen.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });

        window.saveRfid = function(no_pendaftaran) {
            const rfidInput = document.getElementById('rfid_input');
            const rfidCode = rfidInput ? rfidInput.value.trim() : '';
            const btnSave = $("#btnSaveRfid");

            btnSave.prop('disabled', true).addClass('opacity-75 cursor-not-allowed').html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');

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
                btnSave.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html('<i class="ti ti-device-floppy text-sm"></i> <span>Simpan RFID</span>');
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false,
                        customClass: { popup: 'rounded-xl shadow-2xl' }
                    }).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message,
                        buttonsStyling: false,
                        customClass: {
                            popup: 'rounded-xl shadow-2xl',
                            confirmButton: 'h-[34px] px-4 rounded-lg bg-emerald-900 text-white text-xs font-bold'
                        }
                    });
                }
            })
            .catch(() => {
                btnSave.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html('<i class="ti ti-device-floppy text-sm"></i> <span>Simpan RFID</span>');
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan pada server saat menyimpan RFID.',
                    buttonsStyling: false,
                    customClass: {
                        popup: 'rounded-xl shadow-2xl',
                        confirmButton: 'h-[34px] px-4 rounded-lg bg-emerald-900 text-white text-xs font-bold'
                    }
                });
            });
        };
    });
</script>
@endpush
