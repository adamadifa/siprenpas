@extends('layouts.app')
@section('titlepage', 'Data Jenis Tabungan')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-coin text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Jenis Tabungan</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen master data rekening dan jenis tabungan anggota koperasi pesantren
            </p>
        </div>

        <!-- Right Side: Breadcrumb & Actions -->
        <div class="flex flex-col md:items-end gap-2">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center text-[11px] text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-xs"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="text-slate-500 flex items-center gap-1">
                    <i class="ti ti-database text-xs"></i>
                    <span>Master Data</span>
                </span>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="font-bold text-slate-700">Jenis Tabungan</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                @can('jenistabungan.create')
                    <button type="button" id="btnCreateTabungan"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs transition-all duration-150 hover:opacity-90 active:scale-95 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Jenis Tabungan</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('jenistabungan.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full">
            <!-- Search Input -->
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                <input type="text"
                       name="jenis_tabungan_search"
                       value="{{ Request('jenis_tabungan_search') }}"
                       placeholder="Cari Nama Jenis Tabungan atau Kode..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                        class="w-full sm:w-auto h-[38px] px-4 text-white font-semibold text-xs rounded-lg shadow-2xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer hover:opacity-90 active:scale-95 whitespace-nowrap"
                        style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('jenis_tabungan_search'))
                    <a href="{{ route('jenistabungan.index') }}"
                       class="h-[38px] w-[38px] bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0 shadow-2xs"
                       title="Reset Filter">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 3. DATA TABLE ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">

        <!-- Card Header -->
        <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
             style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                    <i class="ti ti-coin"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Jenis Tabungan</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                    {{ $jenistabungan instanceof \Illuminate\Pagination\LengthAwarePaginator ? $jenistabungan->total() : count($jenistabungan) }} data
                </span>
            </div>
            <div class="text-[11px] text-white/80 font-medium">
                Master data kategori rekening tabungan dan simpanan sukarela
            </div>
        </div>

        <!-- Responsive Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                       style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-12 text-center text-white/85">No</th>
                        <th class="py-2 px-3 w-32 text-white/85">Kode Tabungan</th>
                        <th class="py-2 px-3 text-white/85">Nama Jenis Tabungan</th>
                        <th class="py-2 px-3 text-center w-24 text-white/85">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                    @forelse ($jenistabungan as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <!-- No Index -->
                            <td class="py-1.5 px-3 text-center text-slate-400 font-semibold text-[11px] tabular-nums">
                                {{ $loop->iteration + ($jenistabungan instanceof \Illuminate\Pagination\LengthAwarePaginator ? ($jenistabungan->currentPage() - 1) * $jenistabungan->perPage() : 0) }}
                            </td>

                            <!-- Kode Tabungan -->
                            <td class="py-1.5 px-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold tracking-wide bg-slate-100 text-slate-700 border border-slate-200/80 tabular-nums">
                                    {{ $d->kode_tabungan }}
                                </span>
                            </td>

                            <!-- Nama Jenis Tabungan -->
                            <td class="py-1.5 px-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-xs shrink-0">
                                        <i class="ti ti-coin"></i>
                                    </div>
                                    <span class="font-semibold text-slate-800 text-xs">
                                        {{ $d->jenis_tabungan }}
                                    </span>
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('jenistabungan.edit')
                                        <button type="button"
                                                class="w-[26px] h-[26px] rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 flex items-center justify-center transition active:scale-95 btnEditTabungan cursor-pointer"
                                                kode_tabungan="{{ Crypt::encrypt($d->kode_tabungan) }}"
                                                title="Edit Jenis Tabungan">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan

                                    @can('jenistabungan.delete')
                                        <form method="POST" action="{{ route('jenistabungan.delete', Crypt::encrypt($d->kode_tabungan)) }}" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 flex items-center justify-center transition active:scale-95 btn-delete-tabungan cursor-pointer"
                                                    data-nama="{{ $d->jenis_tabungan }}"
                                                    data-kode="{{ $d->kode_tabungan }}"
                                                    title="Hapus Jenis Tabungan">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center mx-auto mb-2.5 text-slate-400 text-xl">
                                    <i class="ti ti-coin-off"></i>
                                </div>
                                <h4 class="text-xs font-bold text-slate-700">Belum Ada Data Jenis Tabungan</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5 max-w-sm mx-auto">
                                    Silakan tambahkan data jenis tabungan baru melalui tombol di atas.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jenistabungan instanceof \Illuminate\Pagination\LengthAwarePaginator && $jenistabungan->hasPages())
            <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="text-[11px] text-slate-500 font-medium tabular-nums">
                    Menampilkan <strong class="text-slate-800 font-bold">{{ $jenistabungan->firstItem() }}</strong> - <strong class="text-slate-800 font-bold">{{ $jenistabungan->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold">{{ $jenistabungan->total() }}</strong> total data
                </div>
                <div>
                    {{ $jenistabungan->links('vendor.pagination.custom-tailwind') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- ================= MODAL CONTAINER ================= -->
<x-modal-form id="modalTabungan" size="modal-md" show="loadmodalTabungan" title="" icon="ti ti-coin" />

@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-8 h-8 border-2 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-semibold text-slate-600">Memuat Data Jenis Tabungan...</div>
            </div>
        `;

        // Tambah Jenis Tabungan Modal
        $("#btnCreateTabungan").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#modalTabungan').modal("show");
            $("#modalTabungan").find("#loadmodalTabungan").html(loading);
            $("#modalTabungan").find(".modal-title").text("Tambah Data Jenis Tabungan");
            $("#loadmodalTabungan").load("{{ route('jenistabungan.create') }}");
        });

        // Edit Jenis Tabungan Modal
        $(document).on('click', '.btnEditTabungan', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const kode_tabungan = $(this).attr('kode_tabungan');
            $('#modalTabungan').modal("show");
            $("#modalTabungan").find("#loadmodalTabungan").html(loading);
            $("#modalTabungan").find(".modal-title").text("Edit Data Jenis Tabungan");
            $("#loadmodalTabungan").load(`/jenistabungan/${kode_tabungan}/edit`);
        });

        // Delete Jenis Tabungan
        $(document).on('click', '.btn-delete-tabungan', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'jenis tabungan ini';
            const kode = $(this).data('kode') || '';

            window.showDeleteConfirm({
                title: 'Hapus Jenis Tabungan?',
                message: 'Apakah Anda yakin ingin menghapus data jenis tabungan berikut?',
                itemName: nama,
                itemSub: kode ? `Kode: ${kode}` : '',
                warningNote: 'Pastikan tidak ada transaksi tabungan anggota yang terkait.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
