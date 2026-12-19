@extends('layouts.app')
@section('titlepage', 'Progress Rapor Siswa')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $isAdminOrSuper = auth()->user()->hasAnyRole(['super admin', 'admin', 'admin unit', 'admin tu']);
        $canViewRaporKelas = $isAdminOrSuper || (isset($isWaliKelas) && $isWaliKelas);
        $canViewEkskul = $isAdminOrSuper || (isset($isKoordinator) && $isKoordinator);

        $totalClasses = $classes->count();
        $totalStudentsAll = $classes->sum('siswa_count');
        $avgProgress = $totalClasses > 0 ? round($classes->avg('progress')) : 0;
        $completedClassesCount = $classes->where('progress', 100)->count();
    @endphp

    <div class="w-full space-y-2.5">
        {{-- 1. Header --}}
        <div>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Progress Rapor Siswa</h1>
            <p class="text-[11px] font-medium text-slate-400 mt-1">
                Monitoring pengisian nilai rapor kelas &amp; pengelolaan kegiatan ekstrakurikuler (TA <strong class="text-slate-600">{{ $activeTa->tahun_ajaran ?? '-' }}</strong> &bull; Sem. <strong class="text-slate-600">{{ $selectedSemester }}</strong>).
            </p>
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Total Rombel</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $totalClasses }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-chalkboard text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Total Santri</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ number_format($totalStudentsAll, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-users text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Progress Nilai</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $avgProgress }}%</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-chart-pie text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Kelas Tuntas (100%)</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $completedClassesCount }} <span class="text-[11px] font-semibold text-white/75">/ {{ $totalClasses }}</span></p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-award text-sm text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('rapor-siswa.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center gap-2">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 flex-1 min-w-0">
                    <div class="relative">
                        <select name="kode_ta" id="filter_kode_ta"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">-- Tahun Ajaran --</option>
                            @foreach ($semuaTa as $ta)
                                <option value="{{ $ta->kode_ta }}" {{ $selectedKodeTa == $ta->kode_ta ? 'selected' : '' }}>
                                    {{ $ta->tahun_ajaran }} {{ $ta->status == 1 ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="semester" id="filter_semester"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="1" {{ $selectedSemester == 1 ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="2" {{ $selectedSemester == 2 ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="tingkat" id="tingkat"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Tingkat</option>
                            @foreach ($tingkats as $t)
                                <option value="{{ $t }}" {{ $selectedTingkat == $t ? 'selected' : '' }}>Tingkat {{ $t }}</option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="kode_kelas" id="kode_kelas"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Kelas</option>
                            @foreach ($kelasDropdown as $kd)
                                <option value="{{ $kd->kode_kelas }}" {{ $selectedKodeKelas == $kd->kode_kelas ? 'selected' : '' }}>{{ $kd->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    @if (auth()->user()->kode_unit == 'U06' && !auth()->user()->hasRole('guru'))
                        <div class="relative">
                            <select name="kode_unit" id="kode_unit"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">Semua Unit</option>
                                @foreach ($units as $u)
                                    <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                                        {{ $u->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="submit"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-filter text-xs"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('rapor-siswa.index') }}" title="Reset Filter"
                        class="h-[34px] w-[34px] rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                        <i class="ti ti-refresh text-xs"></i>
                    </a>
                </div>
            </form>
        </div>

        {{-- 4. Tabbed Content Container --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            {{-- Tab Navigation --}}
            <div class="px-3 pt-2 flex border-b border-white/15 gap-1.5 overflow-x-auto text-white" style="background-color: {{ $themeColor1 }};">
                @if($canViewRaporKelas)
                    <button type="button" id="tabBtnProgressKelas"
                        class="tab-button px-3 py-1.5 text-[11px] font-bold bg-white text-slate-800 rounded-t-lg inline-flex items-center gap-1.5 transition cursor-pointer">
                        <i class="ti ti-chart-bar text-xs"></i>
                        <span>Monitoring Rapor Kelas</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 text-slate-700 tab-badge">{{ $classes->count() }}</span>
                    </button>
                @endif

                @if($canViewEkskul)
                    <button type="button" id="tabBtnEkskul"
                        class="tab-button px-3 py-1.5 text-[11px] font-semibold {{ !$canViewRaporKelas ? 'bg-white text-slate-800 font-bold' : 'bg-white/15 text-white/90 hover:bg-white/25' }} rounded-t-lg inline-flex items-center gap-1.5 transition cursor-pointer">
                        <i class="ti ti-books text-xs"></i>
                        <span>Ekstrakurikuler</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold {{ !$canViewRaporKelas ? 'bg-slate-100 text-slate-700' : 'bg-white/20 text-white' }} tab-badge">{{ $ekstrakurikuler->count() }}</span>
                    </button>
                @endif
            </div>

            {{-- TAB 1: MONITORING RAPOR KELAS --}}
            @if($canViewRaporKelas)
                <div id="tabPanelProgressKelas" class="tab-panel block">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="classesTable">
                            <thead>
                                <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                    <th colspan="9" class="px-3 py-1.5 border-b border-white/15">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                            <div class="flex items-center gap-1.5">
                                                <i class="ti ti-chalkboard text-xs text-white/90"></i>
                                                <span class="text-xs font-extrabold tracking-wide">Daftar Progress Nilai Rapor Per Kelas</span>
                                            </div>
                                            <div class="relative w-full sm:w-52">
                                                <i class="ti ti-search text-slate-400 text-xs absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                                <input type="text" id="searchClassInput" placeholder="Cari kelas / wali..."
                                                    class="w-full h-[26px] pl-7 pr-2.5 rounded-lg bg-white text-slate-800 text-[11px] font-medium placeholder:text-slate-400 focus:outline-none">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                    <th class="py-1 px-2.5 w-10 text-center">No</th>
                                    <th class="py-1 px-2.5">Kelas</th>
                                    <th class="py-1 px-2.5">Unit</th>
                                    <th class="py-1 px-2.5">Wali Kelas</th>
                                    <th class="py-1 px-2.5 text-center">Siswa</th>
                                    <th class="py-1 px-2.5 text-center">Mapel</th>
                                    <th class="py-1 px-2.5 w-44">Progress</th>
                                    <th class="py-1 px-2.5 text-center">Status</th>
                                    <th class="py-1 px-2.5 w-20 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px]">
                                @forelse ($classes as $index => $class)
                                    <tr class="hover:bg-slate-50/80 transition-colors class-row">
                                        <td class="py-1 px-2.5 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                        <td class="py-1 px-2.5 font-bold text-slate-800 class-name">{{ $class->nama_kelas }}</td>
                                        <td class="py-1 px-2.5 text-slate-600 font-medium">{{ $class->unit->nama_unit ?? '-' }}</td>
                                        <td class="py-1 px-2.5 font-medium text-slate-700 wali-name">{{ $class->waliKelas->nama_guru ?? 'Belum Ditentukan' }}</td>
                                        <td class="py-1 px-2.5 text-center font-semibold text-slate-700">{{ $class->siswa_count }}</td>
                                        <td class="py-1 px-2.5 text-center font-mono font-bold text-slate-700">{{ $class->completed_subjects }}/{{ $class->total_subjects }}</td>
                                        <td class="py-1 px-2.5">
                                            <div class="flex items-center gap-1.5">
                                                <div class="flex-1 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="h-full rounded-full {{ $class->progress == 100 ? 'bg-emerald-500' : ($class->progress >= 50 ? 'bg-sky-500' : 'bg-amber-500') }}" style="width: {{ $class->progress }}%"></div>
                                                </div>
                                                <span class="text-[10px] font-bold min-w-7 text-right {{ $class->progress == 100 ? 'text-emerald-600' : ($class->progress >= 50 ? 'text-sky-600' : 'text-amber-600') }}">{{ $class->progress }}%</span>
                                            </div>
                                        </td>
                                        <td class="py-1 px-2.5 text-center">
                                            @if($class->progress == 100)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Selesai</span>
                                            @elseif($class->progress > 0)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">Berjalan</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">Belum</span>
                                            @endif
                                        </td>
                                        <td class="py-1 px-2.5 text-center">
                                            <a href="{{ route('rapor-siswa.show', $class->kode_kelas) }}"
                                                class="h-6 px-2 rounded-md text-white text-[10px] font-bold hover:opacity-90 transition-all inline-flex items-center gap-1"
                                                style="background-color: {{ $themeColor1 }};">
                                                <i class="ti ti-eye text-[11px]"></i>
                                                <span>Detail</span>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="py-8 text-center text-slate-400">
                                            <i class="ti ti-school-off text-2xl block mb-1"></i>
                                            <span class="text-xs font-medium">Tidak ada data kelas ditemukan.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- TAB 2: EKSTRAKURIKULER --}}
            @if($canViewEkskul)
                <div id="tabPanelEkskul" class="tab-panel {{ !$canViewRaporKelas ? 'block' : 'hidden' }}">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="ekskulTable">
                            <thead>
                                <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                    <th colspan="6" class="px-3.5 py-2 border-b border-white/15">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <i class="ti ti-books text-sm text-white/90"></i>
                                                <span class="text-xs font-extrabold tracking-wide">Daftar Kegiatan Ekstrakurikuler</span>
                                            </div>
                                            @if($isAdminOrSuper)
                                                <button type="button" id="btnOpenAddEkskul"
                                                    class="h-7 px-2.5 rounded-lg bg-white text-slate-800 hover:bg-slate-100 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer">
                                                    <i class="ti ti-plus text-xs"></i>
                                                    <span>Tambah Ekstrakurikuler</span>
                                                </button>
                                            @endif
                                        </div>
                                    </th>
                                </tr>
                                <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                    <th class="py-1.5 px-3 w-12 text-center">No</th>
                                    <th class="py-1.5 px-3">Nama Ekstrakurikuler</th>
                                    <th class="py-1.5 px-3">Unit / Jenjang</th>
                                    <th class="py-1.5 px-3">Koordinator</th>
                                    <th class="py-1.5 px-3 text-center">Tahun Ajaran</th>
                                    <th class="py-1.5 px-3 w-28 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($ekstrakurikuler as $index => $ekskul)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                        <td class="py-1.5 px-3 font-bold text-slate-800">{{ $ekskul->nama_ekstrakurikuler }}</td>
                                        <td class="py-1.5 px-3">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                                {{ $ekskul->unit->nama_unit ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="py-1.5 px-3 font-medium text-slate-700">{{ $ekskul->guru->nama_guru ?? '-' }}</td>
                                        <td class="py-1.5 px-3 text-center font-mono text-slate-600">{{ $ekskul->tahunAjaran->tahun_ajaran ?? '-' }}</td>
                                        <td class="py-1.5 px-3">
                                            <div class="flex items-center justify-center gap-1">
                                                <a href="{{ route('rapor-siswa.ekskul.nilai', $ekskul->id) }}" title="Input Nilai & Siswa"
                                                    class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 border border-sky-200/70 inline-flex items-center justify-center transition-colors">
                                                    <i class="ti ti-users text-xs"></i>
                                                </a>
                                                @if($isAdminOrSuper)
                                                    <button type="button" title="Edit Ekstrakurikuler"
                                                        class="btn-edit-ekskul w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                        data-id="{{ $ekskul->id }}"
                                                        data-nama="{{ $ekskul->nama_ekstrakurikuler }}"
                                                        data-unit="{{ $ekskul->kode_unit }}"
                                                        data-guru="{{ $ekskul->guru_id }}">
                                                        <i class="ti ti-edit text-xs"></i>
                                                    </button>
                                                    <form action="{{ route('rapor-siswa.ekskul.destroy', $ekskul->id) }}" method="POST" class="inline form-delete-ekskul">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" title="Hapus"
                                                            class="btn-delete-ekskul w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                            data-nama="{{ $ekskul->nama_ekstrakurikuler }}">
                                                            <i class="ti ti-trash text-xs"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400">
                                            <i class="ti ti-books-off text-2xl block mb-1"></i>
                                            <span class="text-xs font-medium">Belum ada data ekstrakurikuler.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Add & Edit Ekskul --}}
    @if($isAdminOrSuper)
        <div id="modalAddEkskul" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-slate-200">
                <div class="px-5 py-3.5 text-white flex items-center justify-between" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-plus text-base"></i>
                        <h3 class="font-bold text-sm text-white mb-0">Tambah Ekstrakurikuler</h3>
                    </div>
                    <button type="button" class="btn-close-modal text-white/80 hover:text-white cursor-pointer"><i class="ti ti-x text-base"></i></button>
                </div>

                <form action="{{ route('rapor-siswa.ekskul.store') }}" method="POST" id="formAddEkskul" autocomplete="off" novalidate>
                    @csrf
                    <input type="hidden" name="kode_ta" value="{{ $selectedKodeTa }}">
                    <div class="p-4 space-y-3">
                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Ekstrakurikuler <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-award text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text" name="nama_ekstrakurikuler" required placeholder="Contoh: Pramuka, PMR, Futsal"
                                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Unit / Jenjang <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-school text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <select name="kode_unit" required
                                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                    <option value="">-- Pilih Unit --</option>
                                    @foreach ($units as $u)
                                        <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>{{ $u->nama_unit }}</option>
                                    @endforeach
                                </select>
                                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Koordinator (Guru) <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-user-star text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <select name="guru_id" required
                                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                    <option value="">-- Pilih Koordinator Guru --</option>
                                    @foreach ($gurus as $g)
                                        <option value="{{ $g->id }}">{{ $g->nama_guru }}</option>
                                    @endforeach
                                </select>
                                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" class="btn-close-modal h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer">Batal</button>
                        <button type="submit" id="btnSaveAddEkskul"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-device-floppy text-sm"></i><span>Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="modalEditEkskul" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-slate-200">
                <div class="px-5 py-3.5 text-white flex items-center justify-between" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-edit text-base"></i>
                        <h3 class="font-bold text-sm text-white mb-0">Edit Ekstrakurikuler</h3>
                    </div>
                    <button type="button" class="btn-close-modal text-white/80 hover:text-white cursor-pointer"><i class="ti ti-x text-base"></i></button>
                </div>

                <form action="" method="POST" id="formEditEkskul" autocomplete="off" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="p-4 space-y-3">
                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Ekstrakurikuler <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-award text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text" name="nama_ekstrakurikuler" id="edit_nama_ekstrakurikuler" required
                                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors">
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Unit / Jenjang <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-school text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <select name="kode_unit" id="edit_kode_unit" required
                                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                    <option value="">-- Pilih Unit --</option>
                                    @foreach ($units as $u)
                                        <option value="{{ $u->kode_unit }}">{{ $u->nama_unit }}</option>
                                    @endforeach
                                </select>
                                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Koordinator (Guru) <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-user-star text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <select name="guru_id" id="edit_guru_id" required
                                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                    <option value="">-- Pilih Koordinator Guru --</option>
                                    @foreach ($gurus as $g)
                                        <option value="{{ $g->id }}">{{ $g->nama_guru }}</option>
                                    @endforeach
                                </select>
                                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" class="btn-close-modal h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer">Batal</button>
                        <button type="submit" id="btnSaveEditEkskul"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-device-floppy text-sm"></i><span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @push('myscript')
    <script>
        $(function() {
            function switchTab(tabId) {
                $('.tab-button').removeClass('bg-white text-slate-800 font-bold').addClass('bg-white/15 text-white/90 hover:bg-white/25 font-semibold');
                $('.tab-button .tab-badge').removeClass('bg-slate-100 text-slate-700').addClass('bg-white/20 text-white');
                $('.tab-panel').addClass('hidden').removeClass('block');

                const $targetBtn = tabId === 'ekskul' ? $('#tabBtnEkskul') : $('#tabBtnProgressKelas');
                const $targetPanel = tabId === 'ekskul' ? $('#tabPanelEkskul') : $('#tabPanelProgressKelas');

                $targetBtn.removeClass('bg-white/15 text-white/90 hover:bg-white/25 font-semibold').addClass('bg-white text-slate-800 font-bold');
                $targetBtn.find('.tab-badge').removeClass('bg-white/20 text-white').addClass('bg-slate-100 text-slate-700');
                $targetPanel.removeClass('hidden').addClass('block');
                localStorage.setItem('activeTabRaporSiswa', tabId === 'ekskul' ? 'ekskul' : 'progress');
            }

            $('#tabBtnProgressKelas').on('click', () => switchTab('progress'));
            $('#tabBtnEkskul').on('click', () => switchTab('ekskul'));

            if (localStorage.getItem('activeTabRaporSiswa') === 'ekskul' && $('#tabBtnEkskul').length > 0) {
                switchTab('ekskul');
            }

            $('#searchClassInput').on('keyup', function() {
                const val = $(this).val().toLowerCase();
                $('#classesTable tbody tr.class-row').filter(function() {
                    const name = $(this).find('.class-name').text().toLowerCase();
                    const wali = $(this).find('.wali-name').text().toLowerCase();
                    $(this).toggle(name.indexOf(val) > -1 || wali.indexOf(val) > -1);
                });
            });

            function updateKelasDropdown() {
                let kode_unit = $('#kode_unit').val();
                const tingkat = $('#tingkat').val();
                const kode_ta = "{{ $selectedKodeTa }}";
                if ($('#kode_unit').length === 0 || !kode_unit) {
                    kode_unit = "{{ auth()->user()->kode_unit }}";
                }
                if (kode_unit) {
                    $.ajax({
                        url: "{{ route('jadwal-pelajaran.get-data-by-unit') }}",
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}", kode_unit: kode_unit, kode_ta: kode_ta },
                        success: function(res) {
                            let opt = '<option value="">Semua Kelas</option>';
                            res.kelas.forEach(function(item) {
                                if (!tingkat || item.tingkat == tingkat) {
                                    opt += `<option value="${item.kode_kelas}" ${"{{ $selectedKodeKelas }}" == item.kode_kelas ? 'selected' : ''}>${item.nama_kelas}</option>`;
                                }
                            });
                            $('#kode_kelas').html(opt);
                        }
                    });
                }
            }

            $(document).on('change', '#kode_unit, #tingkat', updateKelasDropdown);

            function clearErr(el) {
                $(el).removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
                $(el).closest('.relative').find('i, svg').first().removeClass('text-rose-500').addClass('text-slate-400');
                $(el).closest('.field-group').find('.field-error-msg').remove();
            }

            function setErr(el, msg) {
                $(el).addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
                $(el).closest('.relative').find('i, svg').first().removeClass('text-slate-400').addClass('text-rose-500');
                const $g = $(el).closest('.field-group');
                $g.find('.field-error-msg').remove();
                $g.append(`<p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1 mb-0"><svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span>${msg}</span></p>`);
            }

            function bindEkskulValidation($form, $btn) {
                const rules = {
                    'nama_ekstrakurikuler': 'Nama ekstrakurikuler wajib diisi.',
                    'kode_unit': 'Unit / jenjang wajib dipilih.',
                    'guru_id': 'Koordinator guru wajib dipilih.'
                };
                $form.find('input, select').on('input change', function() { clearErr(this); });
                $form.on('submit', function(e) {
                    let $firstErr = null;
                    Object.keys(rules).forEach(function(name) {
                        const $el = $form.find(`[name="${name}"]`);
                        if ($el.length && !String($el.val() || '').trim()) {
                            setErr($el, rules[name]);
                            if (!$firstErr) $firstErr = $el;
                        }
                    });
                    if ($firstErr) {
                        e.preventDefault();
                        $firstErr.focus();
                        return false;
                    }
                    $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
                });
            }

            bindEkskulValidation($('#formAddEkskul'), $('#btnSaveAddEkskul'));
            bindEkskulValidation($('#formEditEkskul'), $('#btnSaveEditEkskul'));

            $('#btnOpenAddEkskul').on('click', () => $('#modalAddEkskul').removeClass('hidden'));
            $('.btn-edit-ekskul').on('click', function() {
                $('#formEditEkskul').attr('action', '/rapor-siswa/ekstrakurikuler/' + $(this).data('id'));
                $('#edit_nama_ekstrakurikuler').val($(this).data('nama'));
                $('#edit_kode_unit').val($(this).data('unit'));
                $('#edit_guru_id').val($(this).data('guru'));
                $('#modalEditEkskul').removeClass('hidden');
            });
            $('.btn-close-modal').on('click', () => $('#modalAddEkskul, #modalEditEkskul').addClass('hidden'));

            $(document).on('click', '.btn-delete-ekskul', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');
                const nama = $(this).data('nama') || 'ekstrakurikuler ini';
                window.showDeleteConfirm({
                    title: 'Hapus Ekstrakurikuler?',
                    html: `Data <strong class="text-slate-800">${nama}</strong> dan nilai anggotanya akan dihapus permanen.`,
                    confirmText: 'Ya, Hapus'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
    @endpush
@endsection
