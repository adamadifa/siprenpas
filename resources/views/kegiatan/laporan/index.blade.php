@extends('layouts.app')
@section('titlepage', 'Laporan Kegiatan')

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
                Laporan Kegiatan
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">Cetak atau ekspor laporan realisasi dan agenda kegiatan pegawai</p>
        </div>
        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
            <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                <i class="ti ti-smart-home text-xs"></i> Dashboard
            </a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span>Kegiatan</span>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span class="font-bold text-slate-800">Laporan</span>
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
                    data-target="#tab-realisasi">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/15 shrink-0 tab-icon-box">
                        <i class="ti ti-checklist text-base tab-icon"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold leading-tight">Laporan Realisasi</div>
                        <div class="text-[10px] opacity-80 truncate tab-sub">Laporan hasil realisasi kegiatan</div>
                    </div>
                    <i class="ti ti-chevron-right text-xs opacity-80 tab-arrow"></i>
                </button>

                <button type="button"
                    class="tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-all cursor-pointer bg-slate-50/70 hover:bg-slate-100 text-slate-700"
                    data-target="#tab-agenda">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-200/70 text-slate-500 shrink-0 tab-icon-box">
                        <i class="ti ti-calendar-event text-base tab-icon"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold leading-tight">Laporan Agenda</div>
                        <div class="text-[10px] text-slate-500 truncate tab-sub">Laporan rencana agenda kegiatan</div>
                    </div>
                    <i class="ti ti-chevron-right text-xs text-slate-400 tab-arrow"></i>
                </button>
            </div>

            {{-- Info Card --}}
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3.5 space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-800">
                    <i class="ti ti-bulb text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>Tips Cetak &amp; Ekspor</span>
                </div>
                <ul class="space-y-1.5 text-[11px] text-slate-600 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <i class="ti ti-point-filled text-[10px] mt-1 shrink-0" style="color: {{ $themeColor1 }};"></i>
                        <span>Gunakan tombol <strong class="text-slate-800">Cetak</strong> untuk membuka preview siap print (Ctrl+P / Save as PDF).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="ti ti-point-filled text-[10px] mt-1 shrink-0" style="color: {{ $themeColor1 }};"></i>
                        <span>Gunakan tombol <strong class="text-slate-800">Export Excel</strong> untuk mengunduh format spreadsheet (<span class="tabular-nums">.xls</span>).</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Right Column: Tab Panes --}}
        <div class="lg:col-span-8">
            {{-- Tab 1: Laporan Realisasi --}}
            <div id="tab-realisasi" class="tab-pane-content bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                            <i class="ti ti-checklist text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800 tracking-tight">Filter Laporan Realisasi Kegiatan</h2>
                            <p class="text-[11px] text-slate-500">Pilih kriteria pegawai dan periode untuk mencetak atau ekspor</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0" style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">Realisasi</span>
                </div>

                <form action="{{ route('kegiatan.laporan.cetak') }}" id="formLaporanRealisasi" method="POST" target="_blank" class="p-5 space-y-2.5 v2-validate" novalidate>
                    @csrf

                    @if ($can_filter_all)
                    {{-- Unit --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-building text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="kode_unit" id="kode_unit" aria-label="Unit Kerja"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Unit Kerja</option>
                                @foreach ($unit as $u)
                                    <option value="{{ $u->kode_unit }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Departemen --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-sitemap text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="kode_dept" id="kode_dept" aria-label="Departemen"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Departemen</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Jabatan --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-briefcase text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="kode_jabatan" id="kode_jabatan" aria-label="Jabatan"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Jabatan</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Pegawai --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-user text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="npp" id="npp" aria-label="Pegawai"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Pegawai</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-slate-200 my-1"></div>
                    @endif

                    {{-- Bulan --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-calendar-month text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="bulan" id="bulan" required data-label="Bulan" aria-label="Bulan"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Pilih Bulan *</option>
                                @foreach ($list_bulan as $d)
                                    <option value="{{ $d['kode_bulan'] }}">{{ $d['nama_bulan'] }}</option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Tahun --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="tahun" id="tahun" required data-label="Tahun" aria-label="Tahun"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all tabular-nums">
                                <option value="">Pilih Tahun *</option>
                                @for ($t = $start_year; $t <= date('Y'); $t++)
                                    <option value="{{ $t }}" {{ $t == date('Y') ? 'selected' : '' }}>{{ $t }}</option>
                                @endfor
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2.5">
                        <button type="submit"
                            class="w-full sm:flex-1 h-[38px] px-4 rounded-lg text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs hover:opacity-90 transition-all cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-printer text-sm"></i>
                            <span>Cetak Laporan Realisasi</span>
                        </button>
                        <button type="submit" name="export_excel" value="true"
                            class="w-full sm:w-auto sm:min-w-[160px] h-[38px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs transition-all cursor-pointer">
                            <i class="ti ti-file-spreadsheet text-sm"></i>
                            <span>Export Excel</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tab 2: Laporan Agenda --}}
            <div id="tab-agenda" class="tab-pane-content hidden bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                            <i class="ti ti-calendar-event text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800 tracking-tight">Filter Laporan Agenda Kegiatan</h2>
                            <p class="text-[11px] text-slate-500">Pilih kriteria pegawai dan periode untuk mencetak atau ekspor</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0" style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">Agenda</span>
                </div>

                <form action="{{ route('kegiatan.laporan.cetak-agenda') }}" id="formLaporanAgenda" method="POST" target="_blank" class="p-5 space-y-2.5 v2-validate" novalidate>
                    @csrf

                    @if ($can_filter_all)
                    {{-- Unit --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-building text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="kode_unit" id="agenda_kode_unit" aria-label="Unit Kerja"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Unit Kerja</option>
                                @foreach ($unit as $u)
                                    <option value="{{ $u->kode_unit }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Departemen --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-sitemap text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="kode_dept" id="agenda_kode_dept" aria-label="Departemen"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Departemen</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Jabatan --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-briefcase text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="kode_jabatan" id="agenda_kode_jabatan" aria-label="Jabatan"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Jabatan</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Pegawai --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-user text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="npp" id="agenda_npp" aria-label="Pegawai"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Semua Pegawai</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-slate-200 my-1"></div>
                    @endif

                    {{-- Bulan --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-calendar-month text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="bulan" id="agenda_bulan" required data-label="Bulan" aria-label="Bulan"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all">
                                <option value="">Pilih Bulan *</option>
                                @foreach ($list_bulan as $d)
                                    <option value="{{ $d['kode_bulan'] }}">{{ $d['nama_bulan'] }}</option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Tahun --}}
                    <div class="field-group">
                        <div class="relative">
                            <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="tahun" id="agenda_tahun" required data-label="Tahun" aria-label="Tahun"
                                class="w-full h-[38px] pl-9 pr-8 text-xs font-medium text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none cursor-pointer transition-all tabular-nums">
                                <option value="">Pilih Tahun *</option>
                                @for ($t = $start_year; $t <= date('Y'); $t++)
                                    <option value="{{ $t }}" {{ $t == date('Y') ? 'selected' : '' }}>{{ $t }}</option>
                                @endfor
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2.5">
                        <button type="submit"
                            class="w-full sm:flex-1 h-[38px] px-4 rounded-lg text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs hover:opacity-90 transition-all cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-printer text-sm"></i>
                            <span>Cetak Laporan Agenda</span>
                        </button>
                        <button type="submit" name="export_excel" value="true"
                            class="w-full sm:w-auto sm:min-w-[160px] h-[38px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs transition-all cursor-pointer">
                            <i class="ti ti-file-spreadsheet text-sm"></i>
                            <span>Export Excel</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const themeColor1 = @json($themeColor1);

    // Tab switching
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.dataset.target;

            tabBtns.forEach(b => {
                b.classList.remove('active', 'text-white', 'shadow-xs');
                b.classList.add('bg-slate-50/70', 'hover:bg-slate-100', 'text-slate-700');
                b.style.backgroundColor = '';

                const iconBox = b.querySelector('.tab-icon-box');
                const sub = b.querySelector('.tab-sub');
                const arrow = b.querySelector('.tab-arrow');
                if (iconBox) {
                    iconBox.classList.remove('bg-white/15');
                    iconBox.classList.add('bg-slate-200/70', 'text-slate-500');
                }
                if (sub) {
                    sub.classList.remove('opacity-80');
                    sub.classList.add('text-slate-500');
                }
                if (arrow) {
                    arrow.classList.remove('opacity-80');
                    arrow.classList.add('text-slate-400');
                }
            });

            this.classList.add('active', 'text-white', 'shadow-xs');
            this.classList.remove('bg-slate-50/70', 'hover:bg-slate-100', 'text-slate-700');
            this.style.backgroundColor = themeColor1;

            const activeIconBox = this.querySelector('.tab-icon-box');
            const activeSub = this.querySelector('.tab-sub');
            const activeArrow = this.querySelector('.tab-arrow');
            if (activeIconBox) {
                activeIconBox.classList.add('bg-white/15');
                activeIconBox.classList.remove('bg-slate-200/70', 'text-slate-500');
            }
            if (activeSub) {
                activeSub.classList.add('opacity-80');
                activeSub.classList.remove('text-slate-500');
            }
            if (activeArrow) {
                activeArrow.classList.add('opacity-80');
                activeArrow.classList.remove('text-slate-400');
            }

            tabPanes.forEach(p => p.classList.add('hidden'));
            const targetPane = document.querySelector(target);
            if (targetPane) targetPane.classList.remove('hidden');
        });
    });

    // V2 inline validation for _blank print/export forms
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

    document.querySelectorAll('form.v2-validate').forEach(form => {
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(el => {
            el.addEventListener('change', () => {
                if (el.value.trim()) clearErr(el);
            });
        });

        form.addEventListener('submit', function (e) {
            let firstInvalid = null;
            requiredFields.forEach(el => {
                if (!el.value.trim()) {
                    const label = el.dataset.label || 'Field';
                    setErr(el, label + ' wajib dipilih.');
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

    // Cascading Filter Logic
    function setupCascadingFilters(prefix = '') {
        const p = prefix ? prefix + '_' : '';
        const unitSel = document.getElementById(p + 'kode_unit');
        const deptSel = document.getElementById(p + 'kode_dept');
        const jabSel = document.getElementById(p + 'kode_jabatan');
        const nppSel = document.getElementById(p + 'npp');

        if (!unitSel) return;

        function fetchFilterOptions(triggerLevel) {
            const unit = unitSel.value;
            const dept = triggerLevel === 'unit' ? '' : deptSel.value;
            const jab = (triggerLevel === 'unit' || triggerLevel === 'dept') ? '' : jabSel.value;

            const params = new URLSearchParams({
                kode_unit: unit,
                kode_dept: dept,
                kode_jabatan: jab
            });

            fetch(`{{ route('kegiatan.laporan.get-filter-options') }}?${params.toString()}`)
                .then(res => res.json())
                .then(data => {
                    if (triggerLevel === 'unit') {
                        deptSel.innerHTML = '<option value="">Semua Departemen</option>';
                        data.departments.forEach(d => {
                            deptSel.innerHTML += `<option value="${d.kode_dept}">${d.nama_dept}</option>`;
                        });
                    }
                    if (triggerLevel === 'unit' || triggerLevel === 'dept') {
                        jabSel.innerHTML = '<option value="">Semua Jabatan</option>';
                        data.jabatans.forEach(j => {
                            jabSel.innerHTML += `<option value="${j.kode_jabatan}">${j.nama_jabatan}</option>`;
                        });
                    }
                    if (triggerLevel === 'unit' || triggerLevel === 'dept' || triggerLevel === 'jabatan') {
                        nppSel.innerHTML = '<option value="">Semua Pegawai</option>';
                        data.karyawans.forEach(k => {
                            nppSel.innerHTML += `<option value="${k.npp}">${k.nama_karyawan} (${k.npp})</option>`;
                        });
                    }
                })
                .catch(err => console.error('Error fetching filter options:', err));
        }

        unitSel.addEventListener('change', () => fetchFilterOptions('unit'));
        deptSel.addEventListener('change', () => fetchFilterOptions('dept'));
        jabSel.addEventListener('change', () => fetchFilterOptions('jabatan'));

        // Initial load
        fetchFilterOptions('unit');
    }

    setupCascadingFilters('');
    setupCascadingFilters('agenda');
});
</script>
@endpush
