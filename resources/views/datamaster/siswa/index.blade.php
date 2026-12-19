@extends('layouts.app')
@section('titlepage', 'Data Siswa')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
    $totalSiswa = $stats['total_siswa'] ?? 0;
    $lakiPersen = $totalSiswa > 0 ? round((($stats['laki_laki'] ?? 0) / $totalSiswa) * 100) : 0;
    $perempuanPersen = $totalSiswa > 0 ? round((($stats['perempuan'] ?? 0) / $totalSiswa) * 100) : 0;
@endphp

@section('content')
<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ti ti-school text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Siswa</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Manajemen data induk siswa, biodata lengkap, dan riwayat administrasi santri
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
                    <i class="ti ti-database text-sm"></i>
                    <span>Master Data</span>
                </span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Siswa</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                @can('siswa.create')
                    <button type="button" id="btnCreate"
                            class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Siswa</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. STATISTIC CARDS STRIP (SOLID) ================= -->
    <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
         style="background-color: {{ $themeColor1 }};">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
            <!-- Total Siswa -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Siswa</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">
                        {{ number_format($stats['total_siswa'] ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] text-white/60 block">Semua angkatan (100%)</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-school text-4xl"></i>
                </div>
            </div>

            <!-- Laki-Laki -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Laki-Laki (Putra)</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">
                        {{ number_format($stats['laki_laki'] ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] text-white/60 block">{{ $lakiPersen }}% santri putra</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-gender-male text-4xl"></i>
                </div>
            </div>

            <!-- Perempuan -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Perempuan (Putri)</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">
                        {{ number_format($stats['perempuan'] ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] text-white/60 block">{{ $perempuanPersen }}% santri putri</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-gender-female text-4xl"></i>
                </div>
            </div>

            <!-- Siswa Baru -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Siswa Baru</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">
                        {{ number_format($stats['siswa_baru'] ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] text-white/60 block">
                        Tahun masuk {{ $tahun_ppdb ?? (config('global.tahun_ppdb') ?? date('Y')) }}
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-sparkles text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER TOOLBAR & VIEW SWITCHER ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <form action="{{ route('siswa.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-2 w-full">
            <!-- Search Input -->
            <div class="flex-1 min-w-0 w-full relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-search text-sm"></i>
                </div>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ Request('nama_lengkap') }}"
                       placeholder="Cari Nama Siswa / ID Siswa / NISN..."
                       class="w-full h-[34px] pl-8 pr-4 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
            </div>

            <!-- Tahun Masuk Filter -->
            <div class="w-full md:w-52 shrink-0 relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-calendar text-sm"></i>
                </div>
                <select name="tahun_masuk" id="tahun_masuk"
                        class="w-full h-[34px] appearance-none pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">Semua Tahun Masuk</option>
                    @foreach ($list_tahun_masuk as $t)
                        <option value="{{ $t->tahun_masuk }}" {{ Request('tahun_masuk') == $t->tahun_masuk ? 'selected' : '' }}>
                            Tahun Masuk {{ $t->tahun_masuk }}
                        </option>
                    @endforeach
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
                @if(Request('nama_lengkap') || Request('tahun_masuk'))
                    <a href="{{ route('siswa.index') }}"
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
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $siswa->firstItem() ?? 0 }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $siswa->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $siswa->total() }}</strong> siswa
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
        @forelse ($siswa as $d)
            @php
                $fotoSiswa = null;
                if (!empty($d->pendaftaran) && !empty($d->pendaftaran->foto)) {
                    $fotoSiswa = $d->pendaftaran->foto;
                } elseif (!empty($d->foto)) {
                    $fotoSiswa = $d->foto;
                }
            @endphp
            <div class="bg-white border border-slate-200/80 hover:border-emerald-300/90 rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <!-- Left: Identity & Details -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="hidden sm:flex w-7 h-7 rounded-lg bg-slate-100/90 text-slate-500 text-xs font-mono font-bold items-center justify-center shrink-0 tabular-nums">
                            {{ $loop->iteration + $siswa->firstItem() - 1 }}
                        </div>

                        <!-- Photo Thumbnail with Gender Dot -->
                        <div class="relative shrink-0">
                            @if ($fotoSiswa && Storage::disk('public')->exists('photos/pendaftaran/' . $fotoSiswa))
                                <img src="{{ asset('storage/photos/pendaftaran/' . $fotoSiswa) }}" alt="{{ $d->nama_lengkap }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200/80 shadow-2xs">
                            @elseif ($fotoSiswa && Storage::disk('public')->exists('photos/siswa/' . $fotoSiswa))
                                <img src="{{ asset('storage/photos/siswa/' . $fotoSiswa) }}" alt="{{ $d->nama_lengkap }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200/80 shadow-2xs">
                            @else
                                <div class="w-11 h-11 rounded-xl {{ $d->jenis_kelamin == 'L' ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-rose-50 border-rose-200 text-rose-700' }} border flex items-center justify-center font-extrabold text-sm shadow-2xs">
                                    {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                            @if($d->jenis_kelamin == 'L')
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-blue-600 text-white flex items-center justify-center text-[8px] ring-2 ring-white" title="Laki-laki">
                                    <i class="ti ti-gender-male"></i>
                                </span>
                            @else
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-rose-500 text-white flex items-center justify-center text-[8px] ring-2 ring-white" title="Perempuan">
                                    <i class="ti ti-gender-female"></i>
                                </span>
                            @endif
                        </div>

                        <!-- 2-Line Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h4 class="text-sm font-bold text-slate-900 truncate max-w-[220px] sm:max-w-xs md:max-w-sm" title="{{ $d->nama_lengkap }}">
                                    {{ ucwords(strtolower($d->nama_lengkap)) }}
                                </h4>
                                <span class="px-1.5 py-0.5 rounded text-[10.5px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->id_siswa }}
                                </span>
                                <span class="px-1.5 py-0.5 rounded text-[10.5px] font-semibold text-slate-600 bg-slate-50 border border-slate-200/60">
                                    NISN: {{ $d->nisn ?? '-' }}
                                </span>
                                @if($d->jenis_kelamin == 'L')
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">Laki-laki</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">Perempuan</span>
                                @endif
                                @if(!empty($d->tahun_masuk))
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white"
                                          style="background-color: {{ $themeColor1 }};">
                                        Masuk {{ $d->tahun_masuk }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-1 text-[11px] text-slate-500">
                                @if(!empty($d->tempat_lahir) || !empty($d->tanggal_lahir))
                                    <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                        <i class="ti ti-calendar text-slate-400"></i>
                                        <span>{{ !empty($d->tempat_lahir) ? $d->tempat_lahir . ', ' : '' }}{{ !empty($d->tanggal_lahir) ? DateToIndo($d->tanggal_lahir) : '-' }}</span>
                                    </span>
                                @endif
                                @if(!empty($d->no_hp_orang_tua))
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-phone text-slate-400"></i>
                                        <span>Ortu: {{ $d->no_hp_orang_tua }}</span>
                                    </span>
                                @endif
                                @if(!empty($d->alamat))
                                    <span class="inline-flex items-center gap-1 text-slate-400 max-w-[200px] sm:max-w-xs truncate" title="{{ $d->alamat }}">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-map-pin text-slate-400"></i>
                                        <span class="truncate">{{ $d->alamat }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right: Action Buttons Toolbar -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        @can('siswa.show')
                            <a href="{{ route('siswa.show', Crypt::encrypt($d->id_siswa)) }}"
                               class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold transition active:scale-95 inline-flex items-center gap-1"
                               title="Lihat Profil Siswa">
                                <i class="ti ti-file-description text-sm text-blue-600"></i>
                                <span>Detail</span>
                            </a>
                        @endcan

                        @can('siswa.edit')
                            <button type="button"
                                    class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold transition active:scale-95 btnEdit inline-flex items-center gap-1 cursor-pointer"
                                    id_siswa="{{ Crypt::encrypt($d->id_siswa) }}"
                                    title="Edit Data Siswa">
                                <i class="ti ti-edit text-sm text-emerald-600"></i>
                                <span>Edit</span>
                            </button>
                        @endcan

                        @can('siswa.delete')
                            <form method="POST" class="deleteform inline-flex m-0 p-0" action="{{ route('siswa.delete', Crypt::encrypt($d->id_siswa)) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-300 flex items-center justify-center transition active:scale-95 btn-delete-siswa cursor-pointer"
                                        data-name="{{ $d->nama_lengkap }}"
                                        data-id="{{ $d->id_siswa }}"
                                        title="Hapus Data Siswa">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/80 rounded-xl p-12 text-center text-slate-400 shadow-2xs">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center mx-auto mb-2.5 text-slate-400 text-xl">
                    <i class="ti ti-school-off"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Data Siswa</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Silakan sesuaikan kata kunci pencarian atau klik tombol Tambah Siswa di atas untuk menambahkan data siswa baru.</p>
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
                                    <span class="text-xs font-bold">Daftar Data Siswa</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 font-mono tabular-nums">
                                    {{ $siswa->total() }} data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-10 text-center">No</th>
                        <th class="py-2 px-3">ID Siswa</th>
                        <th class="py-2 px-3">NISN</th>
                        <th class="py-2 px-3 min-w-[200px]">Nama Lengkap</th>
                        <th class="py-2 px-3 text-center">L/P</th>
                        <th class="py-2 px-3">Tempat, Tgl Lahir</th>
                        <th class="py-2 px-3">HP Ortu</th>
                        <th class="py-2 px-3 text-center">Masuk</th>
                        <th class="py-2 px-3 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700 font-medium bg-white">
                    @forelse ($siswa as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono tabular-nums text-slate-500">
                                {{ $loop->iteration + $siswa->firstItem() - 1 }}
                            </td>
                            <td class="py-1.5 px-3 font-mono font-bold text-slate-800">
                                {{ $d->id_siswa }}
                            </td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">
                                {{ $d->nisn ?? '-' }}
                            </td>
                            <td class="py-1.5 px-3 font-bold text-slate-900">
                                {{ ucwords(strtolower($d->nama_lengkap)) }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if($d->jenis_kelamin == 'L')
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">L</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">P</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-slate-600">
                                {{ !empty($d->tempat_lahir) ? $d->tempat_lahir . ', ' : '' }}{{ !empty($d->tanggal_lahir) ? DateToIndo($d->tanggal_lahir) : '-' }}
                            </td>
                            <td class="py-1.5 px-3 font-mono text-slate-600">
                                {{ $d->no_hp_orang_tua ?? '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-center font-mono font-bold text-slate-800">
                                {{ $d->tahun_masuk ?? '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('siswa.show')
                                        <a href="{{ route('siswa.show', Crypt::encrypt($d->id_siswa)) }}"
                                           class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 inline-flex items-center justify-center transition active:scale-95"
                                           title="Detail Siswa">
                                            <i class="ti ti-eye text-xs"></i>
                                        </a>
                                    @endcan
                                    @can('siswa.edit')
                                        <button type="button"
                                                class="w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center justify-center transition active:scale-95 btnEdit cursor-pointer"
                                                id_siswa="{{ Crypt::encrypt($d->id_siswa) }}"
                                                title="Edit Siswa">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('siswa.delete')
                                        <form method="POST" class="deleteform inline-flex m-0 p-0" action="{{ route('siswa.delete', Crypt::encrypt($d->id_siswa)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 btn-delete-siswa cursor-pointer"
                                                    data-name="{{ $d->nama_lengkap }}"
                                                    data-id="{{ $d->id_siswa }}"
                                                    title="Hapus Siswa">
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
                                <span class="text-xs font-semibold">Belum ada data siswa</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($siswa->hasPages())
        <div class="bg-white border border-slate-200/80 rounded-xl p-3 shadow-2xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $siswa->firstItem() }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $siswa->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $siswa->total() }}</strong> total data
            </div>
            <div>
                {{ $siswa->links('vendor.pagination.custom-tailwind') }}
            </div>
        </div>
    @endif

</div>

<!-- ================= MODAL CONTAINER ================= -->
<x-modal-form id="modal" size="modal-lg" show="loadmodal" title="" icon="ti ti-school" />

@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-9 h-9 border-3 border-t-transparent rounded-full animate-spin mx-auto mb-3" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-bold text-slate-700">Memuat Formulir Data Siswa...</div>
            </div>
        `;

        $("#btnCreate").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $("#modal").find(".modal-title").text("Tambah Data Siswa Baru");
            $("#loadmodal").load(`/siswa/create`);
        });

        $(document).on('click', ".btnEdit", function(e) {
            e.preventDefault();
            e.stopPropagation();
            var id_siswa = $(this).attr("id_siswa");
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $("#modal").find(".modal-title").text("Edit Data Siswa");
            $("#loadmodal").load(`/siswa/${id_siswa}/edit`);
        });

        // Delete Confirm with V2 SweetAlert2 Helper
        $(document).on('click', ".btn-delete-siswa", function(e) {
            e.preventDefault();
            e.stopPropagation();
            var form = $(this).closest('form');
            var name = $(this).data('name') || 'siswa ini';
            var idSiswa = $(this).data('id') || '';

            if (typeof window.showDeleteConfirm === 'function') {
                window.showDeleteConfirm({
                    title: 'Hapus Data Siswa?',
                    message: 'Apakah Anda yakin ingin menghapus data siswa berikut?',
                    itemName: name,
                    itemSub: idSiswa ? `ID Siswa: ${idSiswa}` : '',
                    warningNote: 'Seluruh data akademik, presensi, dan riwayat yang terkait dengan siswa ini akan dihapus secara permanen.',
                    confirmText: 'Ya, Hapus',
                    onConfirm: () => form.get(0).submit()
                });
            } else {
                form.get(0).submit();
            }
        });
    });
</script>
@endpush
