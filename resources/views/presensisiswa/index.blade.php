@extends('layouts.app')
@section('titlepage', 'Monitoring Presensi Siswa')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
        $isSuperAdmin = auth()->user()->hasRole('super admin');
        $hasFilter = Request('nama_lengkap') || Request('kode_unit') || Request('tingkat') || Request('kode_kelas') || Request('kode_ta') || (Request('tanggal') && Request('tanggal') != date('Y-m-d'));
    @endphp

    <div class="w-full space-y-3.5" x-data="{ viewMode: localStorage.getItem('presensisiswa_view_mode') || 'card' }"
        x-init="$watch('viewMode', val => localStorage.setItem('presensisiswa_view_mode', val))">

        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Monitoring Presensi Siswa</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Log kehadiran harian santri tanggal <strong class="text-slate-600">{{ DateToIndo($tanggal) }}</strong> &amp; integrasi scanner RFID.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('public.presensi-siswa') }}" target="_blank"
                    class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer shrink-0"
                    style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-scan text-sm"></i>
                    <span>Layar Scan RFID</span>
                </a>
            </div>
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-3 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Santri</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($stats['total'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-users text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Hadir</p>
                        <div class="flex items-baseline gap-1.5 mt-0.5">
                            <p class="text-lg font-extrabold leading-tight">{{ number_format($stats['hadir'], 0, ',', '.') }}</p>
                            <span class="text-[10px] font-bold text-white/75">{{ $stats['total'] > 0 ? round(($stats['hadir'] / $stats['total']) * 100) : 0 }}%</span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-circle-check text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Izin</p>
                        <div class="flex items-baseline gap-1.5 mt-0.5">
                            <p class="text-lg font-extrabold leading-tight">{{ number_format($stats['izin'], 0, ',', '.') }}</p>
                            <span class="text-[10px] font-bold text-white/75">{{ $stats['total'] > 0 ? round(($stats['izin'] / $stats['total']) * 100) : 0 }}%</span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-info-circle text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Sakit</p>
                        <div class="flex items-baseline gap-1.5 mt-0.5">
                            <p class="text-lg font-extrabold leading-tight">{{ number_format($stats['sakit'], 0, ',', '.') }}</p>
                            <span class="text-[10px] font-bold text-white/75">{{ $stats['total'] > 0 ? round(($stats['sakit'] / $stats['total']) * 100) : 0 }}%</span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-medical-cross text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Alpha</p>
                        <div class="flex items-baseline gap-1.5 mt-0.5">
                            <p class="text-lg font-extrabold leading-tight">{{ number_format($stats['alpha'], 0, ',', '.') }}</p>
                            <span class="text-[10px] font-bold text-white/75">{{ $stats['total'] > 0 ? round(($stats['alpha'] / $stats['total']) * 100) : 0 }}%</span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-circle-x text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Belum Absen</p>
                        <div class="flex items-baseline gap-1.5 mt-0.5">
                            <p class="text-lg font-extrabold leading-tight">{{ number_format($stats['belum_absen'], 0, ',', '.') }}</p>
                            <span class="text-[10px] font-bold text-white/75">{{ $stats['total'] > 0 ? round(($stats['belum_absen'] / $stats['total']) * 100) : 0 }}%</span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-clock-play text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar & View Switcher --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('presensisiswa.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center gap-2">
                <div class="relative flex-1 min-w-0">
                    <i class="ti ti-search text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="nama_lengkap" value="{{ Request('nama_lengkap') }}"
                        placeholder="Cari Nama Santri / NIS / No. Pendaftaran..."
                        class="w-full h-[34px] pl-8 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                    @if(!empty(Request('nama_lengkap')))
                        <a href="{{ route('presensisiswa.index', array_filter(request()->except('nama_lengkap'))) }}" title="Hapus pencarian"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                            <i class="ti ti-x text-[11px]"></i>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:flex items-center gap-2 shrink-0">
                    <div class="relative lg:w-36">
                        <i class="ti ti-calendar text-slate-400 text-sm absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" name="tanggal" value="{{ $tanggal }}" placeholder="Tanggal"
                            class="flatpickr-date w-full h-[34px] pl-8 pr-2.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    </div>

                    @if ($isSuperAdmin)
                        <div class="relative lg:w-36">
                            <select name="kode_unit" id="kode_unit_search"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">Semua Unit</option>
                                @foreach ($unit as $d)
                                    <option value="{{ $d->kode_unit }}" {{ Request('kode_unit') == $d->kode_unit ? 'selected' : '' }}>
                                        {{ $d->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif

                    <div class="relative lg:w-28">
                        <select name="tingkat" id="tingkat"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Tingkat</option>
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative lg:w-28">
                        <select name="kode_kelas" id="kode_kelas_search"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Kelas</option>
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative lg:w-32">
                        <select name="kode_ta" id="kode_ta_search"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Tahun Ajaran</option>
                            @foreach ($tahunajaran as $d)
                                <option value="{{ $d->kode_ta }}"
                                    @if (!empty(Request('kode_ta')))
                                        {{ Request('kode_ta') == $d->kode_ta ? 'selected' : '' }}
                                    @else
                                        {{ ($tahun_ajaran->kode_ta ?? '') == $d->kode_ta ? 'selected' : '' }}
                                    @endif>
                                    {{ $d->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between xl:justify-end gap-2 shrink-0">
                    <div class="flex items-center gap-1.5">
                        <button type="submit"
                            class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-search text-xs"></i>
                            <span>Cari</span>
                        </button>
                        @if($hasFilter)
                            <a href="{{ route('presensisiswa.index') }}" title="Reset semua filter"
                                class="h-[34px] w-[34px] rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                <i class="ti ti-refresh text-xs"></i>
                            </a>
                        @endif
                    </div>

                    {{-- View Mode Switcher --}}
                    <div class="inline-flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80 h-[34px]">
                        <button type="button" @click="viewMode = 'card'"
                            :class="viewMode === 'card' ? 'bg-white text-slate-800 shadow-xs' : 'text-slate-500 hover:text-slate-700'"
                            class="h-[28px] px-2.5 rounded-md text-[11px] font-bold transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i class="ti ti-layout-grid text-xs"></i>
                            <span class="hidden sm:inline">Kartu</span>
                        </button>
                        <button type="button" @click="viewMode = 'table'"
                            :class="viewMode === 'table' ? 'bg-white text-slate-800 shadow-xs' : 'text-slate-500 hover:text-slate-700'"
                            class="h-[28px] px-2.5 rounded-md text-[11px] font-bold transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i class="ti ti-table text-xs"></i>
                            <span class="hidden sm:inline">Tabel</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- 4A. Card View (Compact Full-Width List) --}}
        <div x-show="viewMode === 'card'" x-cloak class="space-y-2">
            @forelse ($pendaftaran as $d)
                @php
                    $statusCfg = match ($d->presensi_status) {
                        'h' => ['badgeBg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Hadir', 'icon' => 'ti-circle-check'],
                        'i' => ['badgeBg' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Izin', 'icon' => 'ti-info-circle'],
                        's' => ['badgeBg' => 'bg-blue-50 text-blue-700 border-blue-200/70', 'label' => 'Sakit', 'icon' => 'ti-medical-cross'],
                        'a' => ['badgeBg' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Alpha', 'icon' => 'ti-circle-x'],
                        default => ['badgeBg' => 'bg-slate-100 text-slate-500 border-slate-200/80', 'label' => 'Belum Absen', 'icon' => 'ti-clock-play']
                    };
                @endphp
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-300/80 hover:shadow-sm transition-all p-3">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            @if (!empty($d->foto_pendaftaran) && Storage::disk('public')->exists('photos/pendaftaran/' . $d->foto_pendaftaran))
                                <img src="{{ asset('storage/photos/pendaftaran/' . $d->foto_pendaftaran) }}" alt="{{ $d->nama_lengkap }}"
                                    class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center font-bold text-sm shrink-0"
                                    style="color: {{ $themeColor1 }};">
                                    {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="text-[13px] font-bold text-slate-800 truncate">{{ textCamelCase($d->nama_lengkap) }}</h3>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $d->nama_unit }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        Tingkat {{ $d->tingkat }}
                                    </span>
                                    @if(!empty($d->nama_kelas))
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200/70">
                                            Kelas {{ $d->nama_kelas }}
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">
                                            Belum Set Kelas
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span class="font-mono font-semibold text-slate-600">ID: {{ $d->id_siswa }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>No. Daftar: <strong class="text-slate-700">{{ $d->no_pendaftaran }}</strong></span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>NIS: <strong class="text-slate-700">{{ $d->nis ?: '-' }}</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between lg:justify-end gap-4 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 lg:pl-3 lg:border-l border-slate-100">
                            <div class="flex items-center gap-3 text-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-bold uppercase text-slate-400">Masuk</span>
                                    <span class="font-mono font-bold {{ $d->jam_in ? 'text-emerald-700' : 'text-slate-300' }}">
                                        {{ $d->jam_in ? \Carbon\Carbon::parse($d->jam_in)->format('H:i') : '--:--' }}
                                    </span>
                                </div>
                                <span class="text-slate-200">|</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-bold uppercase text-slate-400">Keluar</span>
                                    <span class="font-mono font-bold {{ $d->jam_out ? 'text-rose-600' : 'text-slate-300' }}">
                                        {{ $d->jam_out ? \Carbon\Carbon::parse($d->jam_out)->format('H:i') : '--:--' }}
                                    </span>
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $statusCfg['badgeBg'] }}">
                                <i class="ti {{ $statusCfg['icon'] }} text-xs"></i>
                                <span>{{ $statusCfg['label'] }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                        <i class="ti ti-calendar-off text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Belum Ada Data Presensi</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Data presensi untuk tanggal dan filter terpilih tidak ditemukan.</p>
                </div>
            @endforelse
        </div>

        {{-- 4B. Table View --}}
        <div x-show="viewMode === 'table'" x-cloak class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="7" class="px-3.5 py-2 border-b border-white/15">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-calendar-check text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Presensi Siswa ({{ DateToIndo($tanggal) }})</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $pendaftaran->total() }} Santri</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3">ID / NIS</th>
                            <th class="py-1.5 px-3">Nama Santri</th>
                            <th class="py-1.5 px-3">Unit &amp; Kelas</th>
                            <th class="py-1.5 px-3 w-24 text-center">Jam Masuk</th>
                            <th class="py-1.5 px-3 w-24 text-center">Jam Keluar</th>
                            <th class="py-1.5 px-3 w-28 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($pendaftaran as $d)
                            @php
                                $statusCfg = match ($d->presensi_status) {
                                    'h' => ['badgeBg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Hadir', 'icon' => 'ti-circle-check'],
                                    'i' => ['badgeBg' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Izin', 'icon' => 'ti-info-circle'],
                                    's' => ['badgeBg' => 'bg-blue-50 text-blue-700 border-blue-200/70', 'label' => 'Sakit', 'icon' => 'ti-medical-cross'],
                                    'a' => ['badgeBg' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Alpha', 'icon' => 'ti-circle-x'],
                                    default => ['badgeBg' => 'bg-slate-100 text-slate-500 border-slate-200/80', 'label' => 'Belum Absen', 'icon' => 'ti-clock-play']
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">
                                    {{ $loop->iteration + ($pendaftaran->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold">
                                        {{ $d->id_siswa }}
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-0.5">NIS: {{ $d->nis ?: '-' }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-bold text-slate-800">{{ textCamelCase($d->nama_lengkap) }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $d->no_pendaftaran }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-semibold text-slate-700">{{ $d->nama_unit }}</div>
                                    <div class="text-[10px] text-slate-500">
                                        Tingkat {{ $d->tingkat }} &bull; {{ !empty($d->nama_kelas) ? 'Kelas ' . $d->nama_kelas : 'Belum Set Kelas' }}
                                    </div>
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono font-bold {{ $d->jam_in ? 'text-emerald-700' : 'text-slate-300' }}">
                                    {{ $d->jam_in ? \Carbon\Carbon::parse($d->jam_in)->format('H:i') : '--:--' }}
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono font-bold {{ $d->jam_out ? 'text-rose-600' : 'text-slate-300' }}">
                                    {{ $d->jam_out ? \Carbon\Carbon::parse($d->jam_out)->format('H:i') : '--:--' }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $statusCfg['badgeBg'] }}">
                                        <i class="ti {{ $statusCfg['icon'] }} text-[10px]"></i>
                                        <span>{{ $statusCfg['label'] }}</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-calendar-off text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada data presensi siswa.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="pt-1">
            {{ $pendaftaran->links('vendor.pagination.custom-tailwind') }}
        </div>
    </div>
@endsection

@push('myscript')
<script>
    $(function() {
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

        @if ($isSuperAdmin)
            getTingkatByUnit("{{ Request('kode_unit') }}");
            getKelasByTingkat("{{ Request('kode_unit') }}", "{{ Request('tingkat') }}", "{{ Request('kode_ta') ?: ($tahun_ajaran->kode_ta ?? '') }}");
        @else
            getTingkatByUnit("{{ auth()->user()->kode_unit }}");
            getKelasByTingkat("{{ auth()->user()->kode_unit }}", "{{ Request('tingkat') }}", "{{ Request('kode_ta') ?: ($tahun_ajaran->kode_ta ?? '') }}");
        @endif
    });
</script>
@endpush
