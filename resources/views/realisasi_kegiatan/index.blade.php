@extends('layouts.app')
@section('titlepage', 'Realisasi Kegiatan')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-activity text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Realisasi Kegiatan</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Monitoring dan pencatatan laporan realisasi kegiatan seluruh departemen pesantren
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
                <span class="font-bold text-slate-700">Realisasi Kegiatan</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('realkegiatan.create')
                    <button type="button"
                            id="btncreateRealisasiKegiatan"
                            style="background-color: {{ $themeColor1 }};"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Realisasi</span>
                    </button>
                @endcan

                @if(auth()->check() && auth()->user()->hasRole('super admin'))
                    <form method="POST" action="{{ route('realisasikegiatan.reset') }}" class="inline-flex m-0 p-0" id="formResetRealisasi">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 h-[34px] px-3 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg text-xs border border-rose-200 transition active:scale-95 cursor-pointer btn-reset-confirm"
                                title="Reset semua data realisasi kegiatan">
                            <i class="ti ti-rotate text-sm"></i>
                            <span>Reset</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('realisasikegiatan.index') }}" method="GET" id="myForm" class="w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 {{ $user->hasRole(['super admin', 'pimpinan pesantren', 'sekretaris']) ? 'lg:grid-cols-6' : 'lg:grid-cols-3' }} gap-2 w-full items-center">

            <!-- Dari Tanggal -->
            <div class="relative">
                <i class="ti ti-calendar absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <input type="text"
                       name="dari"
                       id="dari"
                       value="{{ request('dari') }}"
                       readonly
                       placeholder="Dari Tanggal"
                       class="flatpickr-date w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-semibold tabular-nums shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition placeholder-slate-400 cursor-pointer">
            </div>

            <!-- Sampai Tanggal -->
            <div class="relative">
                <i class="ti ti-calendar-due absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                <input type="text"
                       name="sampai"
                       id="sampai"
                       value="{{ request('sampai') }}"
                       readonly
                       placeholder="Sampai Tanggal"
                       class="flatpickr-date w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-semibold tabular-nums shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition placeholder-slate-400 cursor-pointer">
            </div>

            @if ($user->hasRole(['super admin', 'pimpinan pesantren', 'sekretaris']))
                <!-- Departemen Filter -->
                <div class="relative">
                    <i class="ti ti-sitemap absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                    <select name="kode_dept" id="kode_dept" class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                        <option value="">Semua Departemen</option>
                        @foreach ($departemen as $d)
                            <option value="{{ $d->kode_dept }}" {{ request('kode_dept') == $d->kode_dept ? 'selected' : '' }}>
                                {{ strtoupper($d->nama_dept) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <!-- Jabatan Filter -->
                <div class="relative">
                    <i class="ti ti-briefcase absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-10"></i>
                    <select name="kode_jabatan" id="kode_jabatan" class="w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition cursor-pointer">
                        <option value="">Semua Jabatan</option>
                        @foreach ($jabatan as $j)
                            <option value="{{ $j->kode_jabatan }}" {{ request('kode_jabatan') == $j->kode_jabatan ? 'selected' : '' }}>
                                {{ strtoupper($j->nama_jabatan) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="hidden lg:block"></div>
            @endif

            <!-- Action Buttons -->
            <div class="flex items-center gap-1.5">
                <button type="submit"
                        style="background-color: {{ $themeColor1 }};"
                        class="flex-1 h-[38px] px-3 text-white font-semibold text-xs rounded-lg shadow-2xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                        title="Terapkan Filter">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                <button type="submit"
                        name="cetak"
                        value="1"
                        id="cetakButton"
                        class="h-[38px] w-[38px] bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold rounded-lg text-xs shadow-2xs transition inline-flex items-center justify-center cursor-pointer active:scale-95 shrink-0"
                        title="Cetak Laporan">
                    <i class="ti ti-printer text-sm"></i>
                </button>
                <button type="submit"
                        name="cetak_pdf"
                        value="1"
                        id="cetakPdfButton"
                        class="h-[38px] w-[38px] bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 font-bold rounded-lg text-xs shadow-2xs transition inline-flex items-center justify-center cursor-pointer active:scale-95 shrink-0"
                        title="Cetak PDF">
                    <i class="ti ti-file-text text-sm"></i>
                </button>
                @if(request('dari') || request('sampai') || request('kode_dept') || request('kode_jabatan'))
                    <a href="{{ route('realisasikegiatan.index') }}"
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
        <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
             style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                    <i class="ti ti-activity"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Realisasi Kegiatan Pesantren</h3>
            </div>
            <div class="text-[11px] font-semibold text-white/85 tabular-nums">
                Total: <span class="font-bold text-white">{{ $realisasikegiatan->total() }}</span> Realisasi Terdaftar
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                       style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-12 text-center text-white/85 whitespace-nowrap">No.</th>
                        <th class="py-2 px-3 text-white/85 w-32 whitespace-nowrap">Tanggal</th>
                        <th class="py-2 px-3 text-white/85 min-w-[180px]">Realisasi Kegiatan</th>
                        <th class="py-2 px-3 text-white/85 min-w-[240px]">Uraian & Capaian</th>
                        <th class="py-2 px-3 text-white/85 min-w-[200px]">Terkait Jobdesk & Progker</th>
                        <th class="py-2 px-3 text-center text-white/85 whitespace-nowrap">Departemen</th>
                        <th class="py-2 px-3 text-white/85 whitespace-nowrap">Oleh</th>
                        <th class="py-2 px-3 text-center w-24 text-white/85 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                    @forelse ($realisasikegiatan as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center whitespace-nowrap text-slate-400 font-semibold text-[11px] tabular-nums">
                                {{ $loop->iteration + ($realisasikegiatan->currentPage() - 1) * $realisasikegiatan->perPage() }}
                            </td>
                            <td class="py-1.5 px-3 whitespace-nowrap tabular-nums">
                                <div class="font-bold text-slate-800 flex items-center gap-1.5">
                                    <i class="ti ti-calendar text-xs" style="color: {{ $themeColor1 }};"></i>
                                    <span>{{ date('d-m-Y', strtotime($d->tanggal)) }}</span>
                                </div>
                                <div class="text-[10.5px] text-slate-400 mt-0.5 flex items-center gap-1 font-normal">
                                    <i class="ti ti-clock text-xs shrink-0"></i>
                                    <span>{{ date('H:i', strtotime($d->created_at)) }} WIB</span>
                                </div>
                            </td>
                            <td class="py-1.5 px-3">
                                <div class="font-bold text-slate-900 leading-snug">
                                    {{ removeHtmltag($d->nama_kegiatan) }}
                                </div>
                                @if(!empty($d->foto))
                                    <div class="mt-1">
                                        <a href="{{ url('storage/realisasikegiatan/' . $d->kode_dept . '/' . $d->foto) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold hover:underline" style="color: {{ $themeColor1 }};">
                                            <i class="ti ti-photo text-xs"></i>
                                            <span>Lihat Foto</span>
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 leading-snug text-slate-800 font-medium whitespace-pre-line">
                                <div class="bg-slate-50/80 p-2 rounded-lg border border-slate-100 text-xs">
                                    {{ removeHtmltag($d->uraian_kegiatan) }}
                                </div>
                            </td>
                            <td class="py-1.5 px-3">
                                <div class="space-y-1">
                                    @if(!empty($d->jobdesk))
                                        <div class="flex items-start gap-1 text-[11px] text-slate-600">
                                            <i class="ti ti-list-check text-slate-400 text-xs mt-0.5 shrink-0"></i>
                                            <span class="line-clamp-2">{{ removeHtmltag($d->jobdesk) }}</span>
                                        </div>
                                    @endif
                                    @if(!empty($d->program_kerja))
                                        <div class="flex items-start gap-1 text-[11px] font-semibold" style="color: {{ $themeColor1 }};">
                                            <i class="ti ti-notebook text-xs mt-0.5 shrink-0"></i>
                                            <span class="line-clamp-1">{{ $d->program_kerja }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                                    {{ $d->kode_dept }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 whitespace-nowrap">
                                <div class="font-semibold text-slate-700 text-xs flex items-center gap-1.5">
                                    <i class="ti ti-user text-xs text-slate-400"></i>
                                    <span class="truncate max-w-[120px]" title="{{ $d->name }}">{{ $d->name }}</span>
                                </div>
                            </td>
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    @can('realkegiatan.edit')
                                        <button type="button"
                                                class="btnEdit inline-flex items-center justify-center w-[26px] h-[26px] rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 transition active:scale-95 cursor-pointer"
                                                id="{{ Crypt::encrypt($d->id) }}"
                                                title="Edit Realisasi">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan
                                    @can('realkegiatan.delete')
                                        <form method="POST"
                                              action="{{ route('realisasikegiatan.delete', Crypt::encrypt($d->id)) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="delete-confirm inline-flex items-center justify-center w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 transition active:scale-95 cursor-pointer"
                                                    data-nama="{{ removeHtmltag($d->nama_kegiatan) }}"
                                                    title="Hapus Realisasi">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-4 text-center bg-white">
                                <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-xl mb-2 border border-slate-200">
                                        <i class="ti ti-activity"></i>
                                    </div>
                                    <h4 class="text-xs font-bold text-slate-800 mb-0.5">Belum Ada Realisasi Kegiatan</h4>
                                    <p class="text-[11px] text-slate-400 text-center leading-relaxed mb-2.5">
                                        Tidak ada laporan realisasi kegiatan yang tercatat sesuai kriteria pencarian / filter.
                                    </p>
                                    @can('realkegiatan.create')
                                        <button type="button"
                                                style="background-color: {{ $themeColor1 }};"
                                                class="btncreateRealisasiKegiatanDirect inline-flex items-center gap-1 h-[32px] px-3 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                                            <i class="ti ti-plus text-xs"></i>
                                            <span>Tambah Realisasi Kegiatan</span>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($realisasikegiatan->hasPages() || $realisasikegiatan->total() > 0)
            <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                <div class="text-slate-500 font-medium tabular-nums">
                    Menampilkan <strong class="text-slate-800">{{ $realisasikegiatan->firstItem() ?? 0 }}</strong> - <strong class="text-slate-800">{{ $realisasikegiatan->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ $realisasikegiatan->total() }}</strong> realisasi
                </div>
                <div>
                    {{ $realisasikegiatan->links('vendor.pagination.custom-tailwind') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- Modal Container -->
<x-modal-form id="mdlRealisasiKegiatan" size="modal-lg" show="loadRealisasiKegiatan" title="" icon="ti ti-activity" />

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

        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        $('#kode_dept, #dari, #sampai').on('change', function() {
            $(this).removeClass('border-rose-500 ring-1 ring-rose-500');
        });

        $(document).on("click", "#btncreateRealisasiKegiatan, .btncreateRealisasiKegiatanDirect", function(e) {
            e.preventDefault();
            $('#mdlRealisasiKegiatan').modal("show");
            $("#mdlRealisasiKegiatan").find(".modal-title").text("Tambah Realisasi Kegiatan");
            $("#loadRealisasiKegiatan").html(loadingSpinner);
            $("#loadRealisasiKegiatan").load('/realisasikegiatan/create');
        });

        $(document).on("click", ".btnEdit", function(e) {
            e.preventDefault();
            var id = $(this).attr("id");
            $('#mdlRealisasiKegiatan').modal("show");
            $("#mdlRealisasiKegiatan").find(".modal-title").text("Edit Realisasi Kegiatan");
            $("#loadRealisasiKegiatan").html(loadingSpinner);
            $("#loadRealisasiKegiatan").load('/realisasikegiatan/' + id + '/edit');
        });

        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            const nama = $(this).data("nama") || "realisasi kegiatan ini";
            window.showDeleteConfirm({
                title: 'Hapus Realisasi Kegiatan?',
                message: 'Data realisasi kegiatan ini akan dihapus secara permanen.',
                itemName: nama,
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });

        $(document).on('click', '.btn-reset-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            window.showDeleteConfirm({
                title: 'Reset Semua Realisasi Kegiatan?',
                message: 'Seluruh data realisasi kegiatan akan dihapus secara permanen dari sistem.',
                itemName: 'Semua Data Realisasi Kegiatan',
                confirmText: 'Ya, Reset Semua',
                onConfirm: () => form.get(0).submit()
            });
        });

        $('#cetakButton, #cetakPdfButton').on('click', function(e) {
            const kode_dept = $('#kode_dept').val();
            const dari = $('#dari').val();
            const sampai = $('#sampai').val();

            @if ($user->hasRole('super admin'))
                if (!kode_dept) {
                    e.preventDefault();
                    $('#kode_dept').addClass('border-rose-500 ring-1 ring-rose-500').focus();
                    return false;
                }
            @endif

            if (!dari) {
                e.preventDefault();
                $('#dari').addClass('border-rose-500 ring-1 ring-rose-500').focus();
                return false;
            }
            if (!sampai) {
                e.preventDefault();
                $('#sampai').addClass('border-rose-500 ring-1 ring-rose-500').focus();
                return false;
            }
        });
    });
</script>
@endpush
