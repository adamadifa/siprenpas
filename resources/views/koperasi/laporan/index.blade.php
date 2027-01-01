@extends('layouts.app')
@section('titlepage', 'Laporan Koperasi')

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
                <span>Laporan Koperasi</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Cetak dan ekspor data laporan simpanan, tabungan, dan pembiayaan anggota koperasi
            </p>
        </div>
        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
            <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                <i class="ti ti-smart-home text-xs"></i> Dashboard
            </a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span>Koperasi</span>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span class="font-bold text-slate-800">Laporan</span>
        </nav>
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {{-- Left Column: Tab Navigation & Tips --}}
        <div class="lg:col-span-4 space-y-3">
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-2 space-y-1.5" id="koperasi-tab-nav">
                @can('simpanan.index')
                    <button type="button"
                            class="tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-all cursor-pointer bg-slate-50/70 hover:bg-slate-100 text-slate-700"
                            data-target="#tab-simpanan">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-200/70 text-slate-500 shrink-0 tab-icon-box">
                            <i class="ti ti-database text-base tab-icon"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-bold leading-tight">Laporan Simpanan</div>
                            <div class="text-[10px] text-slate-500 truncate tab-sub">Mutasi &amp; rekap simpanan anggota</div>
                        </div>
                        <i class="ti ti-chevron-right text-xs text-slate-400 tab-arrow"></i>
                    </button>
                @endcan

                @can('tabungan.index')
                    <button type="button"
                            class="tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-all cursor-pointer bg-slate-50/70 hover:bg-slate-100 text-slate-700"
                            data-target="#tab-tabungan">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-200/70 text-slate-500 shrink-0 tab-icon-box">
                            <i class="ti ti-wallet text-base tab-icon"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-bold leading-tight">Laporan Tabungan</div>
                            <div class="text-[10px] text-slate-500 truncate tab-sub">Transaksi setoran &amp; penarikan</div>
                        </div>
                        <i class="ti ti-chevron-right text-xs text-slate-400 tab-arrow"></i>
                    </button>
                @endcan

                @can('pembiayaan.index')
                    <button type="button"
                            class="tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-all cursor-pointer bg-slate-50/70 hover:bg-slate-100 text-slate-700"
                            data-target="#tab-pembiayaan">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-200/70 text-slate-500 shrink-0 tab-icon-box">
                            <i class="ti ti-credit-card text-base tab-icon"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-bold leading-tight">Laporan Pembiayaan</div>
                            <div class="text-[10px] text-slate-500 truncate tab-sub">Akad &amp; angsuran pembiayaan</div>
                        </div>
                        <i class="ti ti-chevron-right text-xs text-slate-400 tab-arrow"></i>
                    </button>
                @endcan
            </div>

            {{-- Info Card --}}
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3.5 space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-800">
                    <i class="ti ti-bulb text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>Petunjuk Cetak &amp; Ekspor</span>
                </div>
                <ul class="space-y-1.5 text-[11px] text-slate-600 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <i class="ti ti-point-filled text-[10px] mt-1 shrink-0" style="color: {{ $themeColor1 }};"></i>
                        <span>Tentukan rentang tanggal <strong class="text-slate-800">Dari</strong> dan <strong class="text-slate-800">Sampai</strong> sebelum mencetak laporan.</span>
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
            @can('simpanan.index')
                <div id="tab-simpanan" class="tab-pane-content hidden bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0"
                                 style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                                <i class="ti ti-database text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-800 tracking-tight">Laporan Simpanan</h2>
                                <p class="text-[11px] text-slate-500">Filter jenis simpanan, anggota, dan periode tanggal</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0"
                              style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">Simpanan</span>
                    </div>
                    <div class="p-5">
                        @include('koperasi.laporan.simpanan')
                    </div>
                </div>
            @endcan

            @can('tabungan.index')
                <div id="tab-tabungan" class="tab-pane-content hidden bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0"
                                 style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                                <i class="ti ti-wallet text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-800 tracking-tight">Laporan Tabungan</h2>
                                <p class="text-[11px] text-slate-500">Filter jenis tabungan dan periode tanggal transaksi</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0"
                              style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">Tabungan</span>
                    </div>
                    <div class="p-5">
                        @include('koperasi.laporan.tabungan')
                    </div>
                </div>
            @endcan

            @can('pembiayaan.index')
                <div id="tab-pembiayaan" class="tab-pane-content hidden bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0"
                                 style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                                <i class="ti ti-credit-card text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-800 tracking-tight">Laporan Pembiayaan</h2>
                                <p class="text-[11px] text-slate-500">Filter periode tanggal pencairan &amp; angsuran pembiayaan</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0"
                              style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">Pembiayaan</span>
                    </div>
                    <div class="p-5">
                        @include('koperasi.laporan.pembiayaan')
                    </div>
                </div>
            @endcan
        </div>
    </div>

</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const themeColor1 = @json($themeColor1);

        function activateTab($btn) {
            if (!$btn.length) return;
            const target = $btn.data('target');

            $('.tab-btn').each(function() {
                $(this)
                    .removeClass('active text-white shadow-xs')
                    .addClass('bg-slate-50/70 hover:bg-slate-100 text-slate-700')
                    .css('background-color', '');
                $(this).find('.tab-icon-box').removeClass('bg-white/15').addClass('bg-slate-200/70 text-slate-500');
                $(this).find('.tab-sub').removeClass('opacity-80').addClass('text-slate-500');
                $(this).find('.tab-arrow').removeClass('opacity-80').addClass('text-slate-400');
            });

            $btn
                .addClass('active text-white shadow-xs')
                .removeClass('bg-slate-50/70 hover:bg-slate-100 text-slate-700')
                .css('background-color', themeColor1);
            $btn.find('.tab-icon-box').addClass('bg-white/15').removeClass('bg-slate-200/70 text-slate-500');
            $btn.find('.tab-sub').addClass('opacity-80').removeClass('text-slate-500');
            $btn.find('.tab-arrow').addClass('opacity-80').removeClass('text-slate-400');

            $('.tab-pane-content').addClass('hidden');
            $(target).removeClass('hidden');
        }

        // Activate first available tab
        activateTab($('.tab-btn').first());

        $('.tab-btn').on('click', function() {
            activateTab($(this));
        });

        // Init flatpickr
        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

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

        // Toggle Transaksi (Tanggal) vs Rekap Tahunan
        $('.radio-tipe-koperasi').on('change', function() {
            const $show = $($(this).data('show'));
            const $hide = $($(this).data('hide'));

            $hide.addClass('hidden').find('input, select').each(function() {
                clearErr(this);
                $(this).prop('disabled', true);
            });
            $show.removeClass('hidden').find('input, select').prop('disabled', false);
        });

        document.querySelectorAll('form.v2-validate').forEach(form => {
            const dariEl = form.querySelector('input[name="dari"]');
            const sampaiEl = form.querySelector('input[name="sampai"]');
            const tahunEl = form.querySelector('select[name="tahun"]');

            [dariEl, sampaiEl, tahunEl].forEach(el => {
                if (!el) return;
                el.addEventListener('change', () => {
                    if (!el.disabled && el.value.trim()) clearErr(el);
                });
            });

            form.addEventListener('submit', function(e) {
                let firstInvalid = null;

                if (dariEl && !dariEl.disabled) {
                    if (!dariEl.value.trim()) {
                        setErr(dariEl, 'Dari Tanggal wajib diisi.');
                        if (!firstInvalid) firstInvalid = dariEl;
                    } else {
                        clearErr(dariEl);
                    }
                }

                if (sampaiEl && !sampaiEl.disabled) {
                    if (!sampaiEl.value.trim()) {
                        setErr(sampaiEl, 'Sampai Tanggal wajib diisi.');
                        if (!firstInvalid) firstInvalid = sampaiEl;
                    } else if (dariEl && dariEl.value.trim()) {
                        const start = new Date(dariEl.value);
                        const end = new Date(sampaiEl.value);
                        if (start.getTime() > end.getTime()) {
                            setErr(sampaiEl, 'Sampai Tanggal harus lebih akhir atau sama dengan Dari Tanggal.');
                            if (!firstInvalid) firstInvalid = sampaiEl;
                        } else {
                            clearErr(sampaiEl);
                        }
                    }
                }

                if (tahunEl && !tahunEl.disabled) {
                    if (!tahunEl.value.trim()) {
                        setErr(tahunEl, 'Tahun wajib dipilih.');
                        if (!firstInvalid) firstInvalid = tahunEl;
                    } else {
                        clearErr(tahunEl);
                    }
                }

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                }
            });
        });
    });
</script>
@endpush
