@extends('layouts.app')
@section('titlepage', 'Laporan Keuangan')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#117956';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <i class="ti ti-printer text-2xl" style="color: {{ $themeColor1 }};"></i>
                <span>Laporan Keuangan</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Pusat cetak dan ekspor rekapitulasi tagihan biaya santri serta histori transaksi pembayaran
            </p>
        </div>

        <!-- Right Breadcrumb Navigation -->
        <nav class="flex items-center text-xs text-slate-400 font-medium">
            <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                <i class="ti ti-home text-sm"></i>
                <span>Dashboard</span>
            </a>
            <span class="mx-2 text-slate-300">/</span>
            <span class="text-slate-500 flex items-center gap-1">
                <i class="ti ti-wallet text-sm"></i>
                <span>Keuangan</span>
            </span>
            <span class="mx-2 text-slate-300">/</span>
            <span class="font-bold text-slate-800">Laporan</span>
        </nav>
    </div>

    <!-- ================= 2. MAIN TWO-COLUMN LAYOUT ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        
        <!-- LEFT: REPORT NAVIGATION TABS (4 Cols on LG) -->
        <div class="lg:col-span-4 space-y-3.5">
            
            <!-- Navigation Card -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-2.5 shadow-xs">
                <div class="px-2.5 pt-1.5 pb-2 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                    Pilih Jenis Laporan
                </div>

                <div class="space-y-1.5" id="reportNavList">
                    @can('lk.rekaptagihan')
                        <button type="button" 
                                class="report-nav-btn active w-full flex items-center justify-between p-2.5 rounded-xl text-left transition-all duration-150 cursor-pointer"
                                data-target="#rekaptagihan" 
                                data-report-title="Laporan Rekap Tagihan Santri"
                                data-report-subtitle="Rekapitulasi tagihan, potongan, mutasi, dan total saldo berjalan per unit & tingkat"
                                data-report-icon="ti ti-file-invoice">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="nav-icon-box w-8 h-8 rounded-lg flex items-center justify-center text-base font-bold shrink-0 transition-colors">
                                    <i class="ti ti-file-invoice"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="nav-title text-xs font-bold tracking-tight truncate">Rekap Tagihan</div>
                                    <div class="nav-desc text-[11px] truncate">Per Unit & Tingkat Kelas</div>
                                </div>
                            </div>
                            <i class="ti ti-chevron-right nav-arrow text-sm shrink-0 transition-transform"></i>
                        </button>
                    @endcan

                    @can('lk.pembayaran')
                        <button type="button" 
                                class="report-nav-btn @cannot('lk.rekaptagihan') active @endcannot w-full flex items-center justify-between p-2.5 rounded-xl text-left transition-all duration-150 cursor-pointer"
                                data-target="#pembayaran" 
                                data-report-title="Laporan Transaksi Pembayaran"
                                data-report-subtitle="Daftar histori transaksi penerimaan pembayaran santri berdasarkan rentang periode"
                                data-report-icon="ti ti-cash">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="nav-icon-box w-8 h-8 rounded-lg flex items-center justify-center text-base font-bold shrink-0 transition-colors">
                                    <i class="ti ti-cash"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="nav-title text-xs font-bold tracking-tight truncate">Pembayaran</div>
                                    <div class="nav-desc text-[11px] truncate">Histori Kas Masuk / Periode</div>
                                </div>
                            </div>
                            <i class="ti ti-chevron-right nav-arrow text-sm shrink-0 transition-transform"></i>
                        </button>
                    @endcan
                </div>
            </div>

            <!-- Helpful Guide Card (Solid Theme Green) -->
            <div class="text-white rounded-2xl p-3.5 shadow-sm" style="background-color: {{ $themeColor1 }};">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-6 h-6 rounded-lg bg-white/15 flex items-center justify-center text-xs font-bold text-white">
                        <i class="ti ti-bulb"></i>
                    </div>
                    <span class="text-xs font-bold text-white">Tips Cetak & Ekspor</span>
                </div>
                <ul class="text-[11px] text-white/85 space-y-1.5 list-disc pl-4 leading-relaxed mb-0">
                    <li>Gunakan tombol <b class="text-white">Cetak</b> untuk membuka tampilan preview cetak siap print (Ctrl+P / Save as PDF).</li>
                    <li>Gunakan tombol <b class="text-white">Export Excel</b> untuk mengunduh format spreadsheet (.xls) agar mudah diolah lebih lanjut.</li>
                </ul>
            </div>
        </div>

        <!-- RIGHT: ACTIVE REPORT FORM CARD (8 Cols on LG) -->
        <div class="lg:col-span-8">
            <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
                
                <!-- Seamless Solid Theme Header -->
                <div class="px-4 py-3 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 border-0" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-white/15 text-white flex items-center justify-center text-sm font-bold border border-white/20 shrink-0">
                            <i class="ti ti-printer" id="activeHeaderIcon"></i>
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-white tracking-tight m-0" id="activeReportTitle">
                                Laporan Rekap Tagihan Santri
                            </h3>
                            <p class="text-[11px] text-white/80 font-medium mt-0.5 mb-0" id="activeReportSubtitle">
                                Rekapitulasi tagihan, potongan, mutasi, dan total saldo berjalan per unit & tingkat
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/15 text-white border border-white/25 shrink-0 self-start sm:self-auto">
                        <i class="ti ti-file-analytics text-xs"></i>
                        <span>Form Filter</span>
                    </span>
                </div>

                <!-- Form Content Panes -->
                <div class="p-4 sm:p-5 bg-white" id="reportPanels">
                    @can('lk.rekaptagihan')
                        <div class="report-panel block" id="rekaptagihan">
                            @include('keuangan.laporan.rekaptagihan')
                        </div>
                    @endcan

                    @can('lk.pembayaran')
                        <div class="report-panel @can('lk.rekaptagihan') hidden @else block @endcan" id="pembayaran">
                            @include('keuangan.laporan.pembayaran')
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modern Tab Button Styles -->
<style>
    .report-nav-btn {
        background: transparent;
        color: #475569;
        border: 1px solid transparent;
    }
    .report-nav-btn:hover:not(.active) {
        background: #f8fafc;
        color: #0f172a;
        border-color: #f1f5f9;
    }
    .report-nav-btn .nav-icon-box {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }
    .report-nav-btn .nav-title {
        color: #1e293b;
    }
    .report-nav-btn .nav-desc {
        color: #94a3b8;
    }
    .report-nav-btn .nav-arrow {
        color: #cbd5e1;
    }

    /* Active Tab Button using Dynamic Theme Color */
    .report-nav-btn.active {
        background: #f8fafc !important;
        border: 1px solid {{ $themeColor1 }}35 !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
    }
    .report-nav-btn.active .nav-icon-box {
        background: {{ $themeColor1 }} !important;
        color: #ffffff !important;
        border-color: {{ $themeColor1 }} !important;
    }
    .report-nav-btn.active .nav-title {
        color: {{ $themeColor1 }} !important;
        font-weight: 800 !important;
    }
    .report-nav-btn.active .nav-desc {
        color: #475569 !important;
        font-weight: 600 !important;
    }
    .report-nav-btn.active .nav-arrow {
        color: {{ $themeColor1 }} !important;
        transform: translateX(3px);
    }
</style>

@endsection

@push('myscript')
<script>
    $(function() {
        // Tab switching logic
        $(document).on('click', '.report-nav-btn', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const targetId = $btn.data('target');
            if (!targetId) return;

            // 1. Update tab buttons
            $('.report-nav-btn').removeClass('active');
            $btn.addClass('active');

            // 2. Switch panels
            $('.report-panel').addClass('hidden').removeClass('block');
            $(targetId).removeClass('hidden').addClass('block');

            // 3. Update header content
            const title = $btn.data('report-title') || 'Laporan Keuangan';
            const subtitle = $btn.data('report-subtitle') || 'Silakan tentukan parameter filter laporan di bawah ini';
            const iconClass = $btn.data('report-icon') || 'ti ti-printer';

            $('#activeReportTitle').text(title);
            $('#activeReportSubtitle').text(subtitle);
            $('#activeHeaderIcon').attr('class', iconClass);
        });

        // Initialize active header on page load
        const $initialActive = $('.report-nav-btn.active').first();
        if ($initialActive.length) {
            $('#activeReportTitle').text($initialActive.data('report-title'));
            $('#activeReportSubtitle').text($initialActive.data('report-subtitle'));
            $('#activeHeaderIcon').attr('class', $initialActive.data('report-icon'));
        }

        // Tingkat AJAX Loading Handler
        function loadTingkat(kode_unit, targetSelect) {
            const $select = $(targetSelect);
            if (!kode_unit) {
                $select.html('<option value="">-- Pilih Tingkat --</option>');
                return;
            }

            $.ajax({
                type: "POST",
                url: "{{ route('unit.gettingkatbyunit') }}",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_unit: kode_unit
                },
                success: function(respond) {
                    $select.html(respond);
                },
                error: function() {
                    $select.html('<option value="">-- Gagal memuat tingkat --</option>');
                }
            });
        }

        // Event for Unit change in Rekap Tagihan form
        $('#kode_unit_rekap').on('change', function() {
            loadTingkat($(this).val(), '#tingkat_rekap');
        });

        // Event for Unit change in Pembayaran form
        $('#kode_unit_bayar').on('change', function() {
            loadTingkat($(this).val(), '#tingkat_bayar');
        });

        // Inline Validation Helpers (UI Guidelines Section 9)
        function clearErr(el) {
            const $el = $(el);
            $el.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $el.closest('.relative').find('i, svg').first().removeClass('text-rose-500').addClass('text-slate-400');
            $el.closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            const $el = $(el);
            $el.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $el.closest('.relative').find('i, svg').first().removeClass('text-slate-400').addClass('text-rose-500');
            const $g = $el.closest('.field-group');
            $g.find('.field-error-msg').remove();
            $g.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>${msg}</span>
                </p>
            `);
        }

        $(document).on('input change', '#formRekapTagihan input, #formRekapTagihan select, #formPembayaran input, #formPembayaran select', function() {
            clearErr(this);
        });

        function applyBlankSpinner($form) {
            const activeBtn = document.activeElement;
            const $btn = (activeBtn && $(activeBtn).closest($form).length && $(activeBtn).is('button[type="submit"]'))
                ? $(activeBtn)
                : $form.find('button[type="submit"]').first();
            if (!$btn.length) return;
            const origHtml = $btn.html();
            const isLightBtn = $btn.hasClass('text-emerald-800');
            const spinColor = isLightBtn ? 'text-emerald-700' : 'text-white';
            $btn.addClass('opacity-75 pointer-events-none').html(
                `<svg class="animate-spin h-3.5 w-3.5 ${spinColor} shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Menyiapkan...</span>`
            );
            setTimeout(() => {
                $btn.removeClass('opacity-75 pointer-events-none').html(origHtml);
            }, 2500);
        }

        // Form Validation for Rekap Tagihan
        $('#formRekapTagihan').on('submit', function(e) {
            const $form = $(this);
            const $unit = $form.find('#kode_unit_rekap');
            const $tingkat = $form.find('#tingkat_rekap');
            const $ta = $form.find('#kode_ta_rekap');

            clearErr($unit);
            clearErr($tingkat);
            clearErr($ta);

            let hasErr = false;
            if (!$unit.val()) {
                setErr($unit, 'Unit Sekolah wajib dipilih.');
                hasErr = true;
            }
            if (!$tingkat.val()) {
                setErr($tingkat, 'Tingkat / Jenjang wajib dipilih.');
                hasErr = true;
            }
            if (!$ta.val()) {
                setErr($ta, 'Tahun Ajaran wajib dipilih.');
                hasErr = true;
            }

            if (hasErr) {
                e.preventDefault();
                $form.find('.border-rose-500').first().focus();
                return false;
            }

            applyBlankSpinner($form);
        });

        // Form Validation for Pembayaran
        $('#formPembayaran').on('submit', function(e) {
            const $form = $(this);
            const $dari = $form.find('#dari');
            const $sampai = $form.find('#sampai');

            clearErr($dari);
            clearErr($sampai);

            let hasErr = false;
            if (!$dari.val()) {
                setErr($dari, 'Tanggal awal periode wajib diisi.');
                hasErr = true;
            }
            if (!$sampai.val()) {
                setErr($sampai, 'Tanggal akhir periode wajib diisi.');
                hasErr = true;
            } else if ($dari.val() && new Date($dari.val()) > new Date($sampai.val())) {
                setErr($sampai, 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.');
                hasErr = true;
            }

            if (hasErr) {
                e.preventDefault();
                $form.find('.border-rose-500').first().focus();
                return false;
            }

            applyBlankSpinner($form);
        });
    });
</script>
@endpush

