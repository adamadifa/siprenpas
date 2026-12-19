@extends('layouts.app')
@section('titlepage', 'Data Jabatan Akademik')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
        $totalJabatan = $jabatan_akademik->count();
        $tampilRaport = $jabatan_akademik->where('tampil_di_raport', 1)->count();
        $tidakTampil = $totalJabatan - $tampilRaport;
        $searchQuery = Request('nama_jabatan') ?? Request('nama_jabatan_search');
    @endphp

    <div class="w-full space-y-3.5" x-data="{ viewMode: localStorage.getItem('jabatan_akademik_view_mode') || 'card' }"
        x-init="$watch('viewMode', val => localStorage.setItem('jabatan_akademik_view_mode', val))">

        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Jabatan Akademik</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">Kelola struktur jabatan akademik, urutan tampil, dan konfigurasi cetak raport.</p>
            </div>

            @can('jabatanakademik.store')
                <div class="flex items-center gap-2">
                    <button type="button" id="btnCreateJabatanAkademik"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer shrink-0"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Jabatan</span>
                    </button>
                </div>
            @endcan
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-3 divide-x divide-white/15">
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Jabatan</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalJabatan, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-award text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Tampil Raport</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($tampilRaport, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-file-certificate text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Non-Raport</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($tidakTampil, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-eye-off text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar & View Switcher --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('jabatan-akademik.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <div class="relative flex-1 min-w-0">
                    <i class="ti ti-search text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="nama_jabatan" value="{{ $searchQuery }}"
                        placeholder="Cari nama atau kode jabatan akademik..."
                        class="w-full h-[34px] pl-8 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                    @if(!empty($searchQuery))
                        <a href="{{ route('jabatan-akademik.index') }}" title="Reset pencarian"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                            <i class="ti ti-x text-[11px]"></i>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-search text-xs"></i>
                        <span>Cari</span>
                    </button>

                    {{-- View Mode Switcher --}}
                    <div class="inline-flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80 h-[34px]">
                        <button type="button" @click="viewMode = 'card'"
                            :class="viewMode === 'card' ? 'bg-white text-slate-800 shadow-xs' : 'text-slate-500 hover:text-slate-700'"
                            class="h-[28px] px-2.5 rounded-md text-[11px] font-bold transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i class="ti ti-layout-grid text-xs"></i>
                            <span class="hidden sm:inline">Kartu</span>
                        </button>
                        <button type="button" @click="viewMode = 'table'"
                            :class="viewMode === 'table' ? 'bg-white text-slate-800 shadow-xs' : 'text-slate-500 hover:text-slate-700'"
                            class="h-[28px] px-2.5 rounded-md text-[11px] font-bold transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i class="ti ti-table text-xs"></i>
                            <span class="hidden sm:inline">Tabel</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- 4A. Card View (Compact Full-Width List) --}}
        <div x-show="viewMode === 'card'" x-cloak class="space-y-2">
            @forelse ($jabatan_akademik as $d)
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-300/80 hover:shadow-sm transition-all p-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                <i class="ti ti-award text-lg" style="color: {{ $themeColor1 }};"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-[13px] font-bold text-slate-800 truncate">{{ $d->nama_jabatan }}</h3>
                                    @if ($d->tampil_di_raport == 1)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <i class="ti ti-check text-[10px]"></i> Tampil di Raport
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200/80">
                                            <i class="ti ti-eye-off text-[10px]"></i> Tidak Tampil
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2.5 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span class="font-mono font-semibold text-slate-600">Kode: {{ $d->kode_jabatan }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="inline-flex items-center gap-1">
                                        <i class="ti ti-list-numbers text-slate-400"></i>
                                        Urutan <strong class="text-slate-700">#{{ $d->urutan ?? 0 }}</strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1.5 shrink-0 sm:pl-3 sm:border-l sm:border-slate-100">
                            @can('jabatanakademik.edit')
                                <button type="button"
                                    class="btnEditJabatanAkademik h-7 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                    kode_jabatan="{{ Crypt::encrypt($d->kode_jabatan) }}">
                                    <i class="ti ti-edit text-xs"></i>
                                    <span>Edit</span>
                                </button>
                            @endcan
                            @can('jabatanakademik.delete')
                                <form method="POST" action="{{ route('jabatan-akademik.delete', Crypt::encrypt($d->kode_jabatan)) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        class="btn-delete-jabatan-akademik h-7 px-2.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                        data-name="{{ $d->nama_jabatan }}"
                                        data-code="{{ $d->kode_jabatan }}">
                                        <i class="ti ti-trash text-xs"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                        <i class="ti ti-award-off text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Data Jabatan Akademik Kosong</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Belum ada data jabatan akademik yang ditemukan.</p>
                </div>
            @endforelse
        </div>

        {{-- 4B. Table View --}}
        <div x-show="viewMode === 'table'" x-cloak class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="6" class="px-3.5 py-2 border-b border-white/15">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-award text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Jabatan Akademik</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $totalJabatan }} Data</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3 w-28">Kode</th>
                            <th class="py-1.5 px-3">Nama Jabatan</th>
                            <th class="py-1.5 px-3 w-24 text-center">Urutan</th>
                            <th class="py-1.5 px-3 w-36 text-center">Tampil di Raport</th>
                            <th class="py-1.5 px-3 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($jabatan_akademik as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold">
                                        {{ $d->kode_jabatan }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ $d->nama_jabatan }}</td>
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-600">#{{ $d->urutan ?? 0 }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->tampil_di_raport == 1)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <i class="ti ti-check text-[10px]"></i> Ya
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200/80">
                                            <i class="ti ti-x text-[10px]"></i> Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        @can('jabatanakademik.edit')
                                            <button type="button" title="Edit Jabatan"
                                                class="btnEditJabatanAkademik w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                kode_jabatan="{{ Crypt::encrypt($d->kode_jabatan) }}">
                                                <i class="ti ti-edit text-xs"></i>
                                            </button>
                                        @endcan
                                        @can('jabatanakademik.delete')
                                            <form method="POST" action="{{ route('jabatan-akademik.delete', Crypt::encrypt($d->kode_jabatan)) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus Jabatan"
                                                    class="btn-delete-jabatan-akademik w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    data-name="{{ $d->nama_jabatan }}"
                                                    data-code="{{ $d->kode_jabatan }}">
                                                    <i class="ti ti-trash text-xs"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-award-off text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada data jabatan akademik.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-modal-form id="modalJabatanAkademik" size="modal-md" show="loadmodalJabatanAkademik" title="" icon="ti ti-award" />
@endsection

@push('myscript')
<script>
    $(function() {
        function loadingModal() {
            $("#loadmodalJabatanAkademik").html(`
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-8 h-8 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mb-2"></div>
                    <p class="text-xs font-semibold text-slate-500">Memuat formulir...</p>
                </div>
            `);
        }

        $("#btnCreateJabatanAkademik").click(function() {
            loadingModal();
            $('#modalJabatanAkademik').modal("show");
            $("#modalJabatanAkademik").find(".modal-title").text("Tambah Jabatan Akademik");
            $("#loadmodalJabatanAkademik").load("{{ route('jabatan-akademik.create') }}");
        });

        $(document).on('click', '.btnEditJabatanAkademik', function() {
            const kode_jabatan = $(this).attr("kode_jabatan");
            loadingModal();
            $('#modalJabatanAkademik').modal("show");
            $("#modalJabatanAkademik").find(".modal-title").text("Edit Jabatan Akademik");
            $("#loadmodalJabatanAkademik").load(`/jabatan-akademik/${kode_jabatan}/edit`);
        });

        $(document).on('click', '.btn-delete-jabatan-akademik', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const name = $(this).data('name');
            const code = $(this).data('code');

            window.showDeleteConfirm({
                title: 'Hapus Jabatan Akademik?',
                html: `Data jabatan <strong class="text-slate-800">${name}</strong> (${code}) akan dihapus permanen.`,
                confirmText: 'Ya, Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
