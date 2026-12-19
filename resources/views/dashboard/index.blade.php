@extends('layouts.app')
@section('titlepage', 'Dashboard Eksekutif')

@php
    $themeColor1 = '#064e3b';
    $themeColor2 = '#0f766e';
@endphp

@section('content')
<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">

    <!-- ================= 1. PAGE HEADER (STANDARD V2) ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Left: Title, User Greeting & Subtitle -->
        <div class="flex items-center gap-3 min-w-0">
            <div class="relative w-10 h-10 rounded-xl flex items-center justify-center text-white font-extrabold text-sm shadow-xs overflow-hidden shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                @if (auth()->check() && auth()->user()->foto)
                    <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Avatar" class="w-full h-full object-cover">
                @else
                    <span>{{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 2)) : 'AD' }}</span>
                @endif
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-400 border-2 border-white rounded-full"></span>
            </div>

            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2 truncate">
                        <i class="ti ti-layout-dashboard text-xl shrink-0" style="color: {{ $themeColor1 }};"></i>
                        <span class="truncate">Selamat Datang, {{ auth()->user()->name }}</span>
                    </h1>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        {{ auth()->user()->getRoleNames()->first() ?? 'Pengguna' }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5 truncate">
                    {{ $pengaturan->nama_sekolah ?? 'Pesantren Persatuan Islam 80 Al Amin' }} &bull; Monitoring Administrasi & Kesiapan 4 Pilar Data
                </p>
            </div>
        </div>

        <!-- Right: Breadcrumb & Compact Clock + Refresh -->
        <div class="flex flex-col md:items-end gap-2 shrink-0">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Ringkasan Eksekutif</span>
            </nav>

            <div class="flex items-center gap-2">
                <div class="inline-flex items-center gap-2 h-[34px] px-3 bg-white border border-slate-200/80 rounded-lg text-xs shadow-2xs">
                    <i class="ti ti-clock text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span id="currentDate" class="text-[11px] font-semibold text-slate-500 hidden sm:inline"></span>
                    <span class="text-slate-300 hidden sm:inline">|</span>
                    <span id="currentTime" class="font-mono font-bold text-slate-900 tabular-nums"></span>
                </div>

                <button type="button"
                        id="btnRefreshReport"
                        style="background-color: {{ $themeColor1 }};"
                        class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90">
                    <i class="ti ti-refresh text-sm transition-transform duration-300" id="refreshIcon"></i>
                    <span>Segarkan Data</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER TOOLBAR & VIEW SWITCHER (STANDARD V2) ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
            <!-- Filter Tahun Ajaran -->
            <div class="{{ (auth()->user()->kode_unit == 'U06' || auth()->user()->hasRole('super admin')) ? 'lg:col-span-6' : 'lg:col-span-12' }} relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i class="ti ti-calendar text-sm"></i>
                </div>
                <select id="filter_kode_ta"
                        class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    @foreach ($tahunajaran as $ta)
                        <option value="{{ $ta->kode_ta }}" {{ ($activeTa && $activeTa->kode_ta == $ta->kode_ta) ? 'selected' : '' }}>
                            TA {{ $ta->tahun_ajaran }} {{ $ta->status == '1' ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                    <i class="ti ti-chevron-down text-xs"></i>
                </div>
            </div>

            <!-- Filter Unit (Jika Super Admin / U06) -->
            @if (auth()->user()->kode_unit == 'U06' || auth()->user()->hasRole('super admin'))
                <div class="lg:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-school text-sm"></i>
                    </div>
                    <select id="filter_kode_unit"
                            class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                        <option value="">Semua Unit / Jenjang</option>
                        @foreach ($units as $u)
                            <option value="{{ $u->kode_unit }}">{{ $u->nama_unit }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                        <i class="ti ti-chevron-down text-xs"></i>
                    </div>
                </div>
            @else
                <input type="hidden" id="filter_kode_unit" value="{{ auth()->user()->kode_unit }}">
            @endif
        </div>

        <!-- Info & View Switcher Row -->
        <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <i class="ti ti-chart-dots-3 text-sm" style="color: {{ $themeColor1 }};"></i>
                <span class="font-semibold text-slate-700">Monitoring Kesiapan 4 Pilar Data</span>
                <span class="text-slate-300 hidden sm:inline">&bull;</span>
                <span class="hidden sm:inline text-[11px] text-slate-400">Kurikulum, jadwal pelajaran, kelengkapan berkas santri &amp; ploting rombel</span>
            </div>

            <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80">
                <button type="button"
                        @click="viewMode = 'list'"
                        :class="viewMode === 'list' ? 'bg-white text-slate-900 font-bold shadow-2xs' : 'text-slate-500 hover:text-slate-700 font-medium'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] transition cursor-pointer">
                    <i class="ti ti-layout-grid text-xs"></i>
                    <span>Kartu</span>
                </button>
                <button type="button"
                        @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'bg-white text-slate-900 font-bold shadow-2xs' : 'text-slate-500 hover:text-slate-700 font-medium'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] transition cursor-pointer">
                    <i class="ti ti-table text-xs"></i>
                    <span>Tabel</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= 3. CONTAINER AJAX REPORT KELENGKAPAN ================= -->
    <div id="loadReportKelengkapan" class="transition-opacity duration-200">
        <!-- Skeleton Loading Card -->
        <div class="bg-white border border-slate-200/80 rounded-xl p-10 text-center shadow-2xs">
            <div class="w-10 h-10 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
            <h3 class="text-sm font-bold text-slate-800">Menghitung Kesiapan 4 Pilar Data...</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Memvalidasi kurikulum, jadwal pelajaran, kelengkapan berkas santri &amp; ploting rombel per jenjang.</p>
        </div>
    </div>

    <!-- ================= 4. MODAL DRILL-DOWN REPORT (STATIC BACKDROP) ================= -->
    <div class="modal fade" id="modalDetailReport" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border border-slate-200/80 shadow-2xl rounded-xl bg-white overflow-hidden" id="modalDetailReportContent">
                <div class="p-8 text-center bg-white">
                    <div class="w-9 h-9 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <p class="text-xs font-bold text-slate-700">Memuat Detail Data...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 5. MODAL EDIT SISWA IN-PLACE ================= -->
    <x-modal-form id="modalEditSiswa" size="modal-lg" show="loadmodaleditsiswa" title="Edit Data Siswa" icon="ti ti-user-edit" />
    <x-modal-form id="modalSekolah" size="" show="loadmodal" title="" icon="ti ti-school" />

</div>
@endsection

@push('myscript')
<script>
    $(function() {
        // Realtime Clock & Date Update
        function updateDateTime() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            const dayName = days[now.getDay()];
            const day = String(now.getDate()).padStart(2, '0');
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();

            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            $('#currentDate').text(`${dayName}, ${day} ${monthName} ${year}`);
            $('#currentTime').text(`${hours}:${minutes}:${seconds}`);
        }

        updateDateTime();
        setInterval(updateDateTime, 1000);

        // AJAX REPORT KELENGKAPAN 4 PILAR DATA
        function getReportKelengkapan() {
            let kode_ta = $('#filter_kode_ta').val();
            let kode_unit = $('#filter_kode_unit').val();
            let $refreshIcon = $('#refreshIcon');

            $refreshIcon.addClass('animate-spin');

            $("#loadReportKelengkapan").html(`
                <div class="bg-white border border-slate-200/80 rounded-xl p-10 text-center shadow-2xs">
                    <div class="w-10 h-10 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <h3 class="text-sm font-bold text-slate-800">Menghitung Kesiapan 4 Pilar Data...</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                        Tahun Ajaran: <span class="font-bold text-slate-700">${$('#filter_kode_ta option:selected').text().trim()}</span>
                    </p>
                </div>
            `);

            $.ajax({
                method: "POST",
                url: "{{ route('dashboard.getReportKelengkapan') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_ta: kode_ta,
                    kode_unit: kode_unit
                },
                cache: false,
                success: function(response) {
                    $refreshIcon.removeClass('animate-spin');
                    $('#loadReportKelengkapan').html(response);
                },
                error: function() {
                    $refreshIcon.removeClass('animate-spin');
                    $('#loadReportKelengkapan').html(`
                        <div class="rounded-lg border border-rose-200 bg-rose-50/80 px-3 py-2.5 text-xs text-rose-700 flex items-start gap-2.5">
                            <i class="ti ti-alert-circle text-base shrink-0 mt-0.5"></i>
                            <div>
                                <strong>Gagal memuat rekap kelengkapan data.</strong> Silakan klik Segarkan Data atau periksa koneksi.
                            </div>
                        </div>
                    `);
                }
            });
        }

        $('#filter_kode_ta, #filter_kode_unit').on('change', function() {
            getReportKelengkapan();
        });

        $('#btnRefreshReport').on('click', function() {
            getReportKelengkapan();
        });

        // Initial Load
        getReportKelengkapan();

        // DRILL-DOWN MODALS HANDLER
        // 1. Santri Belum Lengkap
        $(document).on('click', '.btn-view-santri-belum-lengkap', function() {
            let kode_unit = $(this).data('kode-unit');
            let kode_ta = $('#filter_kode_ta').val();

            $('#modalDetailReportContent').html(`
                <div class="p-8 text-center bg-white">
                    <div class="w-9 h-9 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <div class="text-xs font-bold text-slate-800">Memuat Data Santri Belum Lengkap...</div>
                </div>
            `);
            $('#modalDetailReport').modal('show');

            $.ajax({
                method: "POST",
                url: "{{ route('dashboard.getDetailSantriBelumLengkap') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_unit: kode_unit,
                    kode_ta: kode_ta
                },
                success: function(html) {
                    $('#modalDetailReportContent').html(html);
                },
                error: function() {
                    $('#modalDetailReportContent').html(`
                        <div class="p-6 text-center text-rose-600 text-xs">
                            <i class="ti ti-alert-circle text-3xl block mb-2 mx-auto"></i>
                            Gagal mengambil detail data santri.
                        </div>
                    `);
                }
            });
        });

        // 2. Santri Belum Ploting Kelas
        $(document).on('click', '.btn-view-santri-belum-plot', function() {
            let kode_unit = $(this).data('kode-unit');
            let kode_ta = $('#filter_kode_ta').val();

            $('#modalDetailReportContent').html(`
                <div class="p-8 text-center bg-white">
                    <div class="w-9 h-9 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <div class="text-xs font-bold text-slate-800">Memuat Data Santri Belum Masuk Rombel...</div>
                </div>
            `);
            $('#modalDetailReport').modal('show');

            $.ajax({
                method: "POST",
                url: "{{ route('dashboard.getDetailSantriBelumPlot') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_unit: kode_unit,
                    kode_ta: kode_ta
                },
                success: function(html) {
                    $('#modalDetailReportContent').html(html);
                },
                error: function() {
                    $('#modalDetailReportContent').html(`
                        <div class="p-6 text-center text-rose-600 text-xs">
                            <i class="ti ti-alert-circle text-3xl block mb-2 mx-auto"></i>
                            Gagal mengambil detail data santri.
                        </div>
                    `);
                }
            });
        });

        // 3. Detail Jadwal Per Kelas
        $(document).on('click', '.btn-view-jadwal', function() {
            let kode_unit = $(this).data('kode-unit');
            let kode_ta = $('#filter_kode_ta').val();

            $('#modalDetailReportContent').html(`
                <div class="p-8 text-center bg-white">
                    <div class="w-9 h-9 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <div class="text-xs font-bold text-slate-800">Memuat Data Jadwal Kelas...</div>
                </div>
            `);
            $('#modalDetailReport').modal('show');

            $.ajax({
                method: "POST",
                url: "{{ route('dashboard.getDetailJadwalKelas') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_unit: kode_unit,
                    kode_ta: kode_ta
                },
                success: function(html) {
                    $('#modalDetailReportContent').html(html);
                },
                error: function() {
                    $('#modalDetailReportContent').html(`
                        <div class="p-6 text-center text-rose-600 text-xs">
                            <i class="ti ti-alert-circle text-3xl block mb-2 mx-auto"></i>
                            Gagal mengambil detail jadwal kelas.
                        </div>
                    `);
                }
            });
        });

        // 4. Modal Edit Santri In-Place
        $(document).on('click', '.btn-edit-siswa-modal', function(e) {
            e.preventDefault();
            let no_pendaftaran = $(this).data('no-pendaftaran');
            $('#modalEditSiswa').modal('show');
            $('#modalEditSiswa').find('.modal-title').text('Edit Pendaftaran & Data Siswa');
            $('#loadmodaleditsiswa').html(`
                <div class="p-8 text-center">
                    <div class="w-9 h-9 border-3 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <div class="text-xs font-semibold text-slate-500">Memuat Formulir Pendaftaran Siswa...</div>
                </div>
            `);
            $('#loadmodaleditsiswa').load(`/pendaftaran/${no_pendaftaran}/edit`);
        });
    });
</script>
@endpush
