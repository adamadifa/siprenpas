@extends('layouts.app')
@section('titlepage', 'Monitoring Presensi')

@section('content')
@php
    $selectedTanggal = Request('tanggal', date('Y-m-d'));
    
    // Calculate Attendance Statistics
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

<div class="space-y-6">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Title & Subtitle -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0 font-bold border border-emerald-200 shadow-2xs">
                <i class="ti ti-fingerprint"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                    Monitoring Presensi
                </h1>
                <p class="text-xs text-slate-500 font-medium">
                    Monitoring log absensi harian, jam masuk & pulang, integrasi mesin biometrik, dan status kehadiran
                </p>
            </div>
        </div>

        <!-- Breadcrumb & Actions -->
        <div class="flex flex-col md:items-end gap-2.5">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500">MSDM & Layanan</span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Monitoring Presensi</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('izinabsen.index')
                    <a href="{{ route('izinabsen.index') }}" 
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                        <i class="ti ti-calendar-minus text-sm text-emerald-600"></i>
                        <span>Pengajuan Izin/Absen</span>
                    </a>
                @endcan
                <a href="{{ route('laporanmsdm.index') }}" 
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-file-text text-sm text-emerald-600"></i>
                    <span>Rekap Laporan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= 2. EXECUTIVE STATISTICS SUMMARY (UNIFIED EMERALD CANVAS) ================= -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-700 p-5 sm:p-6 text-white shadow-lg shadow-emerald-900/15 border border-emerald-600/30">
        <!-- Ambient Decorative Elements -->
        <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>
        <div class="absolute right-8 top-1/2 -translate-y-1/2 opacity-10 pointer-events-none">
            <i class="ti ti-fingerprint text-9xl"></i>
        </div>

        <div class="relative z-10 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-y-6 sm:gap-y-4">
            
            <!-- Segment 1: Total Karyawan -->
            <div class="flex items-center gap-3.5 pr-2">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white shrink-0 border border-white/20 shadow-inner">
                    <i class="ti ti-users text-lg sm:text-xl"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-emerald-200/80 uppercase tracking-wider truncate">Total Karyawan</div>
                    <div class="text-xl sm:text-2xl font-black text-white tracking-tight leading-tight mt-0.5">{{ $karyawan->total() }}</div>
                    <div class="text-[10px] text-emerald-100/70 font-medium flex items-center gap-1 mt-0.5 truncate">
                        <i class="ti ti-calendar text-[11px]"></i>
                        <span>{{ DateToIndo($selectedTanggal) }}</span>
                    </div>
                </div>
            </div>

            <!-- Divider 1 -->
            <div class="hidden sm:block w-[1px] bg-gradient-to-b from-transparent via-white/35 to-transparent self-center h-14 shrink-0 mx-auto"></div>

            <!-- Segment 2: Hadir (Masuk) -->
            <div class="flex items-center gap-3.5 px-2">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white shrink-0 border border-white/20 shadow-inner">
                    <i class="ti ti-circle-check text-lg sm:text-xl text-emerald-300"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-emerald-200/80 uppercase tracking-wider truncate">Hadir (Masuk)</div>
                    <div class="text-xl sm:text-2xl font-black text-white tracking-tight leading-tight mt-0.5">{{ $hadirCount }}</div>
                    <div class="text-[10px] text-emerald-100/70 font-medium flex items-center gap-1 mt-0.5 truncate">
                        <i class="ti ti-chart-pie text-[11px]"></i>
                        <span>{{ count($karyawan) > 0 ? round(($hadirCount / count($karyawan)) * 100) : 0 }}% tingkat hadir</span>
                    </div>
                </div>
            </div>

            <!-- Divider 2 -->
            <div class="hidden lg:block w-[1px] bg-gradient-to-b from-transparent via-white/35 to-transparent self-center h-14 shrink-0 mx-auto"></div>

            <!-- Segment 3: Terlambat -->
            <div class="flex items-center gap-3.5 px-2">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white shrink-0 border border-white/20 shadow-inner">
                    <i class="ti ti-clock-exclamation text-lg sm:text-xl text-rose-300"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-emerald-200/80 uppercase tracking-wider truncate">Terlambat</div>
                    <div class="text-xl sm:text-2xl font-black text-white tracking-tight leading-tight mt-0.5">{{ $terlambatCount }}</div>
                    <div class="text-[10px] text-emerald-100/70 font-medium flex items-center gap-1 mt-0.5 truncate">
                        <i class="ti ti-alert-triangle text-[11px] text-rose-200"></i>
                        <span>Check-in melebihi jadwal</span>
                    </div>
                </div>
            </div>

            <!-- Divider 3 -->
            <div class="hidden sm:block w-[1px] bg-gradient-to-b from-transparent via-white/35 to-transparent self-center h-14 shrink-0 mx-auto"></div>

            <!-- Segment 4: Izin / Cuti -->
            <div class="flex items-center gap-3.5 px-2">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white shrink-0 border border-white/20 shadow-inner">
                    <i class="ti ti-info-circle text-lg sm:text-xl text-amber-300"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-emerald-200/80 uppercase tracking-wider truncate">Izin / Cuti</div>
                    <div class="text-xl sm:text-2xl font-black text-white tracking-tight leading-tight mt-0.5">{{ $izinCount }}</div>
                    <div class="text-[10px] text-emerald-100/70 font-medium flex items-center gap-1 mt-0.5 truncate">
                        <i class="ti ti-clipboard-check text-[11px]"></i>
                        <span>Tercatat disetujui</span>
                    </div>
                </div>
            </div>

            <!-- Divider 4 -->
            <div class="hidden lg:block w-[1px] bg-gradient-to-b from-transparent via-white/35 to-transparent self-center h-14 shrink-0 mx-auto"></div>

            <!-- Segment 5: Sakit -->
            <div class="flex items-center gap-3.5 pl-2">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white shrink-0 border border-white/20 shadow-inner">
                    <i class="ti ti-medical-cross text-lg sm:text-xl text-blue-300"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-emerald-200/80 uppercase tracking-wider truncate">Sakit</div>
                    <div class="text-xl sm:text-2xl font-black text-white tracking-tight leading-tight mt-0.5">{{ $sakitCount }}</div>
                    <div class="text-[10px] text-emerald-100/70 font-medium flex items-center gap-1 mt-0.5 truncate">
                        <i class="ti ti-file-certificate text-[11px]"></i>
                        <span>Surat dokter</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ================= 3. CONSISTENT HORIZONTAL FILTER TOOLBAR ================= -->
    <form action="{{ route('presensi.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 w-full">
            
            <!-- Tanggal Input -->
            <div class="w-full sm:w-52 relative">
                <i class="ti ti-calendar absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                <input type="text" 
                       name="tanggal" 
                       value="{{ Request('tanggal', date('Y-m-d')) }}" 
                       placeholder="Pilih Tanggal..." 
                       class="flatpickr-date w-full pl-11 pr-4 py-2.5 sm:py-3 text-sm bg-white border border-slate-300/90 rounded-xl text-slate-800 font-medium placeholder-slate-400 shadow-xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
            </div>

            <!-- Unit Kerja Dropdown -->
            <div class="w-full sm:w-60 relative">
                <select name="kode_unit" 
                        id="kode_unit" 
                        class="select2Kodeunit w-full py-2.5 sm:py-3 text-sm bg-white border border-slate-300/90 rounded-xl text-slate-800 font-medium shadow-xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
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
                <i class="ti ti-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                <input type="text" 
                       name="nama_karyawan" 
                       value="{{ Request('nama_karyawan') }}" 
                       placeholder="Cari Nama Karyawan atau NPP..." 
                       class="w-full pl-11 pr-4 py-2.5 sm:py-3 text-sm bg-white border border-slate-300/90 rounded-xl text-slate-800 font-medium placeholder-slate-400 shadow-xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-xs transition inline-flex items-center justify-center gap-2 cursor-pointer active:scale-95 whitespace-nowrap">
                    <i class="ti ti-search text-base"></i>
                    <span>Cari</span>
                </button>
                @if(Request('tanggal') || Request('kode_unit') || Request('nama_karyawan'))
                    <a href="{{ route('presensi.index') }}" class="py-2.5 sm:py-3 px-3 bg-white hover:bg-slate-100 text-slate-600 border border-slate-300/90 rounded-xl font-semibold text-sm transition inline-flex items-center justify-center shrink-0 shadow-xs cursor-pointer" title="Reset Pencarian">
                        <i class="ti ti-refresh text-base"></i>
                    </a>
                @endif
            </div>

        </div>
    </form>

    <!-- ================= 4. DATA LIST FULL-WIDTH CARDS ================= -->
    <div class="space-y-2 sm:space-y-2.5">
        <!-- List Header Info -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <span class="font-bold text-slate-900 text-sm flex items-center gap-1.5">
                    <i class="ti ti-fingerprint text-emerald-600 text-base"></i>
                    <span>Daftar Presensi Karyawan</span>
                </span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                <span>Menampilkan <strong class="text-slate-800 font-bold">{{ $karyawan->firstItem() ?? 0 }}-{{ $karyawan->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold">{{ $karyawan->total() }}</strong> karyawan</span>
            </div>
            <div class="text-slate-400 font-medium">
                Tanggal: <strong class="text-slate-800 font-bold">{{ DateToIndo($selectedTanggal) }}</strong> | Hadir: <strong class="text-emerald-700 font-bold">{{ $hadirCount }}</strong> | Telat: <strong class="text-rose-600 font-bold">{{ $terlambatCount }}</strong> | Izin: <strong class="text-amber-600 font-bold">{{ $izinCount }}</strong> | Sakit: <strong class="text-blue-600 font-bold">{{ $sakitCount }}</strong>
            </div>
        </div>

        <!-- Cards List -->
        @forelse ($karyawan as $d)
            @php
                $jam_masuk_ref = $selectedTanggal . ' ' . $d->jam_masuk;
                $terlambat = hitungjamterlambat($d->jam_in, $jam_masuk_ref);
                $st = strtolower($d->status ?? '');
            @endphp
            <div class="bg-white border {{ $st === 'h' ? 'border-slate-200/90 hover:border-emerald-300/90' : ($st === 'i' || $st === 'c' ? 'border-amber-200/80 hover:border-amber-300' : ($st === 's' ? 'border-blue-200/80 hover:border-blue-300' : ($st === 'a' ? 'border-rose-200/80 hover:border-rose-300' : 'border-slate-200/90 hover:border-slate-300'))) }} rounded-xl px-3.5 py-3 sm:px-4 sm:py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    
                    <!-- Left: Identity & Attendance Details -->
                    <div class="flex items-center gap-3 sm:gap-3.5 flex-1 min-w-0">
                        <!-- Row Index Badge -->
                        <div class="hidden sm:flex w-6 h-6 rounded-md bg-slate-100 text-slate-400 text-[10px] font-bold items-center justify-center shrink-0 border border-slate-200/60">
                            {{ $loop->iteration + $karyawan->firstItem() - 1 }}
                        </div>

                        <!-- Photo Thumbnail with Status Dot -->
                        <div class="relative shrink-0">
                            @if (!empty($d->foto) && Storage::disk('public')->exists('photos/karyawan/' . $d->foto))
                                <img src="{{ getfotoKaryawan($d->foto) }}" alt="{{ $d->nama_lengkap }}" class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl object-cover border border-slate-200/90 shadow-2xs">
                            @else
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200/80 flex items-center justify-center text-emerald-800 font-extrabold text-sm sm:text-base shadow-2xs">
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
                            <!-- Top Row: Name, NPP, Unit, Status Pill, PIN -->
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                <h4 class="text-sm font-bold text-slate-800 group-hover:text-emerald-800 transition truncate max-w-[200px] sm:max-w-xs md:max-w-sm" title="{{ $d->nama_lengkap }}">
                                    {{ textCamelCase($d->nama_lengkap) }}
                                </h4>

                                <!-- NPP Badge -->
                                <span class="px-1.5 py-0.5 rounded text-[10.5px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200/80" title="NPP">
                                    {{ $d->npp }}
                                </span>

                                <!-- Unit Badge -->
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->nama_unit ?: '-' }}
                                </span>

                                <!-- Status Kehadiran Pill -->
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

                                <!-- PIN Mesin Badge -->
                                @if(!empty($d->pin))
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-medium bg-slate-50 text-slate-500 border border-slate-200 inline-flex items-center gap-0.5" title="PIN Mesin Biometrik">
                                        <i class="ti ti-device-desktop text-xs text-slate-400"></i>
                                        <span>PIN: {{ $d->pin }}</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Bottom Row: Meta Chips Flex (Jadwal Kerja, Scan IN, Scan OUT) -->
                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 mt-1 text-[11px] text-slate-500">
                                <!-- Jabatan / Dept -->
                                <span class="inline-flex items-center gap-1 font-semibold text-slate-700">
                                    <i class="ti ti-briefcase text-slate-400"></i>
                                    <span>{{ $d->nama_jabatan ?: 'Staff' }}</span>
                                    @if(!empty($d->nama_dept))
                                        <span class="text-slate-400 font-normal">({{ $d->nama_dept }})</span>
                                    @endif
                                </span>

                                <!-- Jadwal Kerja -->
                                @if($d->nama_jam_kerja)
                                    <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                        <span class="text-slate-300">•</span>
                                        <i class="ti ti-clock text-slate-400"></i>
                                        <span>{{ $d->nama_jam_kerja }} ({{ substr($d->jam_masuk, 0, 5) }} - {{ substr($d->jam_pulang, 0, 5) }})</span>
                                    </span>
                                @endif

                                <!-- Scan IN -->
                                <span class="inline-flex items-center gap-1">
                                    <span class="text-slate-300">•</span>
                                    @if($d->jam_in)
                                        <button type="button" 
                                                class="btnShowpresensi_in inline-flex items-center gap-1 px-1.5 py-0.2 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200/80 text-[10.5px] font-bold transition active:scale-95 cursor-pointer shadow-2xs"
                                                id="{{ $d->id }}" 
                                                status="in"
                                                title="Klik untuk melihat foto & lokasi masuk">
                                            <i class="ti ti-login-2 text-emerald-600"></i>
                                            <span>IN: {{ date('H:i', strtotime($d->jam_in)) }}</span>
                                        </button>
                                        @if($terlambat && ($terlambat['menitterlambat'] ?? 0) > 0)
                                            <span class="px-1 py-0.2 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Telat {{ $terlambat['menitterlambat'] }}m
                                            </span>
                                        @else
                                            <span class="px-1 py-0.2 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Tepat
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 text-slate-400 font-mono text-[10.5px]">
                                            <i class="ti ti-login-2"></i>
                                            <span>IN: --:--</span>
                                        </span>
                                    @endif
                                </span>

                                <!-- Scan OUT -->
                                <span class="inline-flex items-center gap-1">
                                    <span class="text-slate-300">•</span>
                                    @if($d->jam_out)
                                        <button type="button" 
                                                class="btnShowpresensi_in inline-flex items-center gap-1 px-1.5 py-0.2 rounded bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200/80 text-[10.5px] font-bold transition active:scale-95 cursor-pointer shadow-2xs"
                                                id="{{ $d->id }}" 
                                                status="out"
                                                title="Klik untuk melihat foto & lokasi pulang">
                                            <i class="ti ti-logout-2 text-blue-600"></i>
                                            <span>OUT: {{ date('H:i', strtotime($d->jam_out)) }}</span>
                                        </button>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-slate-400 font-mono text-[10.5px]">
                                            <i class="ti ti-logout-2"></i>
                                            <span>OUT: --:--</span>
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Compact Action Buttons Toolbar -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        <!-- Koreksi Presensi -->
                        <button type="button" 
                                class="koreksiPresensi h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 cursor-pointer shadow-2xs" 
                                npp="{{ Crypt::encrypt($d->npp) }}" 
                                tanggal="{{ $selectedTanggal }}" 
                                title="Koreksi Presensi">
                            <i class="ti ti-edit text-sm text-emerald-600"></i>
                            <span class="hidden sm:inline">Koreksi</span>
                        </button>

                        <!-- Data Mesin Fingerspot -->
                        <button type="button" 
                                class="btngetDatamesin h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 cursor-pointer shadow-2xs" 
                                pin="{{ $d->pin }}" 
                                tanggal="{{ $selectedTanggal }}" 
                                title="Cek Log Mesin Biometrik">
                            <i class="ti ti-device-desktop-analytics text-sm text-blue-600"></i>
                            <span class="hidden sm:inline">Mesin</span>
                        </button>

                        <!-- Hapus Presensi -->
                        @if($d->id)
                            <form action="{{ route('presensi.delete', $d->id) }}" method="POST" class="formDeletePresensi m-0">
                                @csrf
                                @method('DELETE')
                                <button type="button" 
                                        class="btnDeletePresensi w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 text-xs font-semibold inline-flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs" 
                                        title="Hapus Presensi Hari Ini">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/90 rounded-2xl p-12 text-center shadow-xs">
                <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3.5 text-2xl border border-slate-200/80">
                    <i class="ti ti-fingerprint-off text-3xl"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Data Presensi</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                    Data karyawan atau rekam presensi tidak ditemukan untuk tanggal dan kriteria filter yang Anda pilih.
                </p>
                <a href="{{ route('presensi.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-refresh text-base"></i>
                    <span>Reset Filter Tanggal Hari Ini</span>
                </a>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="pt-4">
            {{ $karyawan->links('vendor.pagination.custom-tailwind') }}
        </div>
    </div>

</div>

<!-- Modal Form Component -->
<x-modal-form id="modal" size="modal-lg" show="loadmodal" title="" />
@endsection

@push('myscript')
<script>
    $(function() {
        const loadingSpinner = `
            <div class="flex items-center justify-center p-8">
                <div class="w-8 h-8 border-4 border-emerald-600 border-t-transparent rounded-full animate-spin"></div>
            </div>
        `;

        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: true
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

        // Hapus Presensi Confirmation
        $(document).on('click', '.btnDeletePresensi', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Hapus Data Presensi?',
                text: "Rekam kehadiran karyawan ini pada tanggal yang dipilih akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#064e3b',
                cancelButtonColor: '#e11d48',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
