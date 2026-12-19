@extends('layouts.app')
@section('titlepage', 'Data Unit')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
    $filteredUnits = $unit->where('kode_unit', '!=', 'U00');
    $totalUnitCount = $filteredUnits->count();
    $activeUnitCount = $filteredUnits->where('status', 1)->count();
@endphp

@section('content')
<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ti ti-building-community text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Unit Pendidikan</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Manajemen data unit sekolah/pesantren, identitas jenjang, dan pengaturan profil unit
            </p>
        </div>

        <!-- Right Side: Breadcrumb & Actions -->
        <div class="flex flex-col md:items-end gap-2">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500 flex items-center gap-1">
                    <i class="ti ti-database text-sm"></i>
                    <span>Master Data</span>
                </span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Unit</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                @can('unit.create')
                    <button type="button" id="btncreateUnit"
                            class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Unit</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. STATISTIC CARDS STRIP (SOLID) ================= -->
    <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
         style="background-color: {{ $themeColor1 }};">
        <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Unit Pendidikan</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ $totalUnitCount }}</span>
                    <span class="text-[10px] text-white/60 block">Unit sekolah & jenjang terdaftar</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-building-community text-4xl"></i>
                </div>
            </div>

            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Unit Ditampilkan (Show)</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ $activeUnitCount }}</span>
                    <span class="text-[10px] text-white/60 block">{{ $totalUnitCount - $activeUnitCount }} unit disembunyikan</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-eye-check text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER TOOLBAR & VIEW SWITCHER ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <form action="{{ route('unit.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-2 w-full">
            <div class="flex-1 min-w-0 w-full relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-search text-sm"></i>
                </div>
                <input type="text"
                       name="nama_unit_search"
                       value="{{ Request('nama_unit_search') }}"
                       placeholder="Cari Nama Unit atau Kode..."
                       class="w-full h-[34px] pl-8 pr-4 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
            </div>

            <div class="flex items-center gap-2 shrink-0 w-full md:w-auto">
                <button type="submit"
                        class="flex-1 md:flex-none h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                        style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('nama_unit_search'))
                    <a href="{{ route('unit.index') }}"
                       class="h-[34px] w-[34px] shrink-0 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 inline-flex items-center justify-center transition active:scale-95"
                       title="Reset Filter">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Info & View Switcher -->
        <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $totalUnitCount }}</strong> data unit pendidikan
            </div>

            <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80">
                <button type="button"
                        @click="viewMode = 'list'"
                        :class="viewMode === 'list' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-700 font-semibold'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] transition cursor-pointer">
                    <i class="ti ti-layout-list text-xs"></i>
                    <span>Kartu</span>
                </button>
                <button type="button"
                        @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-700 font-semibold'"
                        class="flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] transition cursor-pointer">
                    <i class="ti ti-table text-xs"></i>
                    <span>Tabel</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= 4A. COMPACT CARDS VIEW ================= -->
    <div x-show="viewMode === 'list'" class="space-y-2.5">
        @forelse ($filteredUnits as $d)
            <div class="bg-white border border-slate-200/80 hover:border-emerald-300/90 rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Index -->
                    <span class="w-7 h-7 rounded-lg bg-slate-100/90 text-slate-600 font-mono font-bold text-xs flex items-center justify-center shrink-0 tabular-nums">
                        {{ $loop->iteration }}
                    </span>

                    <!-- Logo / Icon -->
                    <div class="w-10 h-10 rounded-xl {{ $d->logo && Storage::disk('public')->exists($d->logo) ? 'bg-slate-50 border-slate-200/80 p-1' : 'bg-emerald-50 border-emerald-200/70' }} border flex items-center justify-center shrink-0 overflow-hidden">
                        @if ($d->logo && Storage::disk('public')->exists($d->logo))
                            <img src="{{ asset('storage/' . $d->logo) }}" alt="Logo {{ $d->nama_unit }}" class="w-full h-full object-contain">
                        @else
                            <i class="ti ti-building-community text-base" style="color: {{ $themeColor1 }};"></i>
                        @endif
                    </div>

                    <!-- 2-Line Info -->
                    <div class="min-w-0 space-y-0.5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <h4 class="text-sm font-bold text-slate-900 truncate">{{ $d->nama_unit }}</h4>
                            @if ($d->status == 1)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    Show
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                    Hide
                                </span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium truncate">
                            Kode: <span class="font-mono font-semibold text-slate-700">{{ $d->kode_unit }}</span>
                            @if($d->keterangan)
                                &bull; {{ $d->keterangan }}
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0">
                    @can('unit.edit')
                        <a href="{{ route('unit.landing-setting', Crypt::encrypt($d->kode_unit)) }}"
                           class="h-8 px-2.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 inline-flex items-center gap-1 text-xs font-bold transition active:scale-95"
                           title="Pengaturan Landing Page">
                            <i class="ti ti-browser-check text-xs"></i>
                            <span>Landing</span>
                        </a>
                        <button type="button"
                                class="editUnit h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center gap-1 text-xs font-bold transition active:scale-95 cursor-pointer"
                                kode_unit="{{ Crypt::encrypt($d->kode_unit) }}"
                                title="Edit Unit">
                            <i class="ti ti-edit text-xs"></i>
                            <span>Edit</span>
                        </button>
                    @endcan

                    @can('unit.delete')
                        <form method="POST" action="{{ route('unit.delete', Crypt::encrypt($d->kode_unit)) }}" class="inline-flex m-0 p-0 deleteform">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="delete-confirm w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                    data-name="{{ $d->nama_unit }}"
                                    data-kode="{{ $d->kode_unit }}"
                                    title="Hapus Unit">
                                <i class="ti ti-trash text-xs"></i>
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="py-12 text-center bg-white rounded-xl border border-slate-200/80 shadow-2xs">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center mx-auto mb-2.5 text-slate-400 text-xl">
                    <i class="ti ti-building-community"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Data Unit</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Silakan klik tombol Tambah Unit untuk menambahkan unit pendidikan baru.
                </p>
            </div>
        @endforelse
    </div>

    <!-- ================= 4B. TABLE VIEW (2-ROW SOLID HEADER) ================= -->
    <div x-show="viewMode === 'table'" x-cloak class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="7" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-building-community text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Unit Pendidikan</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 font-mono tabular-nums">
                                    {{ $totalUnitCount }} data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-10 text-center">No</th>
                        <th class="py-2 px-3 w-24">Kode</th>
                        <th class="py-2 px-3 min-w-[200px]">Nama Unit</th>
                        <th class="py-2 px-3 min-w-[180px]">Keterangan</th>
                        <th class="py-2 px-3 w-16 text-center">Logo</th>
                        <th class="py-2 px-3 w-20 text-center">Status</th>
                        <th class="py-2 px-3 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700 font-medium bg-white">
                    @forelse ($filteredUnits as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono tabular-nums text-slate-500">
                                {{ $loop->iteration }}
                            </td>
                            <td class="py-1.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold font-mono uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->kode_unit }}
                                </span>
                            </td>
                            <td class="py-1.5 px-3 font-bold text-slate-900">
                                {{ $d->nama_unit }}
                            </td>
                            <td class="py-1.5 px-3 text-slate-500 max-w-[260px] truncate">
                                {{ $d->keterangan ?? '-' }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->logo && Storage::disk('public')->exists($d->logo))
                                    <img src="{{ asset('storage/' . $d->logo) }}" alt="Logo {{ $d->nama_unit }}"
                                         class="h-6 w-auto max-w-[36px] object-contain mx-auto rounded bg-slate-50 border border-slate-200 p-0.5">
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($d->status == 1)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Show
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        Hide
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('unit.edit')
                                        <a href="{{ route('unit.landing-setting', Crypt::encrypt($d->kode_unit)) }}"
                                           class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 inline-flex items-center justify-center transition active:scale-95"
                                           title="Pengaturan Landing Page">
                                            <i class="ti ti-browser-check text-xs"></i>
                                        </a>
                                        <button type="button"
                                                class="editUnit w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                kode_unit="{{ Crypt::encrypt($d->kode_unit) }}"
                                                title="Edit Unit">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan

                                    @can('unit.delete')
                                        <form method="POST" action="{{ route('unit.delete', Crypt::encrypt($d->kode_unit)) }}" class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="delete-confirm w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                    data-name="{{ $d->nama_unit }}"
                                                    data-kode="{{ $d->kode_unit }}"
                                                    title="Hapus Unit">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <i class="ti ti-building-community text-2xl block mb-1"></i>
                                <span class="text-xs font-semibold">Belum ada data unit</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<x-modal-form id="mdlcreateUnit" size="modal-md" show="loadcreateUnit" title="Tambah Unit Pendidikan" icon="ti ti-building-community" />
<x-modal-form id="mdleditUnit" size="modal-md" show="loadeditUnit" title="Edit Unit Pendidikan" icon="ti ti-building-community" />
@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-8 text-center bg-white">
                <div class="w-8 h-8 border-3 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-bold text-slate-700">Memuat Formulir Unit...</div>
            </div>
        `;

        $("#btncreateUnit").click(function(e) {
            e.preventDefault();
            $('#mdlcreateUnit').modal("show");
            $("#loadcreateUnit").html(loading);
            $("#loadcreateUnit").load('/unit/create');
        });

        $(document).on('click', '.editUnit', function(e) {
            e.preventDefault();
            var kode_unit = $(this).attr("kode_unit");
            $('#mdleditUnit').modal("show");
            $("#loadeditUnit").html(loading);
            $("#loadeditUnit").load('/unit/' + kode_unit + '/edit');
        });

        // V2 SweetAlert2 Confirmation Delete
        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest("form");
            const name = $(this).data("name") || 'unit ini';
            const kode = $(this).data("kode") || '';

            if (typeof window.showDeleteConfirm === 'function') {
                window.showDeleteConfirm({
                    title: 'Hapus Unit Pendidikan?',
                    message: 'Apakah Anda yakin ingin menghapus data unit berikut?',
                    itemName: name,
                    itemSub: kode ? `Kode Unit: ${kode}` : '',
                    warningNote: 'Data yang terhapus tidak dapat dikembalikan.',
                    confirmText: 'Ya, Hapus',
                    onConfirm: () => form.submit()
                });
            } else {
                form.submit();
            }
        });
    });
</script>
@endpush
