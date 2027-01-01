@extends('layouts.app')
@section('titlepage', 'Data Jenis Pembiayaan')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-cash text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Jenis Pembiayaan</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen master data jenis akad dan pembiayaan koperasi pesantren
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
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
                <span class="font-bold text-slate-700">Jenis Pembiayaan</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('jenispembiayaan.create')
                    <button type="button" id="btnCreatePembiayaan"
                            style="background-color: {{ $themeColor1 }};"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs transition-all duration-150 hover:opacity-90 active:scale-95 cursor-pointer">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Jenis Pembiayaan</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('jenispembiayaan.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full">
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                <input type="text"
                       name="jenis_pembiayaan_search"
                       value="{{ Request('jenis_pembiayaan_search') }}"
                       placeholder="Cari Nama Jenis Pembiayaan atau Kode..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
            </div>

            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                        style="background-color: {{ $themeColor1 }};"
                        class="w-full sm:w-auto h-[38px] px-4 text-white font-semibold text-xs rounded-lg shadow-2xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer hover:opacity-90 active:scale-95 whitespace-nowrap">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('jenis_pembiayaan_search'))
                    <a href="{{ route('jenispembiayaan.index') }}"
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

        <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
             style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                    <i class="ti ti-cash"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Jenis Pembiayaan</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                    {{ $jenispembiayaan instanceof \Illuminate\Pagination\LengthAwarePaginator ? $jenispembiayaan->total() : count($jenispembiayaan) }} data
                </span>
            </div>
            <div class="text-[11px] text-white/80 font-medium">
                Master data produk pembiayaan dan persentase margin koperasi
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                       style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-12 text-center text-white/85">No</th>
                        <th class="py-2 px-3 w-32 text-white/85">Kode Pembiayaan</th>
                        <th class="py-2 px-3 text-white/85">Nama Jenis Pembiayaan</th>
                        <th class="py-2 px-3 w-36 text-center text-white/85">Margin / Jasa</th>
                        <th class="py-2 px-3 text-center w-24 text-white/85">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                    @forelse ($jenispembiayaan as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="py-1.5 px-3 text-center text-slate-400 font-semibold text-[11px] tabular-nums">
                                {{ $loop->iteration + ($jenispembiayaan instanceof \Illuminate\Pagination\LengthAwarePaginator ? ($jenispembiayaan->currentPage() - 1) * $jenispembiayaan->perPage() : 0) }}
                            </td>

                            <td class="py-1.5 px-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold tracking-wide bg-slate-100 text-slate-700 border border-slate-200/80 tabular-nums">
                                    {{ $d->kode_pembiayaan }}
                                </span>
                            </td>

                            <td class="py-1.5 px-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-xs shrink-0">
                                        <i class="ti ti-cash"></i>
                                    </div>
                                    <span class="font-semibold text-slate-800 text-xs">
                                        {{ $d->jenis_pembiayaan }}
                                    </span>
                                </div>
                            </td>

                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 tabular-nums">
                                    {{ $d->persentase }}%
                                </span>
                            </td>

                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('jenispembiayaan.edit')
                                        <button type="button"
                                                class="w-[26px] h-[26px] rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 flex items-center justify-center transition active:scale-95 btnEditPembiayaan cursor-pointer"
                                                kode_pembiayaan="{{ Crypt::encrypt($d->kode_pembiayaan) }}"
                                                title="Edit Jenis Pembiayaan">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan

                                    @can('jenispembiayaan.delete')
                                        <form method="POST" action="{{ route('jenispembiayaan.delete', Crypt::encrypt($d->kode_pembiayaan)) }}" class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 flex items-center justify-center transition active:scale-95 btn-delete-pembiayaan cursor-pointer"
                                                    data-nama="{{ $d->jenis_pembiayaan }}"
                                                    data-kode="{{ $d->kode_pembiayaan }}"
                                                    title="Hapus Jenis Pembiayaan">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center mx-auto mb-2.5 text-slate-400 text-xl">
                                    <i class="ti ti-cash-off"></i>
                                </div>
                                <h4 class="text-xs font-bold text-slate-700">Belum Ada Data Jenis Pembiayaan</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5 max-w-sm mx-auto">
                                    Silakan tambahkan data jenis pembiayaan baru melalui tombol di atas.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jenispembiayaan instanceof \Illuminate\Pagination\LengthAwarePaginator && $jenispembiayaan->hasPages())
            <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="text-[11px] text-slate-500 font-medium tabular-nums">
                    Menampilkan <strong class="text-slate-800 font-bold">{{ $jenispembiayaan->firstItem() }}</strong> - <strong class="text-slate-800 font-bold">{{ $jenispembiayaan->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold">{{ $jenispembiayaan->total() }}</strong> total data
                </div>
                <div>
                    {{ $jenispembiayaan->links('vendor.pagination.custom-tailwind') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- ================= MODAL CONTAINER ================= -->
<x-modal-form id="modalPembiayaan" size="modal-md" show="loadmodalPembiayaan" title="" icon="ti ti-cash" />

@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-8 h-8 border-2 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-semibold text-slate-600">Memuat Data Jenis Pembiayaan...</div>
            </div>
        `;

        // Tambah Jenis Pembiayaan Modal
        $("#btnCreatePembiayaan").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#modalPembiayaan').modal("show");
            $("#modalPembiayaan").find("#loadmodalPembiayaan").html(loading);
            $("#modalPembiayaan").find(".modal-title").text("Tambah Data Jenis Pembiayaan");
            $("#loadmodalPembiayaan").load("{{ route('jenispembiayaan.create') }}");
        });

        // Edit Jenis Pembiayaan Modal
        $(document).on('click', '.btnEditPembiayaan', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const kode_pembiayaan = $(this).attr('kode_pembiayaan');
            $('#modalPembiayaan').modal("show");
            $("#modalPembiayaan").find("#loadmodalPembiayaan").html(loading);
            $("#modalPembiayaan").find(".modal-title").text("Edit Data Jenis Pembiayaan");
            $("#loadmodalPembiayaan").load(`/jenispembiayaan/${kode_pembiayaan}/edit`);
        });

        // Delete Jenis Pembiayaan (V2)
        $(document).on('click', '.btn-delete-pembiayaan', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'jenis pembiayaan ini';
            const kode = $(this).data('kode') || '';

            window.showDeleteConfirm({
                title: 'Hapus Jenis Pembiayaan?',
                message: 'Apakah Anda yakin ingin menghapus data jenis pembiayaan berikut?',
                itemName: nama,
                itemSub: kode ? `Kode: ${kode}` : '',
                warningNote: 'Pastikan tidak ada data akad pembiayaan yang terkait.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
