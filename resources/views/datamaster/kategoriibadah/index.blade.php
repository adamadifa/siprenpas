@extends('layouts.app')
@section('titlepage', 'Kategori Ibadah')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
    $isPaginated = $kategoriibadah instanceof \Illuminate\Pagination\LengthAwarePaginator;
    $totalKategori = $isPaginated ? $kategoriibadah->total() : count($kategoriibadah);
@endphp

@section('content')
<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ti ti-tags text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Kategori Ibadah</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola kelompok dan klasifikasi ibadah santri/peserta didik pesantren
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
                <span class="font-bold text-slate-800">Kategori Ibadah</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                @can('kategoriibadah.create')
                    <button type="button" id="btnCreateKategoriIbadah"
                            class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Kategori Ibadah</span>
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
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Kategori Ibadah</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono tabular-nums block leading-tight">{{ $totalKategori }}</span>
                    <span class="text-[10px] text-white/60 block">Kelompok klasifikasi amaliah santri</span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-tags text-4xl"></i>
                </div>
            </div>

            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Status Filter</span>
                    <span class="text-lg sm:text-xl font-black text-white block leading-tight">
                        {{ Request('nama_kategori_ibadah') ? 'Hasil Pencarian' : 'Semua Kategori' }}
                    </span>
                    <span class="text-[10px] text-white/60 block">
                        {{ Request('nama_kategori_ibadah') ? 'Kata kunci: "' . Request('nama_kategori_ibadah') . '"' : 'Pengelompokan kegiatan ibadah' }}
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-pray text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER TOOLBAR & VIEW SWITCHER ================= -->
    <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
        <form action="{{ route('kategoriibadah.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-2 w-full">
            <div class="flex-1 min-w-0 w-full relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                    <i class="ti ti-search text-sm"></i>
                </div>
                <input type="text"
                       name="nama_kategori_ibadah"
                       value="{{ Request('nama_kategori_ibadah') }}"
                       placeholder="Cari Nama Kategori Ibadah..."
                       class="w-full h-[34px] pl-8 pr-4 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
            </div>

            <div class="flex items-center gap-2 shrink-0 w-full md:w-auto">
                <button type="submit"
                        class="flex-1 md:flex-none h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                        style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('nama_kategori_ibadah'))
                    <a href="{{ route('kategoriibadah.index') }}"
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
                @if ($isPaginated)
                    Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $kategoriibadah->firstItem() ?? 0 }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $kategoriibadah->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $totalKategori }}</strong> kategori
                @else
                    Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $totalKategori }}</strong> kategori ibadah
                @endif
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
        @forelse ($kategoriibadah as $d)
            @php
                $rowNumber = $loop->iteration + ($isPaginated ? ($kategoriibadah->currentPage() - 1) * $kategoriibadah->perPage() : 0);
            @endphp
            <div class="bg-white border border-slate-200/80 hover:border-emerald-300/90 rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Index -->
                    <span class="w-7 h-7 rounded-lg bg-slate-100/90 text-slate-600 font-mono font-bold text-xs flex items-center justify-center shrink-0 tabular-nums">
                        {{ $rowNumber }}
                    </span>

                    <!-- Icon -->
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center shrink-0 text-base"
                         style="color: {{ $themeColor1 }};">
                        <i class="ti ti-tags"></i>
                    </div>

                    <!-- 2-Line Info -->
                    <div class="min-w-0 space-y-0.5">
                        <h4 class="text-sm font-bold text-slate-900 truncate">{{ $d->kategori_ibadah }}</h4>
                        <p class="text-[11px] text-slate-500 font-medium truncate">
                            ID Kategori: <span class="font-mono font-semibold text-slate-700">#{{ $d->id }}</span>
                        </p>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center justify-end gap-1.5 shrink-0">
                    @can('kategoriibadah.edit')
                        <button type="button"
                                class="btnEditKategoriIbadah h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center gap-1 text-xs font-bold transition active:scale-95 cursor-pointer"
                                id_kategori="{{ Crypt::encrypt($d->id) }}"
                                title="Edit Kategori">
                            <i class="ti ti-edit text-xs"></i>
                            <span>Edit</span>
                        </button>
                    @endcan

                    @can('kategoriibadah.delete')
                        <form method="POST" action="{{ route('kategoriibadah.delete', Crypt::encrypt($d->id)) }}" class="inline-flex m-0 p-0 deleteform">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn-delete-kategori w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                    data-nama="{{ $d->kategori_ibadah }}"
                                    title="Hapus Kategori">
                                <i class="ti ti-trash text-xs"></i>
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="py-12 text-center bg-white rounded-xl border border-slate-200/80 shadow-2xs">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center mx-auto mb-2.5 text-slate-400 text-xl">
                    <i class="ti ti-tags-off"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Data Kategori Ibadah</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Silakan tambahkan data kategori ibadah baru melalui tombol di atas.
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
                        <th colspan="3" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-tags text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Kategori Ibadah</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 font-mono tabular-nums">
                                    {{ $totalKategori }} data
                                </span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-12 text-center">No</th>
                        <th class="py-2 px-3 min-w-[240px]">Nama Kategori Ibadah</th>
                        <th class="py-2 px-3 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700 font-medium bg-white">
                    @forelse ($kategoriibadah as $d)
                        @php
                            $rowNumber = $loop->iteration + ($isPaginated ? ($kategoriibadah->currentPage() - 1) * $kategoriibadah->perPage() : 0);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center font-mono tabular-nums text-slate-500">
                                {{ $rowNumber }}
                            </td>
                            <td class="py-1.5 px-3 font-bold text-slate-900">
                                {{ $d->kategori_ibadah }}
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('kategoriibadah.edit')
                                        <button type="button"
                                                class="btnEditKategoriIbadah w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                id_kategori="{{ Crypt::encrypt($d->id) }}"
                                                title="Edit Kategori">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan

                                    @can('kategoriibadah.delete')
                                        <form method="POST" action="{{ route('kategoriibadah.delete', Crypt::encrypt($d->id)) }}" class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="btn-delete-kategori w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                    data-nama="{{ $d->kategori_ibadah }}"
                                                    title="Hapus Kategori">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-slate-400">
                                <i class="ti ti-tags-off text-2xl block mb-1"></i>
                                <span class="text-xs font-semibold">Belum ada data kategori ibadah</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($isPaginated && $kategoriibadah->hasPages())
        <div class="bg-white border border-slate-200/80 rounded-xl p-3 shadow-2xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $kategoriibadah->firstItem() }}</strong> - <strong class="text-slate-800 font-bold tabular-nums">{{ $kategoriibadah->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $kategoriibadah->total() }}</strong> total data
            </div>
            <div>
                {{ $kategoriibadah->links('vendor.pagination.custom-tailwind') }}
            </div>
        </div>
    @endif

</div>

<!-- ================= MODAL CONTAINER ================= -->
<x-modal-form id="modalKategoriIbadah" size="modal-md" show="loadmodalKategoriIbadah" title="" icon="ti ti-tags" />

@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-8 text-center bg-white">
                <div class="w-8 h-8 border-3 border-t-transparent rounded-full animate-spin mx-auto mb-2.5" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-bold text-slate-700">Memuat Data Kategori...</div>
            </div>
        `;

        // Tambah Modal
        $("#btnCreateKategoriIbadah").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#modalKategoriIbadah').modal("show");
            $("#modalKategoriIbadah").find("#loadmodalKategoriIbadah").html(loading);
            $("#modalKategoriIbadah").find(".modal-title").text("Tambah Kategori Ibadah");
            $("#loadmodalKategoriIbadah").load("{{ route('kategoriibadah.create') }}");
        });

        // Edit Modal
        $(document).on('click', '.btnEditKategoriIbadah', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const id_kategori = $(this).attr('id_kategori');
            $('#modalKategoriIbadah').modal("show");
            $("#modalKategoriIbadah").find("#loadmodalKategoriIbadah").html(loading);
            $("#modalKategoriIbadah").find(".modal-title").text("Edit Kategori Ibadah");
            $("#loadmodalKategoriIbadah").load(`/kategoriibadah/${id_kategori}/edit`);
        });

        // V2 SweetAlert2 Confirmation Delete
        $(document).on('click', '.btn-delete-kategori', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'kategori ini';

            if (typeof window.showDeleteConfirm === 'function') {
                window.showDeleteConfirm({
                    title: 'Hapus Kategori Ibadah?',
                    message: 'Apakah Anda yakin ingin menghapus kategori ibadah berikut?',
                    itemName: nama,
                    itemSub: '',
                    warningNote: 'Pastikan tidak ada data kegiatan ibadah yang masih terkait dengan kategori ini.',
                    confirmText: 'Ya, Hapus',
                    onConfirm: () => form.get(0).submit()
                });
            } else {
                form.get(0).submit();
            }
        });
    });
</script>
@endpush
