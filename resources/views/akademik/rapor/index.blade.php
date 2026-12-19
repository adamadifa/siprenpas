@extends('layouts.app')
@section('titlepage', 'Penilaian Pembelajaran')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $totalRombel = count($jadwalGrouped);
        $totalTerkirim = $jadwalGrouped->filter(fn($d) => ($d->status_penilaian ?? 'draft') == 'terkirim')->count();
        $totalDraft = $totalRombel - $totalTerkirim;
        $taLabel = $semuaTa->firstWhere('kode_ta', $selectedKodeTa)->tahun_ajaran ?? '-';
        $hasFilter = request('kode_unit') || (request('semester') && request('semester') != '1') || (request('kode_ta') && request('kode_ta') != ($activeTa->kode_ta ?? ''));
    @endphp

    <div class="w-full space-y-3.5" x-data="{ viewMode: localStorage.getItem('rapor_view_mode') || 'card' }"
        x-init="$watch('viewMode', val => localStorage.setItem('rapor_view_mode', val))">

        {{-- 1. Header --}}
        <div>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Penilaian Pembelajaran &amp; Rapor</h1>
            <p class="text-[11px] font-medium text-slate-400 mt-1">
                Manajemen bobot, asesmen sumatif &amp; SAS, serta status sinkronisasi rapor (TA <strong class="text-slate-600">{{ $taLabel }}</strong> &bull; Semester <strong class="text-slate-600">{{ $selectedSemester == 1 ? 'Ganjil' : 'Genap' }}</strong>).
            </p>
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-3 divide-x divide-white/15">
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Rombel</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalRombel, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-clipboard-text text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Terkirim ke Rapor</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalTerkirim, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-circle-check text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Draft / Belum Kirim</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalDraft, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-clock text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar & View Switcher --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('rapor.index') }}" method="GET" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-2">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 flex-1 min-w-0">
                    <div class="relative">
                        <select name="kode_ta"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            @foreach ($semuaTa as $ta)
                                <option value="{{ $ta->kode_ta }}" {{ $selectedKodeTa == $ta->kode_ta ? 'selected' : '' }}>
                                    {{ $ta->tahun_ajaran }} {{ $ta->status == 1 ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="semester"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="1" {{ $selectedSemester == 1 ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="2" {{ $selectedSemester == 2 ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    @if ((auth()->user()->kode_unit == 'U06' || auth()->user()->hasRole('super admin')) && !auth()->user()->hasRole('guru'))
                        <div class="relative">
                            <select name="kode_unit"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">Semua Unit</option>
                                @foreach ($units as $u)
                                    <option value="{{ $u->kode_unit }}" {{ request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                                        {{ $u->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between lg:justify-end gap-2 shrink-0">
                    <div class="flex items-center gap-1.5">
                        <button type="submit"
                            class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-search text-xs"></i>
                            <span>Terapkan</span>
                        </button>
                        @if($hasFilter)
                            <a href="{{ route('rapor.index') }}" title="Reset semua filter"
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
            @forelse ($jadwalGrouped as $d)
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-300/80 hover:shadow-sm transition-all p-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                <i class="ti ti-books text-lg" style="color: {{ $themeColor1 }};"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="text-[13px] font-bold text-slate-800 truncate">{{ $d->mapel->nama_matpel ?? '-' }}</h3>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                        Kelas {{ $d->kelas->nama_kelas ?? '-' }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $d->unit->nama_unit ?? '-' }}
                                    </span>
                                    @if(($d->status_penilaian ?? 'draft') == 'terkirim')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <i class="ti ti-circle-check text-[10px]"></i> Terkirim
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200/80">
                                            <i class="ti ti-clock text-[10px]"></i> Draft
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span>Guru: <strong class="text-slate-700">{{ $d->guru->karyawan->nama_lengkap ?? ($d->guru->nama_guru ?? '-') }}</strong></span>
                                    @if(!empty($d->mapel->kelompok))
                                        <span class="text-slate-300">&bull;</span>
                                        <span>Kelompok {{ $d->mapel->kelompok }}</span>
                                    @endif
                                    <span class="text-slate-300">&bull;</span>
                                    <span>TA {{ $d->tahunAjaran->tahun_ajaran ?? '-' }} (Sem. {{ $d->semester == 1 ? 'Ganjil' : 'Genap' }})</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end shrink-0 sm:pl-3 sm:border-l sm:border-slate-100">
                            <a href="{{ route('penilaian.index', $d->id) }}"
                                class="h-7 px-3 rounded-lg text-white text-[11px] font-bold hover:opacity-90 transition-all inline-flex items-center gap-1"
                                style="background-color: {{ $themeColor1 }};">
                                <i class="ti ti-chart-bar text-xs"></i>
                                <span>Kelola Nilai</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                        <i class="ti ti-clipboard-off text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Belum Ada Rombel Penilaian</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Tidak ditemukan jadwal mata pelajaran aktif untuk dinilai pada periode ini.</p>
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
                                        <i class="ti ti-clipboard-text text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Rombel Penilaian Mata Pelajaran</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $totalRombel }} Rombel</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3">Mata Pelajaran</th>
                            <th class="py-1.5 px-3 w-36">Kelas &amp; Unit</th>
                            <th class="py-1.5 px-3">Guru Pengampu</th>
                            <th class="py-1.5 px-3 w-32 text-center">Tahun &amp; Sem.</th>
                            <th class="py-1.5 px-3 w-32 text-center">Status</th>
                            <th class="py-1.5 px-3 w-28 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($jadwalGrouped as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3">
                                    <div class="font-bold text-slate-800">{{ $d->mapel->nama_matpel ?? '-' }}</div>
                                    @if(!empty($d->mapel->kelompok))
                                        <span class="text-[10px] text-slate-500">Kelompok {{ $d->mapel->kelompok }}</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70 inline-block">
                                        Kelas {{ $d->kelas->nama_kelas ?? '-' }}
                                    </span>
                                    <div class="text-[10px] text-slate-500 mt-0.5">{{ $d->unit->nama_unit ?? '-' }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-semibold text-slate-700">{{ $d->guru->karyawan->nama_lengkap ?? ($d->guru->nama_guru ?? '-') }}</div>
                                    @if(!empty($d->guru->karyawan->npp))
                                        <div class="text-[10px] font-mono text-slate-400">NPP: {{ $d->guru->karyawan->npp }}</div>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        Sem. {{ $d->semester == 1 ? 'Ganjil' : 'Genap' }}
                                    </span>
                                    <div class="text-[10px] font-mono text-slate-500 mt-0.5">{{ $d->tahunAjaran->tahun_ajaran ?? '-' }}</div>
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if(($d->status_penilaian ?? 'draft') == 'terkirim')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <i class="ti ti-circle-check text-[10px]"></i> Terkirim
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200/80">
                                            <i class="ti ti-clock text-[10px]"></i> Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <a href="{{ route('penilaian.index', $d->id) }}"
                                        class="h-7 px-2.5 rounded-lg text-white text-[11px] font-bold hover:opacity-90 transition-all inline-flex items-center gap-1"
                                        style="background-color: {{ $themeColor1 }};">
                                        <i class="ti ti-chart-bar text-xs"></i>
                                        <span>Kelola</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-clipboard-off text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada rombel penilaian.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
