@extends('layouts.app')
@section('titlepage', 'Program Kerja')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-notebook text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Program Kerja</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen rencana dan target capaian program kerja tahun ajaran
                <span class="inline-flex items-center gap-1 font-bold px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200/80 tabular-nums" style="color: {{ $themeColor1 }};">
                    <i class="ti ti-calendar text-xs"></i>
                    {{ $ta_aktif->tahun_ajaran ?? 'Aktif' }}
                </span>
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
                <span class="font-bold text-slate-700">Program Kerja</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('agendakegiatan.create')
                    <button type="button"
                            id="btncreateProgramKerja"
                            style="background-color: {{ $themeColor1 }};"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Program Kerja</span>
                    </button>
                @endcan

                @if(auth()->check() && auth()->user()->hasRole('super admin'))
                    <form method="POST" action="{{ route('programkerja.reset') }}" class="inline-flex m-0 p-0" id="formResetProgramKerja">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 h-[34px] px-3 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg text-xs border border-rose-200 transition active:scale-95 cursor-pointer btn-reset-confirm"
                                title="Reset semua data program kerja">
                            <i class="ti ti-rotate text-sm"></i>
                            <span>Reset</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('programkerja.index') }}" method="GET" id="myForm" class="w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 {{ $user->hasRole(['super admin', 'pimpinan pesantren', 'sekretaris']) ? 'lg:grid-cols-6' : 'lg:grid-cols-3' }} gap-2 w-full items-center">

            @if ($user->hasRole(['super admin', 'pimpinan pesantren', 'sekretaris']))
                <!-- Unit Filter -->
                <div class="relative">
                    <i class="ti ti-building absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                    <select name="kode_unit" id="kode_unit" class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                        <option value="">Semua Unit</option>
                        @foreach ($unit as $u)
                            <option value="{{ $u->kode_unit }}" {{ request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                                {{ strtoupper($u->nama_unit) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <!-- Departemen Filter -->
                <div class="relative">
                    <i class="ti ti-sitemap absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                    <select name="kode_dept" id="kode_dept" class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                        <option value="">Semua Departemen</option>
                        @if (!empty(request('kode_unit')))
                            @foreach ($departemen as $d)
                                <option value="{{ $d->kode_dept }}" {{ request('kode_dept') == $d->kode_dept ? 'selected' : '' }}>
                                    {{ strtoupper($d->nama_dept) }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <!-- Jabatan Filter -->
                <div class="relative">
                    <i class="ti ti-briefcase absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                    <select name="kode_jabatan" id="kode_jabatan" class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                        <option value="">Semua Jabatan</option>
                        @if (!empty(request('kode_unit')) && !empty(request('kode_dept')))
                            @foreach ($jabatan as $j)
                                <option value="{{ $j->kode_jabatan }}" {{ request('kode_jabatan') == $j->kode_jabatan ? 'selected' : '' }}>
                                    {{ strtoupper($j->nama_jabatan) }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            @endif

            <!-- Tahun Ajaran Filter -->
            <div class="relative">
                <i class="ti ti-calendar-event absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <select name="kode_ta" id="kode_ta" class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                    @foreach ($tahunajaran as $d)
                        <option value="{{ $d->kode_ta }}" {{ (request('kode_ta') == $d->kode_ta || ($ta_aktif && $ta_aktif->kode_ta == $d->kode_ta && !request()->has('kode_ta'))) ? 'selected' : '' }}>
                            TA {{ $d->tahun_ajaran }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>

            <!-- Search Input -->
            <div class="relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                <input type="text"
                       name="programkerja_search"
                       value="{{ request('programkerja_search') }}"
                       placeholder="Cari program kerja..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-medium shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition placeholder-slate-400">
            </div>

            <!-- Action Buttons (Cari, Cetak, Reset) -->
            <div class="flex items-center gap-1.5">
                <button type="submit"
                        name="cari"
                        value="1"
                        style="background-color: {{ $themeColor1 }};"
                        class="flex-1 h-[38px] px-4 text-white font-semibold text-xs rounded-lg shadow-2xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                        title="Terapkan Filter">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                <button type="button"
                        id="cetakButton"
                        class="h-[38px] w-[38px] bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold rounded-lg text-xs shadow-2xs transition inline-flex items-center justify-center cursor-pointer active:scale-95 shrink-0"
                        title="Cetak Laporan Program Kerja">
                    <i class="ti ti-printer text-sm"></i>
                </button>
                @if(request('kode_unit') || request('kode_dept') || request('kode_jabatan') || request('programkerja_search') || (request('kode_ta') && request('kode_ta') != ($ta_aktif->kode_ta ?? '')))
                    <a href="{{ route('programkerja.index') }}"
                       class="h-[38px] w-[38px] bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0 shadow-2xs"
                       title="Reset Filter">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 3. DATA TABLE CONTAINER ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <!-- Table Header Bar -->
        <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
             style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                    <i class="ti ti-list"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Agenda & Target Program Kerja</h3>
            </div>
            <div class="text-[11px] font-semibold text-white/85 tabular-nums">
                Total: <span class="font-bold text-white">{{ count($programkerja) }}</span> Program Terdaftar
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                       style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-12 text-center text-white/85 whitespace-nowrap">No.</th>
                        <th class="py-2 px-3 text-white/85 min-w-[240px]">Program Kerja</th>
                        <th class="py-2 px-3 text-white/85 min-w-[280px]">Target Pencapaian</th>
                        <th class="py-2 px-3 text-center text-white/85 whitespace-nowrap">Unit Kerja</th>
                        <th class="py-2 px-3 text-center text-white/85 whitespace-nowrap">Departemen</th>
                        <th class="py-2 px-3 text-center text-white/85 whitespace-nowrap">Jabatan</th>
                        <th class="py-2 px-3 text-center w-24 text-white/85 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                    @forelse ($programkerja as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center whitespace-nowrap text-slate-400 font-semibold text-[11px] tabular-nums">
                                {{ $loop->iteration }}
                            </td>
                            <td class="py-1.5 px-3">
                                <div class="font-bold text-slate-900 leading-snug">
                                    {{ $d->program_kerja }}
                                </div>
                                @if(!empty($d->keterangan))
                                    <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1 font-normal">
                                        <i class="ti ti-info-circle text-xs shrink-0"></i>
                                        <span>{{ removeHtmltag($d->keterangan) }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 leading-snug text-slate-800 font-medium whitespace-pre-line">
                                <div class="bg-slate-50/80 p-2 rounded-lg border border-slate-100 text-xs">
                                    {!! $d->target_pencapaian !!}
                                </div>
                            </td>
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $d->nama_unit ?? 'UMUM' }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                                    {{ $d->kode_dept }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $d->nama_jabatan }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    @can('programkerja.edit')
                                        <button type="button"
                                                class="btnEdit inline-flex items-center justify-center w-[26px] h-[26px] rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 transition active:scale-95 cursor-pointer"
                                                id="{{ Crypt::encrypt($d->kode_program_kerja) }}"
                                                title="Edit Program Kerja">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('agendakegiatan.delete')
                                        <form method="POST"
                                              action="{{ route('programkerja.delete', Crypt::encrypt($d->kode_program_kerja)) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="delete-confirm inline-flex items-center justify-center w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 transition active:scale-95 cursor-pointer"
                                                    data-nama="{{ $d->program_kerja }}"
                                                    title="Hapus Program Kerja">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center bg-white">
                                <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-xl mb-2 border border-slate-200">
                                        <i class="ti ti-notebook-off"></i>
                                    </div>
                                    @if ($user->hasRole(['super admin', 'pimpinan pesantren', 'sekretaris']) && empty(request('kode_dept')))
                                        <h4 class="text-xs font-bold text-slate-800 mb-0.5">Pilih Departemen Terlebih Dahulu</h4>
                                        <p class="text-[11px] text-slate-400 text-center leading-relaxed">
                                            Silakan pilih departemen pada filter toolbar di atas untuk memuat daftar program kerja.
                                        </p>
                                    @else
                                        <h4 class="text-xs font-bold text-slate-800 mb-0.5">Belum Ada Data Program Kerja</h4>
                                        <p class="text-[11px] text-slate-400 text-center leading-relaxed mb-2.5">
                                            Tidak ada program kerja yang sesuai dengan kriteria filter yang dipilih.
                                        </p>
                                        @can('agendakegiatan.create')
                                            <button type="button"
                                                    style="background-color: {{ $themeColor1 }};"
                                                    class="btncreateProgramKerjaDirect inline-flex items-center gap-1 h-[32px] px-3 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                                                <i class="ti ti-plus text-xs"></i>
                                                <span>Tambah Program Kerja</span>
                                            </button>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Container -->
<x-modal-form id="mdlProgramkerja" size="modal-lg" show="loadProgramkerja" title="" icon="ti ti-notebook" />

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

        // Print Button
        $('#cetakButton').on('click', function(e) {
            e.preventDefault();
            const form = document.getElementById('myForm');
            const formData = new FormData(form);
            const url = "{{ URL::current() }}";
            const printUrl = url + '?' + new URLSearchParams(formData).toString() + '&cetak=1';
            window.open(printUrl, '_blank');
        });

        // Filter Options Cascade
        function updateFilterOptions() {
            let kode_unit = $('#kode_unit').val();
            let kode_dept = $('#kode_dept').val();
            let kode_ta = $('#kode_ta').val();

            if (kode_unit === "" || kode_unit === null) {
                $('#kode_dept').html('<option value="">Semua Departemen</option>');
                $('#kode_jabatan').html('<option value="">Semua Jabatan</option>');
                return;
            }

            if (kode_dept === "" || kode_dept === null) {
                $('#kode_jabatan').html('<option value="">Semua Jabatan</option>');
            }

            $.ajax({
                url: "{{ route('programkerja.get-filter-options') }}",
                type: "GET",
                data: {
                    kode_unit: kode_unit,
                    kode_dept: kode_dept,
                    kode_ta: kode_ta
                },
                success: function(response) {
                    let currentDept = $('#kode_dept').val();
                    $('#kode_dept').html('<option value="">Semua Departemen</option>');
                    response.departments.forEach(function(d) {
                        let selected = d.kode_dept === currentDept ? 'selected' : '';
                        $('#kode_dept').append(`<option value="${d.kode_dept}" ${selected}>${d.nama_dept.toUpperCase()}</option>`);
                    });

                    let currentJabatan = $('#kode_jabatan').val();
                    $('#kode_jabatan').html('<option value="">Semua Jabatan</option>');
                    if (kode_dept !== "" && kode_dept !== null) {
                        response.jabatans.forEach(function(j) {
                            let selected = j.kode_jabatan === currentJabatan ? 'selected' : '';
                            $('#kode_jabatan').append(`<option value="${j.kode_jabatan}" ${selected}>${j.nama_jabatan.toUpperCase()}</option>`);
                        });
                    }
                }
            });
        }

        $('#kode_unit').on('change', function() {
            $('#kode_dept').val('');
            $('#kode_jabatan').val('');
            updateFilterOptions();
        });

        $('#kode_dept').on('change', function() {
            $('#kode_jabatan').val('');
            updateFilterOptions();
        });

        $('#kode_ta').on('change', function() {
            updateFilterOptions();
        });

        // Create Modal Trigger
        $(document).on("click", "#btncreateProgramKerja, .btncreateProgramKerjaDirect", function(e) {
            e.preventDefault();
            $('#mdlProgramkerja').modal("show");
            $("#mdlProgramkerja").find(".modal-title").text("Tambah Program Kerja {{ $ta_aktif->tahun_ajaran ?? '' }}");
            $("#loadProgramkerja").html(loadingSpinner);
            $("#loadProgramkerja").load('/programkerja/create');
        });

        // Edit Modal Trigger
        $(document).on("click", ".btnEdit", function(e) {
            e.preventDefault();
            var id = $(this).attr("id");
            $('#mdlProgramkerja').modal("show");
            $("#mdlProgramkerja").find(".modal-title").text("Edit Program Kerja");
            $("#loadProgramkerja").html(loadingSpinner);
            $("#loadProgramkerja").load('/programkerja/' + id + '/edit');
        });

        // Delete Single Confirmation (V2)
        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            const nama = $(this).data("nama") || "program kerja ini";
            window.showDeleteConfirm({
                title: 'Hapus Program Kerja?',
                message: 'Data program kerja ini akan dihapus secara permanen.',
                itemName: nama,
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });

        // Reset Confirmation (V2)
        $(document).on('click', '.btn-reset-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            window.showDeleteConfirm({
                title: 'Reset Semua Program Kerja?',
                message: 'Seluruh data program kerja akan dihapus secara permanen dari sistem.',
                itemName: 'Semua Data Program Kerja',
                confirmText: 'Ya, Reset Semua',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
