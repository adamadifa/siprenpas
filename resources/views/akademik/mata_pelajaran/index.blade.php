@extends('layouts.app')
@section('titlepage', 'Data Mata Pelajaran')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
        $totalMapel = count($matapelajaran);
        $totalSub = $matapelajaran->sum(fn($m) => count($m->children));
        $totalAktif = $matapelajaran->where('aktif', 1)->count();
        $totalNonAktif = $totalMapel - $totalAktif;
        $isSuperAdmin = auth()->user()->hasRole('super admin');
        $needSelectUnit = $isSuperAdmin && empty($selectedUnit ?? Request('kode_unit'));
        $hasFilter = Request('nama_matpel') || Request('kode_unit') || Request('kelompok');
    @endphp

    <div class="w-full space-y-3.5" x-data="{ viewMode: localStorage.getItem('mata_pelajaran_view_mode') || 'card' }"
        x-init="$watch('viewMode', val => localStorage.setItem('mata_pelajaran_view_mode', val))">

        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Data Mata Pelajaran</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">Manajemen struktur kurikulum, kelompok mata pelajaran, sub-materi, dan status keaktifan.</p>
            </div>

            @if (auth()->user()->can('matapelajaran.create') || auth()->user()->can('matapelajaran.store'))
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="btnCreateMatpel"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer shrink-0"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Mata Pelajaran</span>
                    </button>
                </div>
            @endif
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Mapel Utama</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalMapel, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-book text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Sub-Materi</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalSub, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-hierarchy text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Mapel Aktif</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalAktif, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-circle-check text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Non-Aktif</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalNonAktif, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-circle-x text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar & View Switcher --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('mata-pelajaran.index') }}" method="GET" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-2">
                <div class="relative flex-1 min-w-0">
                    <i class="ti ti-search text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="nama_matpel" value="{{ Request('nama_matpel') }}"
                        placeholder="Cari Mata Pelajaran atau Kode Mapel..."
                        class="w-full h-[34px] pl-8 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                    @if(!empty(Request('nama_matpel')))
                        <a href="{{ route('mata-pelajaran.index', array_filter(request()->except('nama_matpel'))) }}" title="Hapus pencarian"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                            <i class="ti ti-x text-[11px]"></i>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 lg:flex items-center gap-2 shrink-0">
                    @if ($isSuperAdmin)
                        <div class="relative lg:w-48">
                            <select name="kode_unit" onchange="this.form.submit()"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border {{ $needSelectUnit ? 'border-amber-400 bg-amber-50/40' : 'border-slate-200 bg-white' }} text-xs font-semibold text-slate-700 appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">-- Pilih Unit --</option>
                                @foreach ($units as $u)
                                    <option value="{{ $u->kode_unit }}" {{ ($selectedUnit ?? Request('kode_unit')) == $u->kode_unit ? 'selected' : '' }}>
                                        {{ $u->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif

                    <div class="relative lg:w-40">
                        <select name="kelompok"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Kelompok</option>
                            <option value="A" {{ Request('kelompok') == 'A' ? 'selected' : '' }}>Kelompok A</option>
                            <option value="B" {{ Request('kelompok') == 'B' ? 'selected' : '' }}>Kelompok B</option>
                            <option value="C" {{ Request('kelompok') == 'C' ? 'selected' : '' }}>Kelompok C</option>
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between lg:justify-end gap-2 shrink-0">
                    <div class="flex items-center gap-1.5">
                        <button type="submit"
                            class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-search text-xs"></i>
                            <span>Cari</span>
                        </button>
                        @if($hasFilter)
                            <a href="{{ route('mata-pelajaran.index') }}" title="Reset semua filter"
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
            @forelse ($matapelajaran as $mp)
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-300/80 hover:shadow-sm transition-all p-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                <i class="ti ti-book text-lg" style="color: {{ $themeColor1 }};"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="text-[13px] font-bold text-slate-800 truncate">{{ $mp->nama_matpel }}</h3>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        Kelompok {{ $mp->kelompok }}
                                    </span>
                                    @if ($mp->aktif)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <i class="ti ti-check text-[10px]"></i> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                            <i class="ti ti-x text-[10px]"></i> Non-Aktif
                                        </span>
                                    @endif
                                    @if(count($mp->children) > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                            {{ count($mp->children) }} Sub-Materi
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span class="font-mono font-semibold text-slate-600">Kode: {{ $mp->kode_matpel }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>Urutan <strong class="text-slate-700">#{{ $mp->urutan }}</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1.5 shrink-0 sm:pl-3 sm:border-l sm:border-slate-100">
                            @can('matapelajaran.edit')
                                <button type="button"
                                    class="btnEditMatpel h-7 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                    data-id="{{ Crypt::encrypt($mp->id) }}">
                                    <i class="ti ti-edit text-xs"></i>
                                    <span>Edit</span>
                                </button>
                            @endcan
                            @can('matapelajaran.delete')
                                <form method="POST" action="{{ route('mata-pelajaran.delete', Crypt::encrypt($mp->id)) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        class="btn-delete-matpel h-7 px-2.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                        data-nama="{{ $mp->nama_matpel }}"
                                        data-kode="{{ $mp->kode_matpel }}"
                                        data-children="{{ count($mp->children) }}">
                                        <i class="ti ti-trash text-xs"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>

                    @if(count($mp->children) > 0)
                        <div class="mt-2.5 pt-2.5 border-t border-slate-100 pl-3 sm:pl-12 space-y-1.5">
                            @foreach ($mp->children as $child)
                                <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg bg-slate-50/80 border border-slate-200/60">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <i class="ti ti-corner-down-right text-emerald-600 text-xs shrink-0"></i>
                                        <span class="font-mono text-[10px] font-bold text-slate-600 bg-white px-1.5 py-0.5 rounded border border-slate-200/80 shrink-0">
                                            {{ $child->kode_matpel }}
                                        </span>
                                        <span class="text-xs font-semibold text-slate-700 truncate">{{ $child->nama_matpel }}</span>
                                        <span class="text-[10px] text-slate-400 hidden sm:inline">#{{ $child->urutan }}</span>
                                        @if(!$child->aktif)
                                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-rose-50 text-rose-600 border border-rose-200/70">Non-Aktif</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        @can('matapelajaran.edit')
                                            <button type="button" title="Edit Sub-Materi"
                                                class="btnEditMatpel w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                data-id="{{ Crypt::encrypt($child->id) }}">
                                                <i class="ti ti-edit text-[11px]"></i>
                                            </button>
                                        @endcan
                                        @can('matapelajaran.delete')
                                            <form method="POST" action="{{ route('mata-pelajaran.delete', Crypt::encrypt($child->id)) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus Sub-Materi"
                                                    class="btn-delete-matpel w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    data-nama="{{ $child->nama_matpel }}"
                                                    data-kode="{{ $child->kode_matpel }}"
                                                    data-children="0">
                                                    <i class="ti ti-trash text-[11px]"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl {{ $needSelectUnit ? 'bg-amber-50 text-amber-500' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center mx-auto mb-2.5">
                        <i class="ti {{ $needSelectUnit ? 'ti-building' : 'ti-book-off' }} text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">
                        {{ $needSelectUnit ? 'Silakan Pilih Unit Terlebih Dahulu' : 'Belum Ada Data Mata Pelajaran' }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ $needSelectUnit ? 'Pilih unit pendidikan pada filter di atas untuk menampilkan daftar mata pelajaran.' : 'Silakan tambahkan struktur mata pelajaran baru melalui tombol Tambah Mata Pelajaran.' }}
                    </p>
                </div>
            @endforelse
        </div>

        {{-- 4B. Table View --}}
        <div x-show="viewMode === 'table'" x-cloak class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="7" class="px-3.5 py-2 border-b border-white/15">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-book text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Mata Pelajaran</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $totalMapel }} Mapel Utama</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3 w-28">Kode</th>
                            <th class="py-1.5 px-3">Nama Mata Pelajaran</th>
                            <th class="py-1.5 px-3 w-28 text-center">Kelompok</th>
                            <th class="py-1.5 px-3 w-20 text-center">Urutan</th>
                            <th class="py-1.5 px-3 w-24 text-center">Status</th>
                            <th class="py-1.5 px-3 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($matapelajaran as $mp)
                            <tr class="hover:bg-slate-50/80 transition-colors bg-slate-50/30">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold">
                                        {{ $mp->kode_matpel }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-bold text-slate-800">{{ $mp->nama_matpel }}</span>
                                        @if(count($mp->children) > 0)
                                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                                {{ count($mp->children) }} Sub
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-600">Kelompok {{ $mp->kelompok }}</td>
                                <td class="py-1.5 px-3 text-center font-mono font-bold text-slate-600">#{{ $mp->urutan }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($mp->aktif)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <i class="ti ti-check text-[10px]"></i> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                            <i class="ti ti-x text-[10px]"></i> Non-Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        @can('matapelajaran.edit')
                                            <button type="button" title="Edit Mata Pelajaran"
                                                class="btnEditMatpel w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                data-id="{{ Crypt::encrypt($mp->id) }}">
                                                <i class="ti ti-edit text-xs"></i>
                                            </button>
                                        @endcan
                                        @can('matapelajaran.delete')
                                            <form method="POST" action="{{ route('mata-pelajaran.delete', Crypt::encrypt($mp->id)) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Hapus Mata Pelajaran"
                                                    class="btn-delete-matpel w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    data-nama="{{ $mp->nama_matpel }}"
                                                    data-kode="{{ $mp->kode_matpel }}"
                                                    data-children="{{ count($mp->children) }}">
                                                    <i class="ti ti-trash text-xs"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>

                            @foreach ($mp->children as $child)
                                <tr class="hover:bg-slate-50/80 transition-colors bg-white">
                                    <td class="py-1.5 px-3 text-center text-slate-300"><i class="ti ti-point text-xs"></i></td>
                                    <td class="py-1.5 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-50 text-slate-500 border border-slate-200/70 font-mono text-[10px] font-bold">
                                            {{ $child->kode_matpel }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 px-3 pl-7">
                                        <div class="flex items-center gap-1.5">
                                            <i class="ti ti-corner-down-right text-emerald-600 text-xs shrink-0"></i>
                                            <span class="font-semibold text-slate-700">{{ $child->nama_matpel }}</span>
                                        </div>
                                    </td>
                                    <td class="py-1.5 px-3 text-center text-slate-500">Kelompok {{ $child->kelompok }}</td>
                                    <td class="py-1.5 px-3 text-center font-mono text-slate-500">#{{ $child->urutan }}</td>
                                    <td class="py-1.5 px-3 text-center">
                                        @if ($child->aktif)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                                <i class="ti ti-check text-[10px]"></i> Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                                <i class="ti ti-x text-[10px]"></i> Non-Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-3">
                                        <div class="flex items-center justify-center gap-1">
                                            @can('matapelajaran.edit')
                                                <button type="button" title="Edit Sub-Materi"
                                                    class="btnEditMatpel w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    data-id="{{ Crypt::encrypt($child->id) }}">
                                                    <i class="ti ti-edit text-xs"></i>
                                                </button>
                                            @endcan
                                            @can('matapelajaran.delete')
                                                <form method="POST" action="{{ route('mata-pelajaran.delete', Crypt::encrypt($child->id)) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" title="Hapus Sub-Materi"
                                                        class="btn-delete-matpel w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                        data-nama="{{ $child->nama_matpel }}"
                                                        data-kode="{{ $child->kode_matpel }}"
                                                        data-children="0">
                                                        <i class="ti ti-trash text-xs"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    <i class="ti {{ $needSelectUnit ? 'ti-building text-amber-500' : 'ti-book-off' }} text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">
                                        {{ $needSelectUnit ? 'Silakan pilih unit pendidikan pada filter di atas terlebih dahulu.' : 'Belum ada data mata pelajaran.' }}
                                    </span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-modal-form id="modalMatpel" size="modal-lg" show="loadmodalMatpel" title="" icon="ti ti-book" />
@endsection

@push('myscript')
<script>
    $(function() {
        function loadingModal() {
            $("#loadmodalMatpel").html(`
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-8 h-8 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mb-2"></div>
                    <p class="text-xs font-semibold text-slate-500">Memuat formulir...</p>
                </div>
            `);
        }

        $("#btnCreateMatpel").click(function() {
            loadingModal();
            $('#modalMatpel').modal("show");
            $("#modalMatpel").find(".modal-title").text("Tambah Mata Pelajaran");
            $("#loadmodalMatpel").load("{{ route('mata-pelajaran.create') }}");
        });

        $(document).on('click', '.btnEditMatpel', function() {
            const id = $(this).data('id');
            loadingModal();
            $('#modalMatpel').modal("show");
            $("#modalMatpel").find(".modal-title").text("Edit Mata Pelajaran");
            $("#loadmodalMatpel").load(`/mata-pelajaran/${id}/edit`);
        });

        $(document).on('click', '.btn-delete-matpel', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'mata pelajaran ini';
            const kode = $(this).data('kode') || '';
            const childrenCount = parseInt($(this).data('children') || 0);

            let extra = '';
            if (childrenCount > 0) {
                extra = `<div class="mt-2 p-2 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">Perhatian: ${childrenCount} sub-materi di bawahnya juga akan ikut terhapus!</div>`;
            }

            window.showDeleteConfirm({
                title: 'Hapus Mata Pelajaran?',
                html: `Data <strong class="text-slate-800">${nama}</strong>${kode ? ` (${kode})` : ''} akan dihapus permanen.${extra}`,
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
