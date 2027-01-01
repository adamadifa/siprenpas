@extends('layouts.app')
@section('titlepage', 'Jenjang Pendidikan')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
@endphp

@section('content')
<div class="space-y-4">

    {{-- 1. PAGE HEADER & BREADCRUMB --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-stairs text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Jenjang Pendidikan</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen data tingkatan dan kategori jenjang pendidikan peserta lomba Al Amin Got Talent
            </p>
        </div>

        <div class="flex flex-col sm:items-end gap-2">
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                    <i class="ti ti-smart-home text-xs"></i> Dashboard
                </a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span>Al Amin Got Talent</span>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span class="font-bold text-slate-800">Jenjang Pendidikan</span>
            </nav>

            @can('jenjang-pendidikan.create')
                <button type="button" id="btnCreateJenjangPendidikan"
                        class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-plus text-sm"></i>
                    <span>Tambah Jenjang</span>
                </button>
            @endcan
        </div>
    </div>

    {{-- 2. FILTER & SEARCH TOOLBAR --}}
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3">
        <form action="{{ route('jenjang-pendidikan.index') }}" method="GET" class="w-full">
            <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full">
                <div class="flex-1 min-w-0 w-full relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="jenjang_pendidikan_search"
                           value="{{ Request('jenjang_pendidikan_search') }}"
                           placeholder="Cari Jenjang Pendidikan (Contoh: SD, SMP, SMA, Umum)..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                    <button type="submit"
                            class="w-full sm:w-auto h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-search text-sm"></i>
                        <span>Cari</span>
                    </button>
                    @if(Request('jenjang_pendidikan_search'))
                        <a href="{{ route('jenjang-pendidikan.index') }}"
                           class="h-[36px] w-[36px] bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0"
                           title="Reset Filter">
                            <i class="ti ti-refresh text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- 3. DATA TABLE --}}
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="3" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-stairs text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Jenjang Pendidikan</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 tabular-nums">Total: {{ count($jenjangPendidikan) }} Data</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-12 text-center">No</th>
                        <th class="py-2 px-3">Jenjang Pendidikan</th>
                        <th class="py-2 px-3 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                    @forelse ($jenjangPendidikan as $d)
                        <tr class="even:bg-slate-50/50 hover:bg-slate-50 transition-colors group">
                            <td class="py-2.5 px-3 text-center text-slate-400 font-bold text-[11px] tabular-nums">
                                {{ $loop->iteration }}
                            </td>

                            <td class="py-2.5 px-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs shrink-0"
                                         style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">
                                        <i class="ti ti-school"></i>
                                    </div>
                                    <span class="font-bold text-slate-800 text-xs sm:text-sm">
                                        {{ $d->jenjang_pendidikan }}
                                    </span>
                                </div>
                            </td>

                            <td class="py-2.5 px-3 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    @can('jenjang-pendidikan.edit')
                                        <button type="button"
                                                class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-emerald-50 text-emerald-600 border border-slate-200 hover:border-emerald-200 flex items-center justify-center transition btnEditJenjang cursor-pointer"
                                                id_jenjang="{{ Crypt::encrypt($d->id) }}"
                                                title="Edit Jenjang">
                                            <i class="ti ti-edit text-sm"></i>
                                        </button>
                                    @endcan

                                    @can('jenjang-pendidikan.delete')
                                        <form method="POST" action="{{ route('jenjang-pendidikan.delete', Crypt::encrypt($d->id)) }}" class="inline-block m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 flex items-center justify-center transition btn-delete-jenjang cursor-pointer"
                                                    data-nama="{{ $d->jenjang_pendidikan }}"
                                                    title="Hapus Jenjang">
                                                <i class="ti ti-trash text-sm"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-10 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center mx-auto mb-2.5 text-slate-400 text-2xl">
                                    <i class="ti ti-stairs"></i>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-slate-700">Belum Ada Data Jenjang Pendidikan</h4>
                                <p class="text-[11px] text-slate-400 mt-0.5 max-w-sm mx-auto">
                                    Silakan tambahkan data jenjang pendidikan baru melalui tombol Tambah Jenjang di atas.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<x-modal-form id="modalJenjangPendidikan" size="modal-md" show="loadmodalJenjangPendidikan" title="" icon="ti ti-stairs" />

@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-8 text-center bg-white">
                <div class="w-8 h-8 border-3 border-emerald-500 border-t-transparent rounded-full animate-spin mx-auto mb-2"></div>
                <div class="text-xs font-bold text-slate-700">Memuat Data...</div>
            </div>
        `;

        $("#btnCreateJenjangPendidikan").click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#modalJenjangPendidikan').modal("show");
            $("#modalJenjangPendidikan").find("#loadmodalJenjangPendidikan").html(loading);
            $("#modalJenjangPendidikan").find(".modal-title").text("Tambah Jenjang Pendidikan");
            $("#loadmodalJenjangPendidikan").load("{{ route('jenjang-pendidikan.create') }}");
        });

        $(document).on('click', '.btnEditJenjang', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const id_jenjang = $(this).attr('id_jenjang');
            $('#modalJenjangPendidikan').modal("show");
            $("#modalJenjangPendidikan").find("#loadmodalJenjangPendidikan").html(loading);
            $("#modalJenjangPendidikan").find(".modal-title").text("Edit Jenjang Pendidikan");
            $("#loadmodalJenjangPendidikan").load(`/jenjang-pendidikan/${id_jenjang}/edit`);
        });

        $(document).on('click', '.btn-delete-jenjang', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'jenjang ini';

            Swal.fire({
                title: 'Hapus Jenjang Pendidikan?',
                html: `
                    <div class="text-xs text-slate-600 mt-2 space-y-2 text-center">
                        <p>Apakah Anda yakin ingin menghapus data jenjang pendidikan:</p>
                        <div class="p-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-slate-800">${nama}</div>
                        <p class="text-[11px] text-rose-500 font-semibold">Pastikan tidak ada data perlombaan atau pendaftar yang terkait dengan jenjang ini.</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus Data',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.get(0).submit();
                }
            });
        });
    });
</script>
@endpush
