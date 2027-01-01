@extends('layouts.app')
@section('titlepage', 'Pengajuan Izin Sakit')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-first-aid-kit text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Pengajuan Izin Sakit</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen dan verifikasi surat izin dokter (SID) & ketidakhadiran sakit karyawan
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
                <span class="font-bold text-slate-700">Izin Sakit</span>
            </nav>

            @can('izinsakit.create')
                <button type="button"
                        id="btnCreate"
                        style="background-color: {{ $themeColor1 }};"
                        class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                    <i class="ti ti-plus text-sm"></i>
                    <span>Tambah Pengajuan</span>
                </button>
            @endcan
        </div>
    </div>

    <!-- ================= 2. TAB MENU NAVIGATION ================= -->
    @include('layouts.navigation.nav_pengajuan_absen')

    <!-- ================= 3. EXECUTIVE STATISTICS SUMMARY CARDS ================= -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <!-- Total Izin Sakit -->
        <div class="bg-slate-800 border border-slate-700 rounded-xl p-3.5 text-white shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10px] font-bold text-slate-300 uppercase tracking-wider">Total Izin Sakit</div>
                <div class="text-xl sm:text-2xl font-extrabold text-white tracking-tight tabular-nums mt-0.5">
                    {{ $statTotal ?? $izinsakit->total() }}
                </div>
                <div class="text-[10.5px] text-slate-300 mt-0.5 truncate">Seluruh permohonan sakit</div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center text-base shrink-0 border border-white/20">
                <i class="ti ti-first-aid-kit"></i>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="bg-amber-500 border border-amber-400 rounded-xl p-3.5 text-white shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10px] font-bold text-amber-100 uppercase tracking-wider">Menunggu (Pending)</div>
                <div class="text-xl sm:text-2xl font-extrabold text-white tracking-tight tabular-nums mt-0.5">
                    {{ $statPending ?? 0 }}
                </div>
                <div class="text-[10.5px] text-amber-100 mt-0.5 truncate">Perlu verifikasi SID</div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center text-base shrink-0 border border-white/20">
                <i class="ti ti-hourglass-high"></i>
            </div>
        </div>

        <!-- Disetujui -->
        <div class="rounded-xl p-3.5 text-white shadow-xs flex items-center justify-between gap-3 border border-black/10"
             style="background-color: {{ $themeColor1 }};">
            <div class="min-w-0">
                <div class="text-[10px] font-bold text-white/75 uppercase tracking-wider">Disetujui</div>
                <div class="text-xl sm:text-2xl font-extrabold text-white tracking-tight tabular-nums mt-0.5">
                    {{ $statApproved ?? 0 }}
                </div>
                <div class="text-[10.5px] text-white/75 mt-0.5 truncate">Tercatat di presensi</div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center text-base shrink-0 border border-white/20">
                <i class="ti ti-circle-check"></i>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="bg-rose-600 border border-rose-500 rounded-xl p-3.5 text-white shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10px] font-bold text-rose-100 uppercase tracking-wider">Ditolak</div>
                <div class="text-xl sm:text-2xl font-extrabold text-white tracking-tight tabular-nums mt-0.5">
                    {{ $statRejected ?? 0 }}
                </div>
                <div class="text-[10.5px] text-rose-100 mt-0.5 truncate">Permohonan ditolak</div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center text-base shrink-0 border border-white/20">
                <i class="ti ti-circle-x"></i>
            </div>
        </div>
    </div>

    <!-- ================= 4. FILTER TOOLBAR ================= -->
    <form action="{{ route('izinsakit.index') }}" method="GET" class="w-full">
        <div class="flex flex-col lg:flex-row gap-2 w-full">
            <!-- Dari Tanggal -->
            <div class="w-full lg:w-40 relative">
                <i class="ti ti-calendar absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <input type="text"
                       name="dari"
                       value="{{ Request('dari') }}"
                       readonly
                       placeholder="Dari Tanggal..."
                       class="flatpickr-date w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-semibold tabular-nums placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
            </div>

            <!-- Sampai Tanggal -->
            <div class="w-full lg:w-40 relative">
                <i class="ti ti-calendar absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <input type="text"
                       name="sampai"
                       value="{{ Request('sampai') }}"
                       readonly
                       placeholder="Sampai Tanggal..."
                       class="flatpickr-date w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-semibold tabular-nums placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
            </div>

            <!-- Unit Kerja -->
            <div class="w-full lg:w-44 relative">
                <i class="ti ti-building absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <select name="kode_unit"
                        id="kode_unit"
                        class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                    <option value="">Semua Unit Kerja</option>
                    @foreach ($unit as $u)
                        <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                            {{ strtoupper($u->nama_unit) }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>

            <!-- Status -->
            <div class="w-full lg:w-40 relative">
                <i class="ti ti-flag absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <select name="status"
                        id="status"
                        class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="0" {{ Request('status') === '0' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="1" {{ Request('status') == '1' ? 'selected' : '' }}>Disetujui</option>
                    <option value="2" {{ Request('status') == '2' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>

            <!-- Search -->
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ Request('nama_lengkap') }}"
                       placeholder="Cari Nama Karyawan, NPP, Kode..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full lg:w-auto">
                <button type="submit"
                        style="background-color: {{ $themeColor1 }};"
                        class="w-full lg:w-auto h-[38px] px-4 text-white font-semibold text-xs rounded-lg shadow-2xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer hover:opacity-90 active:scale-95 whitespace-nowrap">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('dari') || Request('sampai') || Request('kode_unit') || (Request('status') !== null && Request('status') !== '') || Request('nama_lengkap'))
                    <a href="{{ route('izinsakit.index') }}"
                       class="h-[38px] w-[38px] bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0 shadow-2xs cursor-pointer"
                       title="Reset Pencarian">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 5. FULL-WIDTH DATA CARDS LIST ================= -->
    <div class="space-y-2.5">
        <!-- List Header Bar -->
        <div class="px-4 py-2.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white shadow-xs"
             style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                    <i class="ti ti-layout-list"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Pengajuan Izin Sakit</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                    {{ $izinsakit->total() }} total data
                </span>
            </div>

            <div class="text-[11px] text-white/85 font-medium tabular-nums">
                Halaman <strong class="text-white">{{ $izinsakit->currentPage() }}</strong> dari <strong class="text-white">{{ $izinsakit->lastPage() }}</strong>
            </div>
        </div>

        @forelse ($izinsakit as $d)
            @php
                $lama = hitungHari($d->dari, $d->sampai);
                $statusConfig = [
                    '0' => [
                        'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'dot' => 'bg-amber-500',
                        'label' => 'Menunggu Persetujuan',
                        'icon' => 'ti-hourglass-high'
                    ],
                    '1' => [
                        'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'dot' => 'bg-emerald-500',
                        'label' => 'Disetujui',
                        'icon' => 'ti-circle-check'
                    ],
                    '2' => [
                        'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
                        'dot' => 'bg-rose-500',
                        'label' => 'Ditolak',
                        'icon' => 'ti-circle-x'
                    ],
                ];
                $status = $statusConfig[$d->status] ?? $statusConfig['0'];
            @endphp

            <div class="w-full bg-white border border-slate-200/90 hover:border-slate-300 rounded-xl p-3.5 sm:p-4 shadow-2xs transition-all duration-150 flex flex-col gap-3">
                <!-- Card Header -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-2.5 border-b border-slate-100 pb-2.5">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 border border-slate-200/80 flex items-center justify-center font-bold text-sm shrink-0">
                            {{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 mb-0.5">
                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 truncate">
                                    {{ $d->nama_lengkap }}
                                </h4>
                                <span class="font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded text-[10.5px] border border-slate-200 tabular-nums">
                                    {{ $d->kode_izin_sakit }}
                                </span>
                                @if (!empty($d->doc_sid) && Storage::disk('public')->exists('/uploads/sid/' . $d->doc_sid))
                                    <a href="{{ getSid($d->doc_sid) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 transition"
                                       title="Lihat Surat Izin Dokter">
                                        <i class="ti ti-paperclip text-xs"></i>
                                        <span>Surat Dokter (SID)</span>
                                    </a>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500">
                                <span class="font-semibold text-slate-700 tabular-nums">{{ $d->npp }}</span>
                                <span>&bull;</span>
                                <span>{{ $d->nama_jabatan ?: '-' }}</span>
                                <span>&bull;</span>
                                <span class="font-semibold" style="color: {{ $themeColor1 }};">{{ $d->nama_unit ?: '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between md:justify-end gap-2 shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $status['badge'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
                            <i class="ti {{ $status['icon'] }}"></i>
                            <span>{{ $status['label'] }}</span>
                        </span>

                        <div class="flex items-center gap-1">
                            @can('izinsakit.approve')
                                @if ($d->status == 0)
                                    <button type="button"
                                            style="background-color: {{ $themeColor1 }};"
                                            class="btnApprove inline-flex items-center gap-1 h-[30px] px-2.5 rounded-lg text-white font-bold text-xs transition hover:opacity-90 active:scale-95 cursor-pointer shadow-2xs"
                                            kode_izin="{{ Crypt::encrypt($d->kode_izin_sakit) }}"
                                            title="Verifikasi & Persetujuan">
                                        <i class="ti ti-check text-xs"></i>
                                        <span>Proses</span>
                                    </button>
                                @elseif($d->status == 1)
                                    <form method="POST"
                                          action="{{ route('izinsakit.cancelapprove', Crypt::encrypt($d->kode_izin_sakit)) }}"
                                          class="inline-flex m-0 p-0 formCancelApprove">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btnCancelApprove inline-flex items-center gap-1 h-[30px] px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 font-bold text-xs transition active:scale-95 cursor-pointer"
                                                data-kode="{{ $d->kode_izin_sakit }}"
                                                title="Batalkan Persetujuan">
                                            <i class="ti ti-rotate-clockwise text-xs"></i>
                                            <span>Batalkan</span>
                                        </button>
                                    </form>
                                @endif
                            @endcan

                            <button type="button"
                                    class="btnShow inline-flex items-center justify-center w-[30px] h-[30px] rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 transition active:scale-95 cursor-pointer"
                                    kode_izin="{{ Crypt::encrypt($d->kode_izin_sakit) }}"
                                    title="Lihat Detail Permohonan">
                                <i class="ti ti-file-text text-xs"></i>
                            </button>

                            @can('izinsakit.edit')
                                @if ($d->status == 0)
                                    <button type="button"
                                            class="btnEdit inline-flex items-center justify-center w-[30px] h-[30px] rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/80 transition active:scale-95 cursor-pointer"
                                            kode_izin="{{ Crypt::encrypt($d->kode_izin_sakit) }}"
                                            title="Edit Pengajuan">
                                        <i class="ti ti-edit text-xs"></i>
                                    </button>
                                @endif
                            @endcan

                            @can('izinsakit.delete')
                                @if ($d->status == 0)
                                    <form method="POST"
                                          action="{{ route('izinsakit.delete', Crypt::encrypt($d->kode_izin_sakit)) }}"
                                          class="inline-flex m-0 p-0 formDeleteIzin">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btnDeleteIzin inline-flex items-center justify-center w-[30px] h-[30px] rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 transition active:scale-95 cursor-pointer"
                                                data-nama="{{ $d->nama_lengkap }}"
                                                data-kode="{{ $d->kode_izin_sakit }}"
                                                title="Hapus Permohonan">
                                            <i class="ti ti-trash text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                    <div class="md:col-span-4 lg:col-span-3 space-y-1.5 text-xs">
                        <div class="flex items-center gap-1.5 text-slate-500">
                            <i class="ti ti-calendar text-slate-400"></i>
                            <span class="text-slate-400">Pengajuan:</span>
                            <span class="font-semibold text-slate-700 tabular-nums">{{ DateToIndo($d->tanggal) }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <div class="text-slate-400 flex items-center gap-1.5">
                                <i class="ti ti-calendar-event" style="color: {{ $themeColor1 }};"></i>
                                <span>Periode Sakit:</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 tabular-nums">
                                <span class="font-bold text-slate-800">{{ DateToIndo($d->dari) }}</span>
                                <span class="text-slate-400 text-[10.5px]">s/d</span>
                                <span class="font-bold text-slate-800">{{ DateToIndo($d->sampai) }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $lama }} Hari
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-8 lg:col-span-9">
                        <div class="bg-slate-50/80 border border-slate-200/80 rounded-lg p-2.5 text-xs">
                            <div class="flex items-center gap-1 text-slate-400 font-semibold text-[11px] mb-0.5">
                                <i class="ti ti-notes" style="color: {{ $themeColor1 }};"></i>
                                <span>Diagnosa / Keterangan Sakit:</span>
                            </div>
                            <p class="text-slate-700 font-medium leading-relaxed whitespace-pre-line mb-0">
                                {{ $d->keterangan }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/90 rounded-xl p-10 text-center shadow-xs">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-2.5 border border-slate-200">
                    <i class="ti ti-first-aid-kit-off"></i>
                </div>
                <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-1">Belum Ada Pengajuan Izin Sakit</h4>
                <p class="text-xs text-slate-400 max-w-sm mx-auto leading-relaxed">
                    Data pengajuan izin sakit karyawan untuk kriteria pencarian ini belum ditemukan.
                </p>
            </div>
        @endforelse

        @if ($izinsakit->hasPages() || $izinsakit->total() > 0)
            <div class="bg-white border border-slate-200/90 rounded-xl px-4 py-2.5 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                <div class="text-slate-500 font-medium tabular-nums">
                    Menampilkan <span class="font-bold text-slate-800">{{ $izinsakit->firstItem() ?? 0 }}</span> - <span class="font-bold text-slate-800">{{ $izinsakit->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $izinsakit->total() }}</span> data
                </div>
                <div>
                    {{ $izinsakit->links('vendor.pagination.custom-tailwind') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- Modal Container -->
<x-modal-form id="modal" size="" show="loadmodal" title="" icon="ti ti-first-aid-kit" />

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

        $("#btnCreate").click(function(e) {
            e.preventDefault();
            $("#modal").modal("show");
            $("#modal").find(".modal-title").text("Tambah Pengajuan Izin Sakit");
            $("#loadmodal").html(loadingSpinner);
            $("#loadmodal").load("/izinsakit/create");
        });

        $(document).on("click", ".btnApprove", function(e) {
            e.preventDefault();
            const kode_izin = $(this).attr("kode_izin");
            $("#modal").modal("show");
            $("#modal").find(".modal-title").text("Verifikasi & Persetujuan Izin Sakit");
            $("#loadmodal").html(loadingSpinner);
            $("#loadmodal").load(`/izinsakit/${kode_izin}/approve`);
        });

        $(document).on("click", ".btnShow", function(e) {
            e.preventDefault();
            const kode_izin = $(this).attr("kode_izin");
            $("#modal").modal("show");
            $("#modal").find(".modal-title").text("Detail Pengajuan Izin Sakit");
            $("#loadmodal").html(loadingSpinner);
            $("#loadmodal").load(`/izinsakit/${kode_izin}/show`);
        });

        $(document).on("click", ".btnEdit", function(e) {
            e.preventDefault();
            const kode_izin = $(this).attr("kode_izin");
            $("#modal").modal("show");
            $("#modal").find(".modal-title").text("Edit Pengajuan Izin Sakit");
            $("#loadmodal").html(loadingSpinner);
            $("#loadmodal").load(`/izinsakit/${kode_izin}/edit`);
        });

        // Batalkan Persetujuan Confirmation (V2)
        $(document).on("click", ".btnCancelApprove", function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            const kode = $(this).data("kode") || "";
            window.showDeleteConfirm({
                title: "Batalkan Persetujuan?",
                message: "Status izin sakit akan dikembalikan ke pending dan presensi terkait akan dibatalkan.",
                itemName: kode ? `Kode Izin: ${kode}` : "Persetujuan Izin Sakit",
                confirmText: "Ya, Batalkan",
                onConfirm: () => form.get(0).submit()
            });
        });

        // Hapus Pengajuan Confirmation (V2)
        $(document).on("click", ".btnDeleteIzin", function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            const nama = $(this).data("nama") || "karyawan ini";
            const kode = $(this).data("kode") || "";
            window.showDeleteConfirm({
                title: "Hapus Pengajuan Izin Sakit?",
                message: "Data pengajuan izin sakit ini akan dihapus secara permanen.",
                itemName: nama,
                itemSub: kode ? `Kode Izin: ${kode}` : "",
                confirmText: "Ya, Hapus",
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
