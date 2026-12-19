@extends('layouts.app')
@section('titlepage', 'Data Jenis Simpanan')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <i class="ti ti-vault text-2xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Jenis Simpanan</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Manajemen master data jenis simpanan anggota koperasi pesantren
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
                <span class="font-bold text-slate-800">Jenis Simpanan</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                @can('jenissimpanan.create')
                    <button type="button" id="btnCreateSimpanan"
                        class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition-all active:scale-95 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Jenis Simpanan</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('jenissimpanan.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full">
            <!-- Search Input -->
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                <input type="text" 
                       name="jenis_simpanan_search" 
                       value="{{ Request('jenis_simpanan_search') }}" 
                       placeholder="Cari Nama Jenis Simpanan atau Kode..." 
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:border-emerald-600 transition">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                    class="w-full sm:w-auto h-[38px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                    style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('jenis_simpanan_search'))
                    <a href="{{ route('jenissimpanan.index') }}" class="h-[38px] px-3 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0" title="Reset Filter">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 3. DATA TABLE (SEAMLESS SOLID THEME HEADER) ================= -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        
        <!-- Seamless Solid Header -->
        <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white border-0" style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center text-xs font-bold border border-white/20">
                    <i class="ti ti-vault"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-extrabold text-white tracking-tight m-0">Daftar Jenis Simpanan</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white border border-white/25">
                    {{ $jenissimpanan instanceof \Illuminate\Pagination\LengthAwarePaginator ? $jenissimpanan->total() : count($jenissimpanan) }} data
                </span>
            </div>
            <div class="text-[11px] text-white/80 font-medium">
                Master data kategori dan produk simpanan anggota koperasi
            </div>
        </div>

        <!-- Responsive Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-0 border-collapse">
                <!-- Matching Solid Table Header -->
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-12 text-center text-emerald-100">No</th>
                        <th class="py-2 px-3 w-36 text-emerald-100">Kode Simpanan</th>
                        <th class="py-2 px-3 text-emerald-100">Nama Jenis Simpanan</th>
                        <th class="py-2 px-3 text-center w-24 text-emerald-100">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                    @forelse ($jenissimpanan as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <!-- No Index -->
                            <td class="py-1.5 px-3 text-center text-slate-400 font-bold">
                                <span class="w-5 h-5 rounded-md bg-slate-100 group-hover:bg-emerald-50 group-hover:text-emerald-700 group-hover:border group-hover:border-emerald-200 inline-flex items-center justify-center font-bold text-slate-600 transition text-[11px]">
                                    {{ $loop->iteration + ($jenissimpanan instanceof \Illuminate\Pagination\LengthAwarePaginator ? ($jenissimpanan->currentPage() - 1) * $jenissimpanan->perPage() : 0) }}
                                </span>
                            </td>

                            <!-- Kode Simpanan -->
                            <td class="py-1.5 px-3">
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-black font-mono tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                    {{ $d->kode_simpanan }}
                                </span>
                            </td>

                            <!-- Nama Jenis Simpanan -->
                            <td class="py-1.5 px-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-xs shrink-0 group-hover:bg-emerald-100 group-hover:text-emerald-700 transition">
                                        <i class="ti ti-vault"></i>
                                    </div>
                                    <span class="font-bold text-slate-900 group-hover:text-emerald-800 transition text-xs">
                                        {{ $d->jenis_simpanan }}
                                    </span>
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('jenissimpanan.edit')
                                        <button type="button" 
                                                class="w-[26px] h-[26px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 flex items-center justify-center transition active:scale-95 btnEditSimpanan cursor-pointer"
                                                kode_simpanan="{{ Crypt::encrypt($d->kode_simpanan) }}"
                                                title="Edit Jenis Simpanan">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan

                                    @can('jenissimpanan.delete')
                                        <form method="POST" action="{{ route('jenissimpanan.delete', Crypt::encrypt($d->kode_simpanan)) }}" class="inline-block m-0">
                                             @csrf
                                             @method('DELETE')
                                             <button type="button" 
                                                     class="w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 flex items-center justify-center transition active:scale-95 btn-delete-simpanan cursor-pointer"
                                                     data-nama="{{ $d->jenis_simpanan }}"
                                                     data-kode="{{ $d->kode_simpanan }}"
                                                     title="Hapus Jenis Simpanan">
                                                 <i class="ti ti-trash text-xs"></i>
                                             </button>
                                         </form>
                                     @endcan
                                 </div>
                             </td>
                         </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-12 text-center text-slate-400">
                                <div class="w-14 h-14 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center mx-auto mb-3 text-slate-400 text-2xl">
                                    <i class="ti ti-vault-off"></i>
                                </div>
                                <h4 class="text-sm font-bold text-slate-800">Belum Ada Data Jenis Simpanan</h4>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                    Silakan tambahkan data jenis simpanan baru melalui tombol di atas.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jenissimpanan instanceof \Illuminate\Pagination\LengthAwarePaginator && $jenissimpanan->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="text-xs text-slate-500 font-medium">
                    Menampilkan <strong class="text-slate-800 font-bold">{{ $jenissimpanan->firstItem() }}</strong> - <strong class="text-slate-800 font-bold">{{ $jenissimpanan->lastItem() }}</strong> dari <strong class="text-slate-800 font-bold">{{ $jenissimpanan->total() }}</strong> total data
                </div>
                <div>
                    {{ $jenissimpanan->links('vendor.pagination.custom-tailwind') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- ================= MODAL CONTAINER ================= -->
<x-modal-form id="modalSimpanan" size="modal-md" show="loadmodalSimpanan" title="" icon="ti ti-vault" />

@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-9 h-9 border-3 border-emerald-500 border-t-transparent rounded-full animate-spin mx-auto mb-2.5"></div>
                <div class="text-xs font-bold text-slate-700">Memuat Data Jenis Simpanan...</div>
            </div>
        `;

        // Tambah Jenis Simpanan Modal
        $("#btnCreateSimpanan").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#modalSimpanan').modal("show");
            $("#modalSimpanan").find("#loadmodalSimpanan").html(loading);
            $("#modalSimpanan").find(".modal-title").text("Tambah Data Jenis Simpanan");
            $("#loadmodalSimpanan").load("{{ route('jenissimpanan.create') }}");
        });

        // Edit Jenis Simpanan Modal
        $(document).on('click', '.btnEditSimpanan', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const kode_simpanan = $(this).attr('kode_simpanan');
            $('#modalSimpanan').modal("show");
            $("#modalSimpanan").find("#loadmodalSimpanan").html(loading);
            $("#modalSimpanan").find(".modal-title").text("Edit Data Jenis Simpanan");
            $("#loadmodalSimpanan").load(`/jenissimpanan/${kode_simpanan}/edit`);
        });

        // Delete Jenis Simpanan with SweetAlert2 V2
        $(document).on('click', '.btn-delete-simpanan', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'jenis simpanan ini';
            const kode = $(this).data('kode') || '';

            window.showDeleteConfirm({
                title: 'Hapus Jenis Simpanan?',
                message: 'Apakah Anda yakin ingin menghapus data jenis simpanan berikut?',
                itemName: nama,
                itemSub: kode ? `Kode: ${kode}` : '',
                warningNote: 'Pastikan tidak ada transaksi simpanan anggota yang terkait.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
