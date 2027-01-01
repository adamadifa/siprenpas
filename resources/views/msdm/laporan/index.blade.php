@extends('layouts.app')
@section('titlepage', 'Laporan MSDM')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

@section('content')
<div class="space-y-4">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-printer text-xl" style="color: {{ $themeColor1 }};"></i>
                Laporan MSDM
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">Cetak dan ekspor data rekapitulasi presensi karyawan serta checklist ibadah harian</p>
        </div>
        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
            <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                <i class="ti ti-smart-home text-xs"></i> Dashboard
            </a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span>MSDM &amp; Layanan</span>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span class="font-bold text-slate-800">Laporan MSDM</span>
        </nav>
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {{-- Left Column: Tab Navigation & Tips --}}
        <div class="lg:col-span-4 space-y-3">
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-2 space-y-1.5">
                <button type="button"
                    class="tab-btn active w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-all cursor-pointer text-white shadow-xs"
                    style="background-color: {{ $themeColor1 }};"
                    data-target="#tab-presensi">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/15 shrink-0 tab-icon-box">
                        <i class="ti ti-fingerprint text-base tab-icon"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold leading-tight">Rekap Presensi</div>
                        <div class="text-[10px] opacity-80 truncate tab-sub">Kehadiran, jam &amp; izin absen</div>
                    </div>
                    <i class="ti ti-chevron-right text-xs opacity-80 tab-arrow"></i>
                </button>

                <button type="button"
                    class="tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-all cursor-pointer bg-slate-50/70 hover:bg-slate-100 text-slate-700"
                    data-target="#tab-checklistibadah">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-200/70 text-slate-500 shrink-0 tab-icon-box">
                        <i class="ti ti-clipboard-check text-base tab-icon"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold leading-tight">Checklist Ibadah</div>
                        <div class="text-[10px] text-slate-500 truncate tab-sub">Rekap pembiasaan ibadah</div>
                    </div>
                    <i class="ti ti-chevron-right text-xs text-slate-400 tab-arrow"></i>
                </button>
            </div>

            {{-- Info Card --}}
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3.5 space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-800">
                    <i class="ti ti-bulb text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>Petunjuk Cetak Laporan</span>
                </div>
                <ul class="space-y-1.5 text-[11px] text-slate-600 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <i class="ti ti-point-filled text-[10px] mt-1 shrink-0" style="color: {{ $themeColor1 }};"></i>
                        <span>Pilih filter periode <strong class="text-slate-800">Bulanan</strong> atau <strong class="text-slate-800">Rentang Tanggal</strong> sesuai kebutuhan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="ti ti-point-filled text-[10px] mt-1 shrink-0" style="color: {{ $themeColor1 }};"></i>
                        <span>Filter unit kerja &amp; karyawan bersifat opsional untuk rekap menyeluruh.</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Right Column: Tab Panes --}}
        <div class="lg:col-span-8">
            {{-- TAB 1: LAPORAN REKAP PRESENSI --}}
            <div id="tab-presensi" class="tab-pane-content bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                            <i class="ti ti-fingerprint text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800 tracking-tight">Laporan Rekap Presensi Karyawan</h2>
                            <p class="text-[11px] text-slate-500">Rekapitulasi absensi harian, jam kerja, keterlambatan, dan izin</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0" style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">Presensi</span>
                </div>

                <div class="p-5">
                    @if (session('warning'))
                        <div class="mb-4 p-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg text-xs font-semibold flex items-start gap-2">
                            <i class="ti ti-alert-triangle text-amber-500 text-base shrink-0 mt-0.5"></i>
                            <span>{{ session('warning') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('laporanmsdm.cetakpresensi') }}" method="POST" target="_blank" class="space-y-2.5 v2-validate" id="formPresensi" novalidate>
                        @csrf

                        {{-- Unit Kerja --}}
                        <div class="field-group">
                            @if (auth()->user()->kode_unit != 'U06')
                                <input type="hidden" name="kode_unit" id="presensi_kode_unit" value="{{ auth()->user()->kode_unit }}">
                                <div class="h-[38px] px-3 bg-slate-100/80 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 flex items-center gap-2">
                                    <i class="ti ti-lock text-sm text-slate-400"></i>
                                    <span>{{ textUpperCase(auth()->user()->unit->nama_unit ?? 'Unit Anda') }}</span>
                                </div>
                            @else
                                <div class="relative">
                                    <i class="ti ti-building text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    <select name="kode_unit" id="presensi_kode_unit" aria-label="Unit Kerja"
                                        class="select-unit w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                        <option value="">Semua Unit Kerja</option>
                                        @foreach ($unit as $d)
                                            <option value="{{ $d->kode_unit }}">{{ textUpperCase($d->nama_unit) }}</option>
                                        @endforeach
                                    </select>
                                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            @endif
                        </div>

                        {{-- Karyawan --}}
                        <div class="field-group">
                            <div class="relative">
                                <i class="ti ti-user text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <select name="npp" id="presensi_npp" aria-label="Karyawan"
                                    class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                    <option value="">Semua Karyawan</option>
                                </select>
                                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="border-t border-dashed border-slate-200 my-1"></div>

                        {{-- Tipe Filter Periode --}}
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 h-[36px] px-3 rounded-lg border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-100/70 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
                                <input type="radio" name="presensi_tipe_periode" value="bulan" class="accent-emerald-600 radio-tipe-periode" data-target="#presensi_container_bulan" data-alt="#presensi_container_tanggal" checked>
                                <span class="text-xs font-semibold text-slate-700">Bulanan</span>
                            </label>
                            <label class="flex items-center gap-2 h-[36px] px-3 rounded-lg border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-100/70 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
                                <input type="radio" name="presensi_tipe_periode" value="tanggal" class="accent-emerald-600 radio-tipe-periode" data-target="#presensi_container_tanggal" data-alt="#presensi_container_bulan">
                                <span class="text-xs font-semibold text-slate-700">Rentang Tanggal</span>
                            </label>
                        </div>

                        {{-- Periode 1: Bulan & Tahun --}}
                        <div id="presensi_container_bulan" class="space-y-2.5">
                            <div class="field-group">
                                <div class="relative">
                                    <i class="ti ti-calendar-month text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    <select name="bulan" id="presensi_bulan" required data-label="Bulan" aria-label="Bulan"
                                        class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                        <option value="">Pilih Bulan *</option>
                                        @foreach ($list_bulan as $d)
                                            <option {{ date('m') == $d['kode_bulan'] ? 'selected' : '' }} value="{{ $d['kode_bulan'] }}">
                                                {{ $d['nama_bulan'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="relative">
                                    <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    <select name="tahun" id="presensi_tahun" required data-label="Tahun" aria-label="Tahun"
                                        class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all tabular-nums">
                                        <option value="">Pilih Tahun *</option>
                                        @for ($t = $start_year; $t <= date('Y'); $t++)
                                            <option {{ date('Y') == $t ? 'selected' : '' }} value="{{ $t }}">{{ $t }}</option>
                                        @endfor
                                    </select>
                                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Periode 2: Rentang Tanggal --}}
                        <div id="presensi_container_tanggal" class="hidden space-y-2.5">
                            <div class="field-group">
                                <div class="relative flex items-center">
                                    <i class="ti ti-calendar-time text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                                    <span class="absolute left-9 text-[11px] font-bold text-slate-400 pointer-events-none z-10">Dari:</span>
                                    <input type="text" name="dari" id="presensi_dari" value="{{ date('Y-m-01') }}" required data-label="Dari Tanggal" aria-label="Dari Tanggal" placeholder="Pilih Tanggal Mulai"
                                        class="flatpickr-date w-full h-[38px] pl-20 pr-3 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all tabular-nums cursor-pointer">
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="relative flex items-center">
                                    <i class="ti ti-calendar-time text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                                    <span class="absolute left-9 text-[11px] font-bold text-slate-400 pointer-events-none z-10">Sampai:</span>
                                    <input type="text" name="sampai" id="presensi_sampai" value="{{ date('Y-m-t') }}" required data-label="Sampai Tanggal" aria-label="Sampai Tanggal" placeholder="Pilih Tanggal Selesai"
                                        class="flatpickr-date w-full h-[38px] pl-24 pr-3 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all tabular-nums cursor-pointer">
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2.5">
                            <button type="submit" name="submitButton" value="1"
                                class="w-full sm:flex-1 h-[38px] px-4 rounded-lg text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs hover:opacity-90 transition-all cursor-pointer"
                                style="background-color: {{ $themeColor1 }};">
                                <i class="ti ti-printer text-sm"></i>
                                <span>Cetak Laporan Presensi</span>
                            </button>
                            <button type="submit" name="exportButton" value="1"
                                class="w-full sm:w-auto sm:min-w-[160px] h-[38px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs transition-all cursor-pointer">
                                <i class="ti ti-file-spreadsheet text-sm"></i>
                                <span>Export Excel</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TAB 2: LAPORAN CHECKLIST IBADAH --}}
            <div id="tab-checklistibadah" class="tab-pane-content hidden bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                            <i class="ti ti-clipboard-check text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800 tracking-tight">Laporan Checklist Ibadah</h2>
                            <p class="text-[11px] text-slate-500">Rekapitulasi pelaksanaan ibadah wajib dan sunnah karyawan</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0" style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">Ibadah</span>
                </div>

                <div class="p-5">
                    <form action="{{ route('laporanmsdm.cetakchecklistibadah') }}" method="POST" target="_blank" class="space-y-2.5 v2-validate" id="formChecklistIbadah" novalidate>
                        @csrf

                        {{-- Unit Kerja --}}
                        <div class="field-group">
                            @if (auth()->user()->kode_unit != 'U06')
                                <input type="hidden" name="kode_unit" id="ibadah_kode_unit" value="{{ auth()->user()->kode_unit }}">
                                <div class="h-[38px] px-3 bg-slate-100/80 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 flex items-center gap-2">
                                    <i class="ti ti-lock text-sm text-slate-400"></i>
                                    <span>{{ textUpperCase(auth()->user()->unit->nama_unit ?? 'Unit Anda') }}</span>
                                </div>
                            @else
                                <div class="relative">
                                    <i class="ti ti-building text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    <select name="kode_unit" id="ibadah_kode_unit" aria-label="Unit Kerja"
                                        class="select-unit w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                        <option value="">Semua Unit Kerja</option>
                                        @foreach ($unit as $d)
                                            <option value="{{ $d->kode_unit }}">{{ textUpperCase($d->nama_unit) }}</option>
                                        @endforeach
                                    </select>
                                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            @endif
                        </div>

                        {{-- Karyawan --}}
                        <div class="field-group">
                            <div class="relative">
                                <i class="ti ti-user text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <select name="npp" id="ibadah_npp" aria-label="Karyawan"
                                    class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                    <option value="">Semua Karyawan</option>
                                </select>
                                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="border-t border-dashed border-slate-200 my-1"></div>

                        {{-- Tipe Filter Periode --}}
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 h-[36px] px-3 rounded-lg border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-100/70 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
                                <input type="radio" name="ibadah_tipe_periode" value="bulan" class="accent-emerald-600 radio-tipe-periode" data-target="#ibadah_container_bulan" data-alt="#ibadah_container_tanggal" checked>
                                <span class="text-xs font-semibold text-slate-700">Bulanan</span>
                            </label>
                            <label class="flex items-center gap-2 h-[36px] px-3 rounded-lg border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-100/70 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
                                <input type="radio" name="ibadah_tipe_periode" value="tanggal" class="accent-emerald-600 radio-tipe-periode" data-target="#ibadah_container_tanggal" data-alt="#ibadah_container_bulan">
                                <span class="text-xs font-semibold text-slate-700">Rentang Tanggal</span>
                            </label>
                        </div>

                        {{-- Periode 1: Bulan & Tahun --}}
                        <div id="ibadah_container_bulan" class="space-y-2.5">
                            <div class="field-group">
                                <div class="relative">
                                    <i class="ti ti-calendar-month text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    <select name="bulan" id="ibadah_bulan" required data-label="Bulan" aria-label="Bulan"
                                        class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                        <option value="">Pilih Bulan *</option>
                                        @foreach ($list_bulan as $d)
                                            <option {{ date('m') == $d['kode_bulan'] ? 'selected' : '' }} value="{{ $d['kode_bulan'] }}">
                                                {{ $d['nama_bulan'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="relative">
                                    <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    <select name="tahun" id="ibadah_tahun" required data-label="Tahun" aria-label="Tahun"
                                        class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all tabular-nums">
                                        <option value="">Pilih Tahun *</option>
                                        @for ($t = $start_year; $t <= date('Y'); $t++)
                                            <option {{ date('Y') == $t ? 'selected' : '' }} value="{{ $t }}">{{ $t }}</option>
                                        @endfor
                                    </select>
                                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Periode 2: Rentang Tanggal --}}
                        <div id="ibadah_container_tanggal" class="hidden space-y-2.5">
                            <div class="field-group">
                                <div class="relative flex items-center">
                                    <i class="ti ti-calendar-time text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                                    <span class="absolute left-9 text-[11px] font-bold text-slate-400 pointer-events-none z-10">Dari:</span>
                                    <input type="text" name="dari" id="ibadah_dari" value="{{ date('Y-m-01') }}" required data-label="Dari Tanggal" aria-label="Dari Tanggal" placeholder="Pilih Tanggal Mulai"
                                        class="flatpickr-date w-full h-[38px] pl-20 pr-3 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all tabular-nums cursor-pointer">
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="relative flex items-center">
                                    <i class="ti ti-calendar-time text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                                    <span class="absolute left-9 text-[11px] font-bold text-slate-400 pointer-events-none z-10">Sampai:</span>
                                    <input type="text" name="sampai" id="ibadah_sampai" value="{{ date('Y-m-t') }}" required data-label="Sampai Tanggal" aria-label="Sampai Tanggal" placeholder="Pilih Tanggal Selesai"
                                        class="flatpickr-date w-full h-[38px] pl-24 pr-3 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all tabular-nums cursor-pointer">
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2.5">
                            <button type="submit" name="submitButton" value="1"
                                class="w-full sm:flex-1 h-[38px] px-4 rounded-lg text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs hover:opacity-90 transition-all cursor-pointer"
                                style="background-color: {{ $themeColor1 }};">
                                <i class="ti ti-printer text-sm"></i>
                                <span>Cetak Rekap Checklist Ibadah</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(document).ready(function() {
        const themeColor1 = @json($themeColor1);

        // Tab switching
        $('.tab-btn').on('click', function() {
            const targetId = $(this).data('target');

            $('.tab-btn').each(function() {
                $(this)
                    .removeClass('active text-white shadow-xs')
                    .addClass('bg-slate-50/70 hover:bg-slate-100 text-slate-700')
                    .css('background-color', '');
                $(this).find('.tab-icon-box').removeClass('bg-white/15').addClass('bg-slate-200/70 text-slate-500');
                $(this).find('.tab-sub').removeClass('opacity-80').addClass('text-slate-500');
                $(this).find('.tab-arrow').removeClass('opacity-80').addClass('text-slate-400');
            });

            $(this)
                .addClass('active text-white shadow-xs')
                .removeClass('bg-slate-50/70 hover:bg-slate-100 text-slate-700')
                .css('background-color', themeColor1);
            $(this).find('.tab-icon-box').addClass('bg-white/15').removeClass('bg-slate-200/70 text-slate-500');
            $(this).find('.tab-sub').addClass('opacity-80').removeClass('text-slate-500');
            $(this).find('.tab-arrow').addClass('opacity-80').removeClass('text-slate-400');

            $('.tab-pane-content').addClass('hidden');
            $(targetId).removeClass('hidden');
        });

        // Init flatpickr for rentang tanggal
        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        // Disable inputs di container tersembunyi pada page load
        $('#presensi_container_tanggal').find('input').prop('disabled', true);
        $('#ibadah_container_tanggal').find('input').prop('disabled', true);

        // V2 inline validation helpers
        function setErr(el, msg) {
            const group = el.closest('.field-group');
            if (!group) return;
            el.classList.add('border-rose-400', 'focus:border-rose-500', 'focus:ring-rose-500/20');
            el.classList.remove('border-slate-200', 'focus:border-emerald-500', 'focus:ring-emerald-500/20');
            let err = group.querySelector('.field-error-msg');
            if (!err) {
                err = document.createElement('p');
                err.className = 'field-error-msg text-[11px] font-medium text-rose-500 mt-1 flex items-center gap-1';
                group.appendChild(err);
            }
            err.innerHTML = '<i class="ti ti-alert-circle text-xs shrink-0"></i><span>' + msg + '</span>';
        }

        function clearErr(el) {
            const group = el.closest('.field-group');
            if (!group) return;
            el.classList.remove('border-rose-400', 'focus:border-rose-500', 'focus:ring-rose-500/20');
            el.classList.add('border-slate-200', 'focus:border-emerald-500', 'focus:ring-emerald-500/20');
            const err = group.querySelector('.field-error-msg');
            if (err) err.remove();
        }

        // Toggle antara Filter Bulanan vs Rentang Tanggal
        $('.radio-tipe-periode').on('change', function() {
            const target = $(this).data('target');
            const alt = $(this).data('alt');

            $(alt).addClass('hidden');
            $(target).removeClass('hidden');

            $(alt).find('select, input').each(function() {
                clearErr(this);
                $(this).prop('disabled', true);
            });
            $(target).find('select, input').prop('disabled', false);

            if ($(this).val() === 'tanggal') {
                $(alt).find('select').val('');
            }
        });

        // Bind V2 inline validation on _blank forms
        document.querySelectorAll('form.v2-validate').forEach(form => {
            form.querySelectorAll('[required]').forEach(el => {
                el.addEventListener('change', () => {
                    if (!el.disabled && el.value.trim()) clearErr(el);
                });
            });

            form.addEventListener('submit', function(e) {
                let firstInvalid = null;
                form.querySelectorAll('[required]').forEach(el => {
                    if (el.disabled) return;
                    if (!el.value.trim()) {
                        const label = el.dataset.label || 'Field';
                        setErr(el, label + ' wajib diisi.');
                        if (!firstInvalid) firstInvalid = el;
                    } else {
                        clearErr(el);
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                }
            });
        });

        // Helper to load karyawan dynamically based on selected unit
        function setupKaryawanLoader(unitSelector, nppSelector) {
            let $unit = $(unitSelector);
            let $npp = $(nppSelector);

            function load(kodeUnit) {
                $npp.empty().append('<option value="">Semua Karyawan</option>');

                if (kodeUnit) {
                    $npp.prop('disabled', true);
                    $npp.html('<option value="">Memuat data karyawan...</option>');

                    $.ajax({
                        url: '{{ route("karyawan.get-by-unit") }}',
                        method: 'GET',
                        data: { kode_unit: kodeUnit },
                        success: function(res) {
                            $npp.prop('disabled', false);
                            $npp.empty().append('<option value="">Semua Karyawan</option>');

                            if (res.success && res.data.length > 0) {
                                $.each(res.data, function(idx, k) {
                                    $npp.append(
                                        $('<option></option>')
                                            .attr('value', k.npp)
                                            .text(k.nama + (k.jabatan ? ' - ' + k.jabatan : ''))
                                    );
                                });
                            }
                        },
                        error: function() {
                            $npp.prop('disabled', false);
                            $npp.empty().append('<option value="">Gagal memuat karyawan</option>');
                        }
                    });
                } else {
                    $npp.prop('disabled', false);
                }
            }

            $unit.on('change', function() {
                load($(this).val());
            });

            let initialUnit = $unit.val();
            if (initialUnit) {
                load(initialUnit);
            }
        }

        setupKaryawanLoader('#presensi_kode_unit', '#presensi_npp');
        setupKaryawanLoader('#ibadah_kode_unit', '#ibadah_npp');
    });
</script>
@endpush
