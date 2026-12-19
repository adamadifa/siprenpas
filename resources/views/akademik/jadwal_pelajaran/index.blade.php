@extends('layouts.app')
@section('titlepage', 'Jadwal Pelajaran')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $totalJadwal = count($jadwal);
        $totalMapelUnik = $jadwal->pluck('mata_pelajaran_id')->unique()->count();
        $totalKelasUnik = $jadwal->pluck('kode_kelas')->unique()->count();
        $totalGuruUnik = $jadwal->pluck('guru_id')->unique()->count();
        $hasFilter = request('kode_unit') || request('kode_kelas') || request('guru_id') || request('hari') || request('semester') || (request('kode_ta') && request('kode_ta') != ($activeTa->kode_ta ?? ''));
    @endphp

    <div class="w-full space-y-3.5" x-data="{ viewMode: localStorage.getItem('jadwal_pelajaran_view_mode') || 'card' }"
        x-init="$watch('viewMode', val => localStorage.setItem('jadwal_pelajaran_view_mode', val))">

        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Jadwal Pelajaran</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    TA <strong class="text-slate-600">{{ $activeTa->tahun_ajaran ?? '-' }}</strong> &bull; Semester <strong class="text-slate-600">{{ $selectedSemester == 1 ? 'Ganjil' : 'Genap' }}</strong>
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('presensi-mapel.create') }}" id="btnInputPresensiQuick"
                    class="h-[34px] px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-xs transition-all inline-flex items-center gap-1.5 cursor-pointer">
                    <i class="ti ti-checklist text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>Input Presensi</span>
                </a>
                @can('jadwalpelajaran.create')
                    <button type="button" id="btnCreateJadwal"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Jadwal</span>
                    </button>
                @endcan
            </div>
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Jadwal</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalJadwal, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-calendar-time text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Mata Pelajaran</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalMapelUnik, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-book text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Kelas Terjadwal</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalKelasUnik, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-door-enter text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Guru Pengampu</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalGuruUnik, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-users text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar & View Switcher --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('jadwal-pelajaran.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center gap-2">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 flex-1 min-w-0">
                    <div class="relative">
                        <select name="kode_ta"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            @foreach ($semuaTa as $ta)
                                <option value="{{ $ta->kode_ta }}" {{ $selectedKodeTa == $ta->kode_ta ? 'selected' : '' }}>
                                    {{ $ta->tahun_ajaran }} {{ $ta->status == 1 ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    @if (auth()->user()->kode_unit == 'U06' && !auth()->user()->hasRole('guru'))
                        <div class="relative">
                            <select name="kode_unit" id="filter_kode_unit"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">Semua Unit</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->kode_unit }}" {{ request('kode_unit') == $unit->kode_unit ? 'selected' : '' }}>
                                        {{ $unit->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif

                    <div class="relative">
                        <select name="kode_kelas" id="filter_kode_kelas"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->kode_kelas }}" {{ request('kode_kelas') == $k->kode_kelas ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} ({{ $k->unit->nama_unit ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    @if (!auth()->user()->hasRole('guru'))
                        <div class="relative">
                            <select name="guru_id" id="filter_guru_id"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">Semua Guru</option>
                                @foreach ($gurus as $guru)
                                    <option value="{{ $guru->id }}" {{ request('guru_id') == $guru->id ? 'selected' : '' }}>
                                        {{ $guru->nama_guru }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif

                    <div class="relative">
                        <select name="hari" id="filter_hari"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Hari</option>
                            @foreach ($days as $day)
                                <option value="{{ $day }}" {{ request('hari') == $day ? 'selected' : '' }}>
                                    {{ $day }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="semester" id="filter_semester"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semester</option>
                            @foreach ($semesters as $sem)
                                <option value="{{ $sem }}" {{ $selectedSemester == $sem ? 'selected' : '' }}>
                                    {{ $sem == 1 ? 'Ganjil' : 'Genap' }}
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
                            <a href="{{ route('jadwal-pelajaran.index') }}" title="Reset semua filter"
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
            @forelse ($jadwal as $item)
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-300/80 hover:shadow-sm transition-all p-3">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                <i class="ti ti-calendar-time text-lg" style="color: {{ $themeColor1 }};"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="text-[13px] font-bold text-slate-800 truncate">{{ $item->mapel->nama_matpel ?? '-' }}</h3>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                        Kelas {{ $item->kelas->nama_kelas ?? '-' }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $item->unit->nama_unit ?? '-' }}
                                    </span>
                                    @if(!empty($item->mapel->kelompok))
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            Kel. {{ $item->mapel->kelompok }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span class="font-bold text-slate-700">{{ $item->hari }} (Jam ke-{{ $item->jam_ke }})</span>
                                    <span class="font-mono font-semibold text-emerald-700">{{ date('H:i', strtotime($item->jam_mulai)) }} - {{ date('H:i', strtotime($item->jam_selesai)) }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>Guru: <strong class="text-slate-700">{{ $item->guru->nama_guru ?? '-' }}</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 lg:pl-3 lg:border-l border-slate-100">
                            @if (auth()->check() && (auth()->user()->can('jadwalpelajaran.index') || auth()->user()->hasRole('guru') || ($isGuru ?? false)))
                                <a href="{{ route('presensi-mapel.input', [Crypt::encrypt($item->id), date('Y-m-d')]) }}" title="Input Presensi"
                                    class="h-7 px-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors">
                                    <i class="ti ti-checklist text-xs"></i>
                                    <span class="hidden sm:inline">Presensi</span>
                                </a>
                                <a href="{{ route('jadwal-pelajaran.cetak-presensi', Crypt::encrypt($item->id)) }}" target="_blank" title="Cetak Presensi"
                                    class="w-7 h-7 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200/70 inline-flex items-center justify-center transition-colors">
                                    <i class="ti ti-printer text-xs"></i>
                                </a>
                                <a href="{{ route('penilaian.index', $item->id) }}" title="Input Penilaian"
                                    class="w-7 h-7 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 border border-indigo-200/70 inline-flex items-center justify-center transition-colors">
                                    <i class="ti ti-chart-bar text-xs"></i>
                                </a>
                            @endif
                            @can('jadwalpelajaran.edit')
                                <button type="button" title="Edit Jadwal"
                                    class="btnEditJadwal w-7 h-7 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                    data-id="{{ Crypt::encrypt($item->id) }}">
                                    <i class="ti ti-edit text-xs"></i>
                                </button>
                            @endcan
                            @can('jadwalpelajaran.delete')
                                <form method="POST" action="{{ route('jadwal-pelajaran.delete', Crypt::encrypt($item->id)) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" title="Hapus Jadwal"
                                        class="btn-delete-jadwal w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                        data-mapel="{{ $item->mapel->nama_matpel ?? 'Mata Pelajaran' }}"
                                        data-kelas="{{ $item->kelas->nama_kelas ?? '' }}"
                                        data-hari="{{ $item->hari }}">
                                        <i class="ti ti-trash text-xs"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                        <i class="ti ti-calendar-off text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Belum Ada Data Jadwal Pelajaran</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Silakan tambahkan jadwal pelajaran baru atau sesuaikan filter pencarian.</p>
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
                                        <i class="ti ti-calendar-time text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Jadwal Pelajaran</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $totalJadwal }} Data</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3 w-40">Hari &amp; Waktu</th>
                            <th class="py-1.5 px-3">Mata Pelajaran</th>
                            <th class="py-1.5 px-3 w-36">Kelas &amp; Unit</th>
                            <th class="py-1.5 px-3">Guru Pengampu</th>
                            <th class="py-1.5 px-3 w-28 text-center">Semester &amp; TA</th>
                            <th class="py-1.5 px-3 w-36 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($jadwal as $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3">
                                    <div class="font-bold text-slate-800">{{ $item->hari }} <span class="text-[10px] font-medium text-slate-500">(Jam ke-{{ $item->jam_ke }})</span></div>
                                    <div class="text-[11px] font-mono font-semibold text-emerald-700">{{ date('H:i', strtotime($item->jam_mulai)) }} - {{ date('H:i', strtotime($item->jam_selesai)) }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-bold text-slate-800">{{ $item->mapel->nama_matpel ?? '-' }}</div>
                                    @if(!empty($item->mapel->kelompok))
                                        <span class="text-[10px] text-slate-500">Kelompok {{ $item->mapel->kelompok }}</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70 inline-block">
                                        Kelas {{ $item->kelas->nama_kelas ?? '-' }}
                                    </span>
                                    <div class="text-[10px] text-slate-500 mt-0.5">{{ $item->unit->nama_unit ?? '-' }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-semibold text-slate-700">{{ $item->guru->nama_guru ?? '-' }}</div>
                                    @if(!empty($item->guru->karyawan->npp))
                                        <div class="text-[10px] font-mono text-slate-400">NPP: {{ $item->guru->karyawan->npp }}</div>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $item->semester == 1 ? 'Ganjil' : 'Genap' }}
                                    </span>
                                    <div class="text-[10px] font-mono text-slate-500 mt-0.5">{{ $item->tahunAjaran->tahun_ajaran ?? '-' }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        @if (auth()->check() && (auth()->user()->can('jadwalpelajaran.index') || auth()->user()->hasRole('guru') || ($isGuru ?? false)))
                                            <a href="{{ route('presensi-mapel.input', [Crypt::encrypt($item->id), date('Y-m-d')]) }}" title="Input Presensi"
                                                class="w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-600 border border-emerald-200/70 inline-flex items-center justify-center transition-colors">
                                                <i class="ti ti-checklist text-xs"></i>
                                            </a>
                                            <a href="{{ route('jadwal-pelajaran.cetak-presensi', Crypt::encrypt($item->id)) }}" target="_blank" title="Cetak Presensi"
                                                class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200/70 inline-flex items-center justify-center transition-colors">
                                                <i class="ti ti-printer text-xs"></i>
                                            </a>
                                            <a href="{{ route('penilaian.index', $item->id) }}" title="Input Penilaian"
                                                class="w-6 h-6 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-600 border border-indigo-200/70 inline-flex items-center justify-center transition-colors">
                                                <i class="ti ti-chart-bar text-xs"></i>
                                            </a>
                                        @endif
                                        @can('jadwalpelajaran.edit')
                                            <button type="button" title="Edit Jadwal"
                                                class="btnEditJadwal w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                data-id="{{ Crypt::encrypt($item->id) }}">
                                                <i class="ti ti-edit text-xs"></i>
                                            </button>
                                        @endcan
                                        @can('jadwalpelajaran.delete')
                                            <form method="POST" action="{{ route('jadwal-pelajaran.delete', Crypt::encrypt($item->id)) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus Jadwal"
                                                    class="btn-delete-jadwal w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    data-mapel="{{ $item->mapel->nama_matpel ?? 'Mata Pelajaran' }}"
                                                    data-kelas="{{ $item->kelas->nama_kelas ?? '' }}"
                                                    data-hari="{{ $item->hari }}">
                                                    <i class="ti ti-trash text-xs"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-calendar-off text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada data jadwal pelajaran.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-modal-form id="modalJadwal" size="modal-md" show="loadmodalJadwal" title="" icon="ti ti-calendar-event" />
@endsection

@push('myscript')
<script>
    $(function() {
        function loadingModal() {
            $("#loadmodalJadwal").html(`
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-8 h-8 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mb-2"></div>
                    <p class="text-xs font-semibold text-slate-500">Memuat formulir...</p>
                </div>
            `);
        }

        $("#filter_kode_unit").change(function() {
            const kode_unit = $(this).val();
            if (kode_unit) {
                $("#filter_kode_kelas").html('<option value="">Memuat...</option>').prop('disabled', true);
                $("#filter_guru_id").html('<option value="">Memuat...</option>').prop('disabled', true);
                $.ajax({
                    url: "{{ route('jadwal-pelajaran.get-data-by-unit') }}",
                    type: "POST",
                    data: { _token: "{{ csrf_token() }}", kode_unit: kode_unit },
                    dataType: "json",
                    success: function(data) {
                        if (data.status === 'success') {
                            let kelasOptions = '<option value="">Semua Kelas</option>';
                            $.each(data.kelas, function(k, v) { kelasOptions += `<option value="${v.kode_kelas}">${v.nama_kelas}</option>`; });
                            $("#filter_kode_kelas").html(kelasOptions).prop('disabled', false);

                            let guruOptions = '<option value="">Semua Guru</option>';
                            $.each(data.guru, function(k, v) { guruOptions += `<option value="${v.id}">${v.nama_guru}</option>`; });
                            $("#filter_guru_id").html(guruOptions).prop('disabled', false);
                        }
                    },
                    error: function() {
                        $("#filter_kode_kelas").html('<option value="">Semua Kelas</option>').prop('disabled', false);
                        $("#filter_guru_id").html('<option value="">Semua Guru</option>').prop('disabled', false);
                    }
                });
            } else {
                window.location.href = "{{ route('jadwal-pelajaran.index') }}";
            }
        });

        $("#btnInputPresensiQuick").click(function(e) {
            e.preventDefault();
            loadingModal();
            $('#modalJadwal').modal("show");
            $("#modalJadwal").find(".modal-title").text("Pilih Jadwal Presensi Siswa");
            $("#loadmodalJadwal").load("{{ route('presensi-mapel.create') }}");
        });

        $("#btnCreateJadwal").click(function() {
            loadingModal();
            $('#modalJadwal').modal("show");
            $("#modalJadwal").find(".modal-title").text("Tambah Jadwal Pelajaran");
            $("#loadmodalJadwal").load("{{ route('jadwal-pelajaran.create') }}");
        });

        $(document).on('click', '.btnEditJadwal', function() {
            const id = $(this).data('id');
            loadingModal();
            $('#modalJadwal').modal("show");
            $("#modalJadwal").find(".modal-title").text("Edit Jadwal Pelajaran");
            $("#loadmodalJadwal").load(`/jadwal-pelajaran/${id}/edit`);
        });

        $(document).on('click', '.btn-delete-jadwal', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const mapel = $(this).data('mapel') || 'Mata Pelajaran';
            const kelas = $(this).data('kelas') || '';
            const hari = $(this).data('hari') || '';

            window.showDeleteConfirm({
                title: 'Hapus Jadwal Pelajaran?',
                html: `Jadwal <strong class="text-slate-800">${mapel}</strong>${kelas ? ` (Kelas ${kelas})` : ''}${hari ? ` hari ${hari}` : ''} akan dihapus permanen.`,
                confirmText: 'Ya, Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
