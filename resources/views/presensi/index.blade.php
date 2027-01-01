@extends('layouts.app')
@section('titlepage', 'Monitoring Presensi')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $selectedTanggal = Request('tanggal', date('Y-m-d'));

    $hadirCount = 0;
    $izinCount = 0;
    $sakitCount = 0;
    $alphaCount = 0;
    $terlambatCount = 0;

    foreach ($karyawan as $item) {
        $st = strtolower($item->status ?? '');
        if ($st === 'h') {
            $hadirCount++;
            if (!empty($item->jam_in) && !empty($item->jam_masuk)) {
                $jam_masuk_ref = $selectedTanggal . ' ' . $item->jam_masuk;
                $tlt = hitungjamterlambat($item->jam_in, $jam_masuk_ref);
                if ($tlt && ($tlt['menitterlambat'] ?? 0) > 0) {
                    $terlambatCount++;
                }
            }
        } elseif ($st === 'i' || $st === 'c') {
            $izinCount++;
        } elseif ($st === 's') {
            $sakitCount++;
        } elseif ($st === 'a') {
            $alphaCount++;
        }
    }
@endphp

<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-fingerprint text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Monitoring Presensi</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Monitoring log absensi harian, jam masuk & pulang, integrasi mesin biometrik, dan status kehadiran
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-[11px] text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-xs"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="text-slate-500">MSDM & Layanan</span>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="font-bold text-slate-700">Monitoring Presensi</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('izinabsen.index')
                    <a href="{{ route('izinabsen.index') }}"
                       class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                        <i class="ti ti-calendar-minus text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span>Pengajuan Izin/Absen</span>
                    </a>
                @endcan
                <a href="{{ route('laporanmsdm.index') }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-file-text text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>Rekap Laporan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= 2. EXECUTIVE STATISTICS STRIP (SOLID THEME COLOR) ================= -->
    <div class="relative overflow-hidden rounded-xl p-4 text-white shadow-xs border border-black/10"
         style="background-color: {{ $themeColor1 }};">
        <div class="absolute right-6 top-1/2 -translate-y-1/2 opacity-10 pointer-events-none">
            <i class="ti ti-fingerprint text-8xl"></i>
        </div>

        <div class="relative z-10 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Total Karyawan -->
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-white shrink-0 border border-white/20">
                    <i class="ti ti-users text-base"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-semibold text-white/75 uppercase tracking-wider truncate">Total Karyawan</div>
                    <div class="text-lg font-extrabold text-white tracking-tight leading-tight tabular-nums">{{ $karyawan->total() }}</div>
                    <div class="text-[10px] text-white/70 font-medium truncate tabular-nums">{{ DateToIndo($selectedTanggal) }}</div>
                </div>
            </div>

            <!-- Hadir -->
            <div class="flex items-center gap-3 lg:border-l lg:border-white/15 lg:pl-4">
                <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-emerald-300 shrink-0 border border-white/20">
                    <i class="ti ti-circle-check text-base"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-semibold text-white/75 uppercase tracking-wider truncate">Hadir (Masuk)</div>
                    <div class="text-lg font-extrabold text-white tracking-tight leading-tight tabular-nums">{{ $hadirCount }}</div>
                    <div class="text-[10px] text-white/70 font-medium truncate tabular-nums">{{ count($karyawan) > 0 ? round(($hadirCount / count($karyawan)) * 100) : 0 }}% tingkat hadir</div>
                </div>
            </div>

            <!-- Terlambat -->
            <div class="flex items-center gap-3 lg:border-l lg:border-white/15 lg:pl-4">
                <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-rose-300 shrink-0 border border-white/20">
                    <i class="ti ti-clock-exclamation text-base"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-semibold text-white/75 uppercase tracking-wider truncate">Terlambat</div>
                    <div class="text-lg font-extrabold text-white tracking-tight leading-tight tabular-nums">{{ $terlambatCount }}</div>
                    <div class="text-[10px] text-white/70 font-medium truncate">Melebihi jadwal</div>
                </div>
            </div>

            <!-- Izin / Cuti -->
            <div class="flex items-center gap-3 lg:border-l lg:border-white/15 lg:pl-4">
                <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-amber-300 shrink-0 border border-white/20">
                    <i class="ti ti-info-circle text-base"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-semibold text-white/75 uppercase tracking-wider truncate">Izin / Cuti</div>
                    <div class="text-lg font-extrabold text-white tracking-tight leading-tight tabular-nums">{{ $izinCount }}</div>
                    <div class="text-[10px] text-white/70 font-medium truncate">Tercatat disetujui</div>
                </div>
            </div>

            <!-- Sakit -->
            <div class="flex items-center gap-3 lg:border-l lg:border-white/15 lg:pl-4">
                <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-sky-300 shrink-0 border border-white/20">
                    <i class="ti ti-medical-cross text-base"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-semibold text-white/75 uppercase tracking-wider truncate">Sakit</div>
                    <div class="text-lg font-extrabold text-white tracking-tight leading-tight tabular-nums">{{ $sakitCount }}</div>
                    <div class="text-[10px] text-white/70 font-medium truncate">Surat dokter</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER TOOLBAR ================= -->
    <form action="{{ route('presensi.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row gap-2 w-full">
            <!-- Tanggal Input -->
            <div class="w-full sm:w-48 relative">
                <i class="ti ti-calendar absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <input type="text"
                       name="tanggal"
                       value="{{ Request('tanggal', date('Y-m-d')) }}"
                       readonly
                       placeholder="Pilih Tanggal..."
                       class="flatpickr-date w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-semibold tabular-nums placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
            </div>

            <!-- Unit Kerja Dropdown -->
            <div class="w-full sm:w-56 relative">
                <i class="ti ti-building absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-20"></i>
                <select name="kode_unit"
                        id="kode_unit"
                        class="select2Kodeunit w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium shadow-2xs focus:outline-hidden transition">
                    <option value="">Semua Unit Kerja</option>
                    @foreach ($unit as $u)
                        <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                            {{ strtoupper($u->nama_unit) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search Nama / NPP -->
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                <input type="text"
                       name="nama_karyawan"
                       value="{{ Request('nama_karyawan') }}"
                       placeholder="Cari Nama Karyawan atau NPP..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                        style="background-color: {{ $themeColor1 }};"
                        class="w-full sm:w-auto h-[38px] px-4 text-white font-semibold text-xs rounded-lg shadow-2xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer hover:opacity-90 active:scale-95 whitespace-nowrap">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('tanggal') || Request('kode_unit') || Request('nama_karyawan'))
                    <a href="{{ route('presensi.index') }}"
                       class="h-[38px] w-[38px] bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0 shadow-2xs cursor-pointer"
                       title="Reset Pencarian">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 4. DATA LIST FULL-WIDTH CARDS ================= -->
    <div class="space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 px-1 text-[11px]">
            <div class="flex items-center gap-2 text-slate-500">
                <span class="font-bold text-slate-800 text-xs flex items-center gap-1.5">
                    <i class="ti ti-fingerprint text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>Daftar Presensi Karyawan</span>
                </span>
                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                <span class="tabular-nums">Menampilkan <strong class="text-slate-800">{{ $karyawan->firstItem() ?? 0 }}-{{ $karyawan->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ $karyawan->total() }}</strong> karyawan</span>
            </div>
            <div class="text-slate-400 font-medium tabular-nums">
                Tanggal: <strong class="text-slate-700">{{ DateToIndo($selectedTanggal) }}</strong> &bull; Hadir: <strong class="text-emerald-700">{{ $hadirCount }}</strong> &bull; Telat: <strong class="text-rose-600">{{ $terlambatCount }}</strong> &bull; Izin: <strong class="text-amber-600">{{ $izinCount }}</strong> &bull; Sakit: <strong class="text-blue-600">{{ $sakitCount }}</strong>
            </div>
        </div>

        @forelse ($karyawan as $d)
            @php
                $jam_masuk_ref = $selectedTanggal . ' ' . $d->jam_masuk;
                $terlambat = hitungjamterlambat($d->jam_in, $jam_masuk_ref);
                $st = strtolower($d->status ?? '');
            @endphp
            <div class="bg-white border border-slate-200/90 hover:border-slate-300 rounded-xl px-3.5 py-2.5 shadow-2xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">

                    <!-- Left: Identity & Attendance Details -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="hidden sm:flex w-6 h-6 rounded-md bg-slate-100 text-slate-500 text-[10px] font-bold items-center justify-center shrink-0 border border-slate-200/70 tabular-nums">
                            {{ $loop->iteration + $karyawan->firstItem() - 1 }}
                        </div>

                        <!-- Photo Thumbnail with Status Dot -->
                        <div class="relative shrink-0">
                            @if (!empty($d->foto) && Storage::disk('public')->exists('photos/karyawan/' . $d->foto))
                                <img src="{{ getfotoKaryawan($d->foto) }}" alt="{{ $d->nama_lengkap }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200/90">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200/80 flex items-center justify-center text-slate-700 font-extrabold text-sm">
                                    {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                            @if($st === 'h')
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white flex items-center justify-center text-white text-[8px]" title="Hadir">
                                    <i class="ti ti-check"></i>
                                </span>
                            @elseif($st === 'i' || $st === 'c')
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-amber-500 ring-2 ring-white flex items-center justify-center text-white text-[8px]" title="Izin/Cuti">
                                    <i class="ti ti-info-circle"></i>
                                </span>
                            @elseif($st === 's')
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-blue-500 ring-2 ring-white flex items-center justify-center text-white text-[8px]" title="Sakit">
                                    <i class="ti ti-medical-cross"></i>
                                </span>
                            @elseif($st === 'a')
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-rose-500 ring-2 ring-white flex items-center justify-center text-white text-[8px]" title="Alpha">
                                    <i class="ti ti-x"></i>
                                </span>
                            @else
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-slate-300 ring-2 ring-white flex items-center justify-center text-slate-600 text-[8px]" title="Belum Absen">
                                    <i class="ti ti-minus"></i>
                                </span>
                            @endif
                        </div>

                        <!-- Info Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 truncate max-w-[200px] sm:max-w-xs" title="{{ $d->nama_lengkap }}">
                                    {{ textCamelCase($d->nama_lengkap) }}
                                </h4>

                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80 tabular-nums" title="NPP">
                                    {{ $d->npp }}
                                </span>

                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-slate-100 text-slate-600 border border-slate-200/80">
                                    {{ $d->nama_unit ?: '-' }}
                                </span>

                                @if($st === 'h')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Hadir</span>
                                    </span>
                                @elseif($st === 'i')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <span>Izin</span>
                                    </span>
                                @elseif($st === 's')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        <span>Sakit</span>
                                    </span>
                                @elseif($st === 'c')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 bg-cyan-50 text-cyan-700 border border-cyan-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span>
                                        <span>Cuti</span>
                                    </span>
                                @elseif($st === 'a')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold inline-flex items-center gap-1 bg-rose-50 text-rose-700 border border-rose-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <span>Alpha</span>
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-medium inline-flex items-center gap-1 bg-slate-100 text-slate-600 border border-slate-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        <span>Belum Absen</span>
                                    </span>
                                @endif

                                @if(!empty($d->pin))
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-slate-50 text-slate-500 border border-slate-200 inline-flex items-center gap-0.5 tabular-nums" title="PIN Mesin Biometrik">
                                        <i class="ti ti-device-desktop text-xs text-slate-400"></i>
                                        <span>PIN: {{ $d->pin }}</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Bottom Meta -->
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 mt-1 text-[11px] text-slate-500">
                                <span class="inline-flex items-center gap-1 font-semibold text-slate-700">
                                    <i class="ti ti-briefcase text-slate-400"></i>
                                    <span>{{ $d->nama_jabatan ?: 'Staff' }}</span>
                                    @if(!empty($d->nama_dept))
                                        <span class="text-slate-400 font-normal">({{ $d->nama_dept }})</span>
                                    @endif
                                </span>

                                @if($d->nama_jam_kerja)
                                    <span class="inline-flex items-center gap-1 text-slate-600 font-medium tabular-nums">
                                        <span class="text-slate-300">&bull;</span>
                                        <i class="ti ti-clock text-slate-400"></i>
                                        <span>{{ $d->nama_jam_kerja }} ({{ substr($d->jam_masuk, 0, 5) }} - {{ substr($d->jam_pulang, 0, 5) }})</span>
                                    </span>
                                @endif

                                <span class="inline-flex items-center gap-1 tabular-nums">
                                    <span class="text-slate-300">&bull;</span>
                                    @if($d->jam_in)
                                        <button type="button"
                                                class="btnShowpresensi_in inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200/80 text-[10px] font-bold transition active:scale-95 cursor-pointer"
                                                id="{{ $d->id }}"
                                                status="in"
                                                title="Klik untuk melihat foto & lokasi masuk">
                                            <i class="ti ti-login-2 text-emerald-600"></i>
                                            <span>IN: {{ date('H:i', strtotime($d->jam_in)) }}</span>
                                        </button>
                                        @if($terlambat && ($terlambat['menitterlambat'] ?? 0) > 0)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Telat {{ $terlambat['menitterlambat'] }}m
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Tepat
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 text-slate-400 text-[10.5px]">
                                            <i class="ti ti-login-2"></i>
                                            <span>IN: --:--</span>
                                        </span>
                                    @endif
                                </span>

                                <span class="inline-flex items-center gap-1 tabular-nums">
                                    <span class="text-slate-300">&bull;</span>
                                    @if($d->jam_out)
                                        <button type="button"
                                                class="btnShowpresensi_in inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200/80 text-[10px] font-bold transition active:scale-95 cursor-pointer"
                                                id="{{ $d->id }}"
                                                status="out"
                                                title="Klik untuk melihat foto & lokasi pulang">
                                            <i class="ti ti-logout-2 text-blue-600"></i>
                                            <span>OUT: {{ date('H:i', strtotime($d->jam_out)) }}</span>
                                        </button>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-slate-400 text-[10.5px]">
                                            <i class="ti ti-logout-2"></i>
                                            <span>OUT: --:--</span>
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Action Buttons -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        <button type="button"
                                class="koreksiPresensi h-[30px] px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95 cursor-pointer"
                                npp="{{ Crypt::encrypt($d->npp) }}"
                                tanggal="{{ $selectedTanggal }}"
                                title="Koreksi Presensi">
                            <i class="ti ti-edit text-xs"></i>
                            <span class="hidden sm:inline">Koreksi</span>
                        </button>

                        <button type="button"
                                class="btngetDatamesin h-[30px] px-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold inline-flex items-center gap-1 transition active:scale-95 cursor-pointer"
                                pin="{{ $d->pin }}"
                                tanggal="{{ $selectedTanggal }}"
                                title="Cek Log Mesin Biometrik">
                            <i class="ti ti-device-desktop-analytics text-xs text-slate-500"></i>
                            <span class="hidden sm:inline">Mesin</span>
                        </button>

                        @if($d->id)
                            <form action="{{ route('presensi.delete', $d->id) }}" method="POST" class="inline-flex m-0 p-0 formDeletePresensi">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btnDeletePresensi w-[30px] h-[30px] rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 text-xs font-semibold inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                        data-nama="{{ textCamelCase($d->nama_lengkap) }}"
                                        title="Hapus Presensi Hari Ini">
                                    <i class="ti ti-trash text-xs"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/90 rounded-xl p-10 text-center shadow-xs">
                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center mx-auto mb-3 text-xl border border-slate-200/80">
                    <i class="ti ti-fingerprint-off"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Data Presensi</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-3.5">
                    Data karyawan atau rekam presensi tidak ditemukan untuk tanggal dan kriteria filter yang Anda pilih.
                </p>
                <a href="{{ route('presensi.index') }}"
                   style="background-color: {{ $themeColor1 }};"
                   class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-semibold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                    <i class="ti ti-refresh text-sm"></i>
                    <span>Reset Filter Tanggal Hari Ini</span>
                </a>
            </div>
        @endforelse

        <div class="pt-2">
            {{ $karyawan->links('vendor.pagination.custom-tailwind') }}
        </div>
    </div>

</div>

<!-- Modal Form Component -->
<x-modal-form id="modal" size="modal-lg" show="loadmodal" title="" icon="ti ti-fingerprint" />
@endsection

@push('myscript')
<script>
    $(function() {
        const loadingSpinner = `
            <div class="p-10 text-center bg-white">
                <div class="w-8 h-8 border-2 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-semibold text-slate-600">Memuat Data...</div>
            </div>
        `;

        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        // Koreksi Presensi Modal
        $(document).on('click', '.koreksiPresensi', function(e) {
            e.preventDefault();
            let npp = $(this).attr('npp');
            let tanggal = $(this).attr('tanggal');

            $('#modal').modal('show');
            $('#modal').find('.modal-title').text('Koreksi Presensi Karyawan');
            $('#loadmodal').html(loadingSpinner);

            $.ajax({
                type: 'POST',
                url: "{{ route('presensi.edit') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    npp: npp,
                    tanggal: tanggal
                },
                cache: false,
                success: function(res) {
                    $('#loadmodal').html(res);
                },
                error: function() {
                    $('#loadmodal').html('<div class="p-4 text-center text-rose-600 text-xs">Gagal memuat data koreksi.</div>');
                }
            });
        });

        // Detail Presensi (Foto In & Out)
        $(document).on('click', '.btnShowpresensi_in, .btnShowpresensi_out', function(e) {
            e.preventDefault();
            const id = $(this).attr("id");
            const status = $(this).attr("status");

            $("#modal").modal("show");
            $("#modal").find(".modal-title").text("Detail Presensi & Lokasi (" + (status === 'in' ? 'Masuk' : 'Pulang') + ")");
            $("#loadmodal").html(loadingSpinner);
            $("#loadmodal").load(`/presensi/${id}/${status}/show`);
        });

        // Data Mesin Fingerspot
        $(document).on('click', '.btngetDatamesin', function(e) {
            e.preventDefault();
            var pin = $(this).attr("pin");
            var tanggal = $(this).attr("tanggal");

            $("#modal").modal("show");
            $("#modal").find(".modal-title").text("Log Data Mesin Biometrik");
            $("#loadmodal").html(loadingSpinner);

            $.ajax({
                type: 'POST',
                url: '/presensi/getdatamesin',
                data: {
                    _token: "{{ csrf_token() }}",
                    pin: pin,
                    tanggal: tanggal
                },
                cache: false,
                success: function(respond) {
                    $("#loadmodal").html(respond);
                },
                error: function() {
                    $("#loadmodal").html('<div class="p-4 text-center text-rose-600 text-xs">Gagal mengambil data mesin biometrik.</div>');
                }
            });
        });

        // Hapus Presensi Confirmation (V2)
        $(document).on('click', '.btnDeletePresensi', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'karyawan ini';

            window.showDeleteConfirm({
                title: 'Hapus Data Presensi?',
                message: 'Rekam kehadiran karyawan ini pada tanggal yang dipilih akan dihapus permanen.',
                itemName: nama,
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
