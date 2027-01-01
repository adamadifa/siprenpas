@extends('layouts.app')
@section('titlepage', 'Jobdesk')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    function getDeptIcon($kode) {
        $icons = [
            'KEA' => 'ti ti-book-2',
            'ADM' => 'ti ti-file-text',
            'KEU' => 'ti ti-wallet',
            'SAR' => 'ti ti-tool',
            'HUM' => 'ti ti-world',
            'PEK' => 'ti ti-settings',
        ];
        return $icons[strtoupper($kode)] ?? 'ti ti-building-community';
    }
@endphp

<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-list-check text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Manajemen Jobdesk</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                @if (!$selected_unit && empty(request('jobdesk_search')))
                    Pilih unit kerja untuk melihat daftar jabatan & rincian uraian tugas (jobdesk)
                @elseif ($selected_unit && !$selected_jabatan && empty(request('jobdesk_search')))
                    Pilih jabatan pada <strong>{{ strtoupper($selected_unit->nama_unit) }}</strong> untuk melihat atau mengelola rincian tugas
                @else
                    Rincian tugas pokok & fungsi (tupoksi) jabatan
                @endif
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-[11px] text-slate-400 font-medium flex-wrap">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-xs"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="text-slate-500">MSDM & Layanan</span>
                <span class="mx-1.5 text-slate-300">/</span>
                <a href="{{ route('jobdesk.index') }}" class="hover:text-slate-700 transition {{ !$selected_unit ? 'font-bold text-slate-700' : 'text-slate-500' }}">Jobdesk</a>

                @if ($selected_unit)
                    <span class="mx-1.5 text-slate-300">/</span>
                    <a href="{{ route('jobdesk.index', ['kode_unit' => $selected_unit->kode_unit]) }}" class="hover:text-slate-700 transition {{ !$selected_jabatan ? 'font-bold text-slate-700' : 'text-slate-500' }}">
                        {{ strtoupper($selected_unit->nama_unit) }}
                    </a>
                @endif

                @if ($selected_jabatan)
                    <span class="mx-1.5 text-slate-300">/</span>
                    <span class="font-bold text-slate-700">{{ strtoupper($selected_jabatan->nama_jabatan) }}</span>
                @endif
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('jobdesk.create')
                    <button type="button"
                            id="btncreateJobdesk"
                            style="background-color: {{ $themeColor1 }};"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Jobdesk</span>
                    </button>
                    <button type="button"
                            id="btnimportJobdesk"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                        <i class="ti ti-file-import text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span>Import Excel</span>
                    </button>
                @endcan

                @if(auth()->check() && auth()->user()->hasRole('super admin'))
                    <form method="POST" action="{{ route('jobdesk.reset') }}" class="inline-flex m-0 p-0" id="formResetJobdesk">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 h-[34px] px-3 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg text-xs border border-rose-200 transition active:scale-95 cursor-pointer btn-reset-confirm"
                                title="Reset semua data jobdesk">
                            <i class="ti ti-rotate text-sm"></i>
                            <span>Reset</span>
                        </button>
                    </form>
                @endif

                @can('jobdesk.delete')
                    <button type="button"
                            id="btnDeleteSelected"
                            class="hidden inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer">
                        <i class="ti ti-trash text-sm"></i>
                        <span>Hapus (<span id="selected-count">0</span>)</span>
                    </button>
                    <form id="formBulkDelete" method="POST" action="{{ route('jobdesk.delete-multiple') }}" class="hidden">
                        @csrf
                    </form>
                @endcan
            </div>
        </div>
    </div>


    {{-- ========================================================================= --}}
    {{-- ====================== SCREEN 1: PILIHAN UNIT KERJA ====================== --}}
    {{-- ========================================================================= --}}
    @if (!$selected_unit && empty(request('jobdesk_search')))
        <div class="space-y-3">
            <!-- Unit Header Toolbar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 border border-slate-200/90 rounded-xl shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm shrink-0"
                         style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-building"></i>
                    </div>
                    <div>
                        <h2 class="text-xs font-bold text-slate-800">Langkah 1: Pilih Unit Kerja</h2>
                        <p class="text-[11px] text-slate-400 font-medium">Klik salah satu unit kerja di bawah untuk membuka daftar jabatan</p>
                    </div>
                </div>

                <!-- Global Search Form -->
                <form action="{{ route('jobdesk.index') }}" method="GET" class="relative w-full sm:w-80 m-0">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="jobdesk_search"
                           value="{{ request('jobdesk_search') }}"
                           placeholder="Cari kata kunci jobdesk langsung..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
                </form>
            </div>

            <!-- Unit Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @forelse ($unit as $u)
                    @php
                        $unitJobdesksCount = isset($jobdesk_summary) ? $jobdesk_summary->where('kode_unit', $u->kode_unit)->sum('total_jobdesk') : $jobdesk->where('kode_unit', $u->kode_unit)->count();
                        $unitJabatansCount = isset($jobdesk_summary) ? $jobdesk_summary->where('kode_unit', $u->kode_unit)->pluck('kode_jabatan')->unique()->count() : $jobdesk->where('kode_unit', $u->kode_unit)->pluck('kode_jabatan')->unique()->count();
                    @endphp
                    <a href="{{ route('jobdesk.index', ['kode_unit' => $u->kode_unit]) }}"
                       class="group block bg-white border border-slate-200/90 rounded-xl p-4 shadow-2xs hover:shadow-sm hover:border-slate-300 transition-all duration-150 text-decoration-none">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 border border-slate-200/80 flex items-center justify-center text-lg shrink-0 group-hover:text-white transition-colors"
                                 style="--hover-bg: {{ $themeColor1 }};">
                                <i class="ti ti-building"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="font-bold text-[10.5px] text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 tabular-nums">
                                        {{ $u->kode_unit }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold tabular-nums {{ $unitJobdesksCount > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                        {{ $unitJobdesksCount }} Jobdesk
                                    </span>
                                </div>
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900 truncate mb-0.5">
                                    {{ strtoupper($u->nama_unit) }}
                                </h3>
                                <p class="text-[11px] text-slate-400 flex items-center gap-1 mb-2.5 tabular-nums">
                                    <i class="ti ti-user-check text-slate-400"></i>
                                    <span>{{ $unitJabatansCount }} Jabatan terisi tupoksi</span>
                                </p>
                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold" style="color: {{ $themeColor1 }};">
                                    <span>Buka Daftar Jabatan</span>
                                    <i class="ti ti-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-10 text-center shadow-xs">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mb-2.5 mx-auto">
                            <i class="ti ti-building-off"></i>
                        </div>
                        <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-1">Belum Ada Data Unit</h4>
                        <p class="text-xs text-slate-400">Data unit kerja belum terdaftar pada sistem.</p>
                    </div>
                @endforelse
            </div>
        </div>


    {{-- ========================================================================= --}}
    {{-- ===================== SCREEN 2: PILIHAN JABATAN DI UNIT ================== --}}
    {{-- ========================================================================= --}}
    @elseif ($selected_unit && !$selected_jabatan && empty(request('jobdesk_search')))
        <div class="space-y-3">
            <!-- Unit Navigation & Filter Banner -->
            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <a href="{{ route('jobdesk.index') }}"
                       class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold border border-slate-200 transition shrink-0"
                       title="Kembali ke Pilihan Unit">
                        <i class="ti ti-arrow-left text-base"></i>
                    </a>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 tabular-nums">
                                {{ $selected_unit->kode_unit }}
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider" style="color: {{ $themeColor1 }};">Unit Kerja Terpilih</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">
                            {{ strtoupper($selected_unit->nama_unit) }}
                        </h2>
                    </div>
                </div>

                <!-- Instant Jabatan Filter Box -->
                <div class="relative w-full md:w-72">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           id="filterJabatanInput"
                           placeholder="Cari nama jabatan..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
                </div>
            </div>

            <!-- Jabatan Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="jabatanGridContainer">
                @forelse ($jabatan_unit as $jab)
                    @php
                        $jabJobdesksCount = isset($jobdesk_summary)
                            ? $jobdesk_summary->where('kode_unit', $selected_unit->kode_unit)->where('kode_jabatan', $jab->kode_jabatan)->sum('total_jobdesk')
                            : $jobdesk->where('kode_unit', $selected_unit->kode_unit)->where('kode_jabatan', $jab->kode_jabatan)->count();
                    @endphp
                    <a href="{{ route('jobdesk.index', ['kode_unit' => $selected_unit->kode_unit, 'kode_dept' => 'all', 'kode_jabatan' => $jab->kode_jabatan]) }}"
                       class="jabatan-card group block bg-white border border-slate-200/90 rounded-xl p-3.5 sm:p-4 shadow-2xs hover:shadow-sm hover:border-slate-300 transition-all duration-150 text-decoration-none"
                       data-jabatan-name="{{ strtolower($jab->nama_jabatan) }}">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 border border-slate-200/80 flex items-center justify-center text-base shrink-0">
                                <i class="ti ti-briefcase"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="font-bold text-[10px] text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 tabular-nums">
                                        {{ $jab->kode_jabatan }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold tabular-nums {{ $jabJobdesksCount > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                        {{ $jabJobdesksCount > 0 ? $jabJobdesksCount . ' Butir Jobdesk' : 'Belum ada jobdesk' }}
                                    </span>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 truncate mb-2">
                                    {{ strtoupper($jab->nama_jabatan) }}
                                </h4>
                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold" style="color: {{ $themeColor1 }};">
                                    <span>Lihat Rincian Jobdesk</span>
                                    <i class="ti ti-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-10 text-center shadow-xs">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mb-2.5 mx-auto">
                            <i class="ti ti-briefcase-off"></i>
                        </div>
                        <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-1">Belum Ada Jabatan Terdaftar di Unit Ini</h4>
                        <p class="text-xs text-slate-400 max-w-sm mx-auto">Belum ada data karyawan dengan jabatan pada unit kerja ini.</p>
                    </div>
                @endforelse
            </div>
        </div>


    {{-- ========================================================================= --}}
    {{-- ================== SCREEN 3: RINCIAN BUTIR DETAIL JOBDESK ================ --}}
    {{-- ========================================================================= --}}
    @else
        <div class="space-y-3">
            <!-- Navigation Back Bar & Position Info -->
            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    @if ($selected_unit)
                        <a href="{{ route('jobdesk.index', ['kode_unit' => $selected_unit->kode_unit]) }}"
                           class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold border border-slate-200 transition shrink-0"
                           title="Kembali ke Daftar Jabatan">
                            <i class="ti ti-arrow-left text-base"></i>
                        </a>
                    @else
                        <a href="{{ route('jobdesk.index') }}"
                           class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold border border-slate-200 transition shrink-0"
                           title="Kembali ke Pilihan Unit">
                            <i class="ti ti-arrow-left text-base"></i>
                        </a>
                    @endif

                    <div>
                        <div class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider" style="color: {{ $themeColor1 }};">
                            <span>{{ $selected_unit->nama_unit ?? 'Semua Unit' }}</span>
                            @if ($selected_dept)
                                <span>&bull;</span>
                                <span>{{ $selected_dept->nama_dept }}</span>
                            @endif
                        </div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">
                            @if ($selected_jabatan)
                                Jabatan: {{ strtoupper($selected_jabatan->nama_jabatan) }}
                            @else
                                Hasil Pencarian: "{{ request('jobdesk_search') }}"
                            @endif
                        </h2>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                        {{ count($jobdesk) }} Butir Jobdesk
                    </span>
                    @if (request('jobdesk_search'))
                        <a href="{{ route('jobdesk.index') }}" class="h-[30px] px-3 inline-flex items-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">
                            Reset Filter
                        </a>
                    @endif
                </div>
            </div>

            <!-- Jobdesk Table Container -->
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <!-- Table Header Bar -->
                <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
                     style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                            <i class="ti ti-list"></i>
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Rincian Uraian Tugas Pokok & Fungsi</h3>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                               style="background-color: {{ $themeColor1 }};">
                            <tr>
                                @can('jobdesk.delete')
                                    <th class="py-2 px-3 w-10 text-center text-white/85">
                                        <input type="checkbox" id="check-all-jobdesk" class="rounded text-emerald-600 focus:ring-emerald-500">
                                    </th>
                                @endcan
                                <th class="py-2 px-3 w-20 text-center text-white/85 whitespace-nowrap">Kode</th>
                                @if (empty($selected_jabatan) || request('jobdesk_search'))
                                    <th class="py-2 px-3 text-center text-white/85 whitespace-nowrap">Jabatan</th>
                                    <th class="py-2 px-3 text-center text-white/85 whitespace-nowrap">Departemen</th>
                                    <th class="py-2 px-3 text-center text-white/85 whitespace-nowrap">Unit</th>
                                @endif
                                <th class="py-2 px-3 text-white/85">Uraian Tugas Pokok & Fungsi (Jobdesk)</th>
                                <th class="py-2 px-3 text-center w-24 text-white/85 whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="jobdesk-table-body" class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                            @forelse ($jobdesk as $d)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    @can('jobdesk.delete')
                                        <td class="py-1.5 px-3 text-center">
                                            <input type="checkbox" class="jobdesk-checkbox rounded text-emerald-600 focus:ring-emerald-500" value="{{ Crypt::encrypt($d->kode_jobdesk) }}">
                                        </td>
                                    @endcan

                                    <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                        <span class="font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded text-[10.5px] border border-slate-200 tabular-nums">
                                            {{ $d->kode_jobdesk }}
                                        </span>
                                    </td>

                                    @if (empty($selected_jabatan) || request('jobdesk_search'))
                                        <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $d->nama_jabatan }}
                                            </span>
                                        </td>
                                        <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $d->nama_dept }}
                                            </span>
                                        </td>
                                        <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $d->nama_unit ?? 'Umum' }}
                                            </span>
                                        </td>
                                    @endif

                                    <td class="py-1.5 px-3 leading-snug text-slate-800 font-medium whitespace-pre-line text-xs">
                                        {{ removeHtmltag($d->jobdesk) }}
                                    </td>

                                    <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            @can('jobdesk.edit')
                                                <button type="button"
                                                        class="btnEdit inline-flex items-center justify-center w-[26px] h-[26px] rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 transition active:scale-95 cursor-pointer"
                                                        kode_jobdesk="{{ Crypt::encrypt($d->kode_jobdesk) }}"
                                                        title="Edit Jobdesk">
                                                    <i class="ti ti-edit text-xs"></i>
                                                </button>
                                            @endcan
                                            @can('jobdesk.delete')
                                                <form method="POST"
                                                      action="{{ route('jobdesk.delete', Crypt::encrypt($d->kode_jobdesk)) }}"
                                                      class="inline-flex m-0 p-0 deleteform">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            class="delete-confirm inline-flex items-center justify-center w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 transition active:scale-95 cursor-pointer"
                                                            data-kode="{{ $d->kode_jobdesk }}"
                                                            title="Hapus Jobdesk">
                                                        <i class="ti ti-trash text-xs"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->can('jobdesk.delete') ? 6 : 5 }}" class="py-8 px-4 text-center bg-white">
                                        <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                            <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-xl mb-2 border border-slate-200">
                                                <i class="ti ti-briefcase"></i>
                                            </div>
                                            <h4 class="text-xs font-bold text-slate-800 mb-0.5">Belum Ada Data Jobdesk</h4>
                                            <p class="text-[11px] text-slate-400 text-center leading-relaxed mb-2.5">
                                                Belum ada uraian tugas untuk posisi ini. Silakan tambahkan data baru.
                                            </p>
                                            @can('jobdesk.create')
                                                <button type="button"
                                                        style="background-color: {{ $themeColor1 }};"
                                                        class="btncreateJobdeskDirect inline-flex items-center gap-1 h-[32px] px-3 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                                                    <i class="ti ti-plus text-xs"></i>
                                                    <span>Tambah Jobdesk Sekarang</span>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

</div>

<!-- Modal Container -->
<x-modal-form id="mdlJobdesk" size="" show="loadJobdesk" title="" icon="ti ti-list-check" />

<!-- Modal Import Jobdesk -->
<div class="modal fade" id="mdlImportJobdesk" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-xl border border-slate-200/80 shadow-2xl bg-white overflow-hidden">
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center font-bold text-base shrink-0 shadow-2xs"
                         style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-file-import"></i>
                    </div>
                    <h5 class="text-sm sm:text-base font-bold text-slate-900 mb-0 truncate">Import Data Jobdesk</h5>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>
            <form action="{{ route('jobdesk.import') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3 bg-white">
                @csrf
                <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg text-[11px] text-slate-600 space-y-1">
                    <span class="font-bold text-slate-800 block">Petunjuk Impor Excel:</span>
                    <span class="block">1. Unduh template Excel yang disediakan di bawah.</span>
                    <span class="block">2. Isi kolom kode unit, departemen, jabatan, dan deskripsi tugas.</span>
                    <span class="block">3. Upload berkas Excel (.xlsx) yang telah diisi.</span>
                </div>

                <div class="text-center">
                    <a href="{{ route('jobdesk.download-format') }}"
                       class="inline-flex items-center gap-1.5 h-[34px] px-4 bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold rounded-lg text-xs border border-slate-200 transition">
                        <i class="ti ti-download text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span>Unduh Format Excel</span>
                    </a>
                </div>

                <div class="field-group">
                    <label for="import-file" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Pilih Berkas Excel (.xlsx) <span class="text-rose-500">*</span>
                    </label>
                    <input type="file" name="file" id="import-file"
                           class="w-full h-[36px] px-3 py-1.5 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 file:mr-2.5 file:py-0.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer"
                           accept=".xlsx, .xls, .csv" required>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold text-xs rounded-lg transition cursor-pointer" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" style="background-color: {{ $themeColor1 }};" class="h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition cursor-pointer">
                        Mulai Impor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('myscript')
<script>
    $(function() {
        const loadingSpinner = `
            <div class="p-10 text-center bg-white">
                <div class="w-8 h-8 border-2 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-semibold text-slate-600">Memuat Form...</div>
            </div>
        `;

        const selectedUnitId = "{{ $selected_unit->kode_unit ?? '' }}";
        const selectedDeptId = "{{ $selected_dept->kode_dept ?? '' }}";
        const selectedJabId = "{{ $selected_jabatan->kode_jabatan ?? '' }}";

        $('#filterJabatanInput').on('input', function() {
            let query = $(this).val().toLowerCase().trim();
            $('.jabatan-card').each(function() {
                let name = $(this).attr('data-jabatan-name') || '';
                $(this).toggle(name.includes(query));
            });
        });

        $(document).on("click", "#btncreateJobdesk, .btncreateJobdeskDirect", function(e) {
            e.preventDefault();
            let url = "{{ route('jobdesk.create') }}";
            let params = [];
            if (selectedUnitId) params.push(`kode_unit=${selectedUnitId}`);
            if (selectedDeptId) params.push(`kode_dept=${selectedDeptId}`);
            if (selectedJabId) params.push(`kode_jabatan=${selectedJabId}`);
            if (params.length > 0) url += '?' + params.join('&');

            $("#mdlJobdesk").modal("show");
            $("#mdlJobdesk").find(".modal-title").text("Tambah Jobdesk Baru");
            $("#loadJobdesk").html(loadingSpinner);
            $("#loadJobdesk").load(url);
        });

        $("#btnimportJobdesk").click(function(e) {
            e.preventDefault();
            $("#mdlImportJobdesk").modal("show");
        });

        $(document).on("click", ".btnEdit", function(e) {
            e.preventDefault();
            let kode_jobdesk = $(this).attr("kode_jobdesk");
            $("#mdlJobdesk").modal("show");
            $("#mdlJobdesk").find(".modal-title").text("Edit Data Jobdesk");
            $("#loadJobdesk").html(loadingSpinner);
            $("#loadJobdesk").load(`/jobdesk/${kode_jobdesk}/edit`);
        });

        $("#check-all-jobdesk").on("change", function() {
            let isChecked = $(this).is(":checked");
            $(".jobdesk-checkbox:visible").prop("checked", isChecked);
            updateBulkDeleteState();
        });

        $(document).on("change", ".jobdesk-checkbox", function() {
            updateBulkDeleteState();
        });

        function updateBulkDeleteState() {
            let checkedCount = $(".jobdesk-checkbox:checked").length;
            $("#selected-count").text(checkedCount);
            if (checkedCount > 0) {
                $("#btnDeleteSelected").removeClass("hidden").addClass("inline-flex");
            } else {
                $("#btnDeleteSelected").addClass("hidden").removeClass("inline-flex");
            }
        }

        $("#btnDeleteSelected").on("click", function(e) {
            e.preventDefault();
            let selected = [];
            $(".jobdesk-checkbox:checked").each(function() {
                selected.push($(this).val());
            });
            if (selected.length === 0) return;

            window.showDeleteConfirm({
                title: 'Hapus Jobdesk Terpilih?',
                message: `Anda akan menghapus ${selected.length} butir jobdesk sekaligus.`,
                itemName: `${selected.length} Item Terpilih`,
                confirmText: 'Ya, Hapus Semua',
                onConfirm: () => {
                    let form = $("#formBulkDelete");
                    form.empty();
                    form.append(`@csrf`);
                    selected.forEach(function(val) {
                        form.append(`<input type="hidden" name="selected_jobdesks[]" value="${val}">`);
                    });
                    form.get(0).submit();
                }
            });
        });

        $(document).on("click", ".delete-confirm", function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            const kode = $(this).data("kode") || "";
            window.showDeleteConfirm({
                title: 'Hapus Jobdesk?',
                message: 'Data uraian jobdesk ini akan dihapus secara permanen.',
                itemName: kode ? `Kode: ${kode}` : 'Jobdesk',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });

        $(".btn-reset-confirm").on("click", function(e) {
            e.preventDefault();
            let form = $(this).closest("form");
            window.showDeleteConfirm({
                title: 'Reset Semua Jobdesk?',
                message: 'Seluruh data jobdesk akan dihapus dari sistem dan tidak dapat dikembalikan.',
                itemName: 'Semua Data Jobdesk',
                confirmText: 'Ya, Reset Data',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
