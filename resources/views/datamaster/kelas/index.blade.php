@extends('layouts.app')
@section('titlepage', 'Data Kelas')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
        $totalKelas = count($kelas);
        $withWali = $kelas->filter(fn($k) => !empty($k->waliKelas))->count();
        $withoutWali = $totalKelas - $withWali;
        $hasFilter = Request('nama_kelas_search') || Request('kode_unit_search') || Request('guru_id_search') || Request('kode_ta');
    @endphp

    <div class="w-full space-y-3.5" x-data="{ viewMode: localStorage.getItem('kelas_view_mode') || 'card' }"
        x-init="$watch('viewMode', val => localStorage.setItem('kelas_view_mode', val))">

        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Data Kelas</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Manajemen rombongan belajar, tingkat, unit pendidikan, &amp; wali kelas (TA Aktif: <strong class="text-slate-600">{{ $ta_aktif ?: '-' }}</strong>).
                </p>
            </div>

            @can('kelas.create')
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="btnCreateKelas"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer shrink-0"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Kelas</span>
                    </button>
                </div>
            @endcan
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-3 divide-x divide-white/15">
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Kelas</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalKelas, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-door-enter text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Ada Wali Kelas</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($withWali, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-user-check text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Belum Ada Wali</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($withoutWali, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-user-exclamation text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar & View Switcher --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('kelas.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center gap-2">
                <div class="relative flex-1 min-w-0">
                    <i class="ti ti-search text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="nama_kelas_search" value="{{ Request('nama_kelas_search') }}"
                        placeholder="Cari Nama Kelas atau Kode..."
                        class="w-full h-[34px] pl-8 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                    @if(!empty(Request('nama_kelas_search')))
                        <a href="{{ route('kelas.index', array_filter(request()->except('nama_kelas_search'))) }}" title="Hapus pencarian"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                            <i class="ti ti-x text-[11px]"></i>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 xl:flex items-center gap-2 shrink-0">
                    @if (auth()->user()->kode_unit == 'U06' || count($unit) > 1)
                        <div class="relative xl:w-40">
                            <select name="kode_unit_search"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">Semua Unit</option>
                                @foreach ($unit as $d)
                                    <option value="{{ $d->kode_unit }}" {{ Request('kode_unit_search') == $d->kode_unit ? 'selected' : '' }}>
                                        {{ $d->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif

                    <div class="relative xl:w-44">
                        <select name="guru_id_search"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Wali Kelas</option>
                            @foreach ($wali_kelas_list as $wkl)
                                <option value="{{ $wkl->id }}" {{ Request('guru_id_search') == $wkl->id ? 'selected' : '' }}>
                                    {{ $wkl->nama_guru }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative xl:w-36">
                        <select name="kode_ta"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach ($tahunajaran as $d)
                                <option value="{{ $d->kode_ta }}" {{ (Request('kode_ta') == $d->kode_ta || (!Request('kode_ta') && $kode_ta == $d->kode_ta)) ? 'selected' : '' }}>
                                    {{ $d->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between xl:justify-end gap-2 shrink-0">
                    <div class="flex items-center gap-1.5">
                        <button type="submit"
                            class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-search text-xs"></i>
                            <span>Cari</span>
                        </button>
                        @if($hasFilter)
                            <a href="{{ route('kelas.index') }}" title="Reset semua filter"
                                class="h-[34px] w-[34px] rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                <i class="ti ti-refresh text-xs"></i>
                            </a>
                        @endif
                    </div>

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
            @forelse ($kelas as $d)
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-300/80 hover:shadow-sm transition-all p-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                <i class="ti ti-door-enter text-lg" style="color: {{ $themeColor1 }};"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="text-[13px] font-bold text-slate-800 truncate">Kelas {{ $d->nama_kelas }}</h3>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                        Tingkat {{ $d->tingkat }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $d->nama_unit }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span class="font-mono font-semibold text-slate-600">Kode: {{ $d->kode_kelas }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>
                                        Wali:
                                        @if ($d->waliKelas)
                                            <strong class="text-slate-700">{{ $d->waliKelas->nama_guru }}</strong>
                                        @else
                                            <span class="text-amber-600 font-semibold">Belum Ditentukan</span>
                                        @endif
                                    </span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>TA {{ $d->tahun_ajaran }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1.5 shrink-0 sm:pl-3 sm:border-l sm:border-slate-100">
                            @can('kelas.edit')
                                <a href="{{ route('kelas.setkelas', Crypt::encrypt($d->kode_kelas)) }}"
                                    class="h-7 px-2.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors">
                                    <i class="ti ti-users text-xs"></i>
                                    <span>Siswa</span>
                                </a>
                                <button type="button"
                                    class="btnEditKelas h-7 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                    kode_kelas="{{ Crypt::encrypt($d->kode_kelas) }}"
                                    kode_unit="{{ $d->kode_unit }}"
                                    tingkat="{{ $d->tingkat }}">
                                    <i class="ti ti-edit text-xs"></i>
                                    <span>Edit</span>
                                </button>
                            @endcan
                            @can('kelas.delete')
                                <form method="POST" action="{{ route('kelas.delete', Crypt::encrypt($d->kode_kelas)) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        class="btn-delete-kelas h-7 px-2.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                        data-nama="{{ $d->nama_kelas }}"
                                        data-unit="{{ $d->nama_unit }}"
                                        data-kode="{{ $d->kode_kelas }}">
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
                        <i class="ti ti-door-off text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Belum Ada Data Kelas</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Silakan tambahkan data kelas baru melalui tombol Tambah Kelas.</p>
                </div>
            @endforelse
        </div>

        {{-- 4B. Table View --}}
        <div x-show="viewMode === 'table'" x-cloak class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="8" class="px-3.5 py-2 border-b border-white/15">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-door-enter text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Data Kelas</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $totalKelas }} Data</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3 w-28">Kode</th>
                            <th class="py-1.5 px-3">Nama Kelas</th>
                            <th class="py-1.5 px-3 w-24 text-center">Tingkat</th>
                            <th class="py-1.5 px-3 w-36">Unit</th>
                            <th class="py-1.5 px-3">Wali Kelas</th>
                            <th class="py-1.5 px-3 w-28 text-center">Tahun Ajaran</th>
                            <th class="py-1.5 px-3 w-28 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($kelas as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold">
                                        {{ $d->kode_kelas }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">Kelas {{ $d->nama_kelas }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                        Tingkat {{ $d->tingkat }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-medium text-slate-600">{{ $d->nama_unit }}</td>
                                <td class="py-1.5 px-3">
                                    @if ($d->waliKelas)
                                        <span class="font-semibold text-slate-700">{{ $d->waliKelas->nama_guru }}</span>
                                    @else
                                        <span class="text-[11px] font-medium text-amber-600">Belum Ditentukan</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono text-slate-600">{{ $d->tahun_ajaran }}</td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        @can('kelas.edit')
                                            <a href="{{ route('kelas.setkelas', Crypt::encrypt($d->kode_kelas)) }}" title="Atur Siswa Kelas"
                                                class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200/70 inline-flex items-center justify-center transition-colors">
                                                <i class="ti ti-users text-xs"></i>
                                            </a>
                                            <button type="button" title="Edit Kelas"
                                                class="btnEditKelas w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                kode_kelas="{{ Crypt::encrypt($d->kode_kelas) }}"
                                                kode_unit="{{ $d->kode_unit }}"
                                                tingkat="{{ $d->tingkat }}">
                                                <i class="ti ti-edit text-xs"></i>
                                            </button>
                                        @endcan
                                        @can('kelas.delete')
                                            <form method="POST" action="{{ route('kelas.delete', Crypt::encrypt($d->kode_kelas)) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus Kelas"
                                                    class="btn-delete-kelas w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    data-nama="{{ $d->nama_kelas }}"
                                                    data-unit="{{ $d->nama_unit }}"
                                                    data-kode="{{ $d->kode_kelas }}">
                                                    <i class="ti ti-trash text-xs"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-door-off text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada data kelas.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-modal-form id="modalKelas" size="modal-md" show="loadmodalKelas" title="" icon="ti ti-door-enter" />
@endsection

@push('myscript')
<script>
    $(function() {
        function loadingModal() {
            $("#loadmodalKelas").html(`
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-8 h-8 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mb-2"></div>
                    <p class="text-xs font-semibold text-slate-500">Memuat formulir...</p>
                </div>
            `);
        }

        function getTingkatByUnit(kode_unit, selected = '') {
            $.ajax({
                type: "POST",
                url: "{{ route('unit.gettingkatbyunit') }}",
                cache: false,
                data: { _token: "{{ csrf_token() }}", kode_unit: kode_unit, selected: selected },
                success: function(respond) { $(document).find("#tingkat").html(respond); }
            });
        }

        function getGuruByUnit(kode_unit, selected = '') {
            $.ajax({
                type: "POST",
                url: "{{ route('unit.getgurubyunit') }}",
                cache: false,
                data: { _token: "{{ csrf_token() }}", kode_unit: kode_unit, selected: selected },
                success: function(respond) { $(document).find("#guru_id").html(respond); }
            });
        }

        $(document).on('change', '#kode_unit', function() {
            const kode_unit = $(this).val();
            getTingkatByUnit(kode_unit);
            if (kode_unit) {
                $('#wali_kelas_group').slideDown();
                getGuruByUnit(kode_unit);
            } else {
                $('#wali_kelas_group').slideUp();
                $('#guru_id').html('<option value="">-- Pilih Wali Kelas --</option>');
            }
        });

        $("#btnCreateKelas").click(function() {
            loadingModal();
            $('#modalKelas').modal("show");
            $("#modalKelas").find(".modal-title").text("Tambah Data Kelas");
            $("#loadmodalKelas").load("{{ route('kelas.create') }}", function() {
                const initialUnit = $(this).find('#kode_unit').val();
                if (initialUnit) {
                    getTingkatByUnit(initialUnit);
                    getGuruByUnit(initialUnit);
                }
            });
        });

        $(document).on('click', '.btnEditKelas', function() {
            const kode_kelas = $(this).attr('kode_kelas');
            const kode_unit = $(this).attr('kode_unit');
            const tingkat = $(this).attr('tingkat');
            loadingModal();
            $('#modalKelas').modal("show");
            $("#modalKelas").find(".modal-title").text("Edit Data Kelas");
            $("#loadmodalKelas").load(`/kelas/${kode_kelas}/edit`, function() {
                getTingkatByUnit(kode_unit, tingkat);
            });
        });

        $(document).on('click', '.btn-delete-kelas', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'kelas ini';
            const unit = $(this).data('unit') || '';
            const kode = $(this).data('kode') || '';

            window.showDeleteConfirm({
                title: 'Hapus Data Kelas?',
                html: `Kelas <strong class="text-slate-800">${nama}</strong>${unit ? ` (${unit})` : ''}${kode ? ` [${kode}]` : ''} akan dihapus permanen. Siswa di dalamnya akan dikeluarkan dari kelas.`,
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
