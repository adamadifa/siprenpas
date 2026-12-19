@extends('layouts.app')
@section('titlepage', 'Detail Penilaian Siswa')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $rencanaSumatif = $rencanaPenilaian->where('kategori_penilaian', 'SUMATIF');
        $rencanaSas = $rencanaPenilaian->where('kategori_penilaian', 'SAS');
    @endphp

    <div class="w-full space-y-3.5">
        {{-- 1. Header --}}
        <div>
            <a href="{{ route('rapor-siswa.show', $jadwal->kode_kelas) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                <i class="ti ti-arrow-left text-xs"></i>
                <span>Kembali ke Detail Kelas</span>
            </a>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Detail Penilaian Siswa</h1>
            <p class="text-[11px] font-medium text-slate-400 mt-1">Pemantauan rincian capaian nilai siswa (Read-Only).</p>
        </div>

        {{-- 2. Info & Bobot Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Mata Pelajaran</p>
                    <p class="text-xs font-extrabold leading-tight mt-0.5 truncate">{{ $jadwal->mapel->nama_matpel ?? '-' }}</p>
                    <p class="text-[10px] text-white/75 mt-0.5">Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }}</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Guru Pengampu</p>
                    <p class="text-xs font-extrabold leading-tight mt-0.5 truncate">{{ $jadwal->guru->nama_guru ?? '-' }}</p>
                    <p class="text-[10px] text-white/75 mt-0.5">Semester {{ (($activeSemester->semester ?? $jadwal->semester) == 1) ? '1 (Ganjil)' : '2 (Genap)' }}</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Bobot Sumatif</p>
                    <p class="text-lg font-extrabold leading-tight mt-0.5">{{ $bobot->bobot_sumatif }}%</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Bobot SAS</p>
                    <p class="text-lg font-extrabold leading-tight mt-0.5">{{ $bobot->bobot_sas }}%</p>
                </div>
            </div>
        </div>

        {{-- 3. Tabbed Content --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-3 pt-2.5 flex border-b border-white/15 gap-1.5 overflow-x-auto text-white" style="background-color: {{ $themeColor1 }};">
                <button type="button" id="tabBtnRekap" class="tab-btn-detail px-4 py-2 text-xs font-bold bg-white text-slate-800 rounded-t-lg inline-flex items-center gap-1.5 transition cursor-pointer">
                    <i class="ti ti-chart-bar text-sm"></i><span>Rekapitulasi Rapor</span>
                </button>
                <button type="button" id="tabBtnSumatif" class="tab-btn-detail px-4 py-2 text-xs font-semibold bg-white/15 text-white/90 hover:bg-white/25 rounded-t-lg inline-flex items-center gap-1.5 transition cursor-pointer">
                    <i class="ti ti-notebook text-sm"></i><span>Rincian Sumatif</span>
                </button>
                <button type="button" id="tabBtnSas" class="tab-btn-detail px-4 py-2 text-xs font-semibold bg-white/15 text-white/90 hover:bg-white/25 rounded-t-lg inline-flex items-center gap-1.5 transition cursor-pointer">
                    <i class="ti ti-file-certificate text-sm"></i><span>Rincian SAS</span>
                </button>
            </div>

            <div class="px-3.5 py-2 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white border-b border-white/15" style="background-color: {{ $themeColor1 }};">
                <span class="text-[11px] font-medium text-white/80">Menampilkan nilai lengkap siswa untuk kelas dan semester aktif.</span>
                <div class="relative w-full sm:w-56">
                    <i class="ti ti-search text-slate-400 text-xs absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="searchInput" placeholder="Cari siswa atau NIS..."
                        class="w-full h-[28px] pl-7 pr-2.5 rounded-lg bg-white text-slate-800 text-[11px] font-medium placeholder:text-slate-400 focus:outline-none">
                </div>
            </div>

            {{-- PANEL 1: REKAPITULASI --}}
            <div id="tabPanelRekap" class="tab-panel-detail block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="rekapTable">
                        <thead>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1.5 px-3 w-12 text-center">No</th>
                                <th class="py-1.5 px-3 w-28">NIS</th>
                                <th class="py-1.5 px-3">Nama Lengkap Siswa</th>
                                <th class="py-1.5 px-3 w-24 text-center">Sumatif</th>
                                <th class="py-1.5 px-3 w-24 text-center">SAS</th>
                                <th class="py-1.5 px-3 w-28 text-center">Nilai Rapor</th>
                                <th class="py-1.5 px-3">Deskripsi Capaian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse ($students as $index => $student)
                                <tr class="hover:bg-slate-50/80 transition-colors searchable-row">
                                    <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="py-1.5 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold">{{ $student->nis ?? '-' }}</span>
                                    </td>
                                    <td class="py-1.5 px-3 font-bold text-slate-800">{{ $student->nama_lengkap }}</td>
                                    <td class="py-1.5 px-3 text-center font-mono font-bold text-slate-700">{{ $student->rata_sumatif }}</td>
                                    <td class="py-1.5 px-3 text-center font-mono font-bold text-slate-700">{{ $student->nilai_sas }}</td>
                                    <td class="py-1.5 px-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-extrabold {{ $student->nilai_rapor >= 75 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                            {{ $student->nilai_rapor }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 px-3 text-[11px] text-slate-500 max-w-sm">
                                        <span class="line-clamp-2">{{ strip_tags($student->capaian_kompetensi) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-400 text-xs">Belum ada data siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PANEL 2: RINCIAN SUMATIF --}}
            <div id="tabPanelSumatif" class="tab-panel-detail hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="sumatifTable">
                        <thead>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1.5 px-3 w-12 text-center">No</th>
                                <th class="py-1.5 px-3 w-28">NIS</th>
                                <th class="py-1.5 px-3">Nama Lengkap Siswa</th>
                                @forelse ($rencanaSumatif as $rencana)
                                    <th class="py-1.5 px-2 text-center min-w-20">
                                        <span class="block font-mono text-[11px]">{{ $rencana->kode_penilaian }}</span>
                                        <span class="text-[9px] font-normal text-white/75 block truncate max-w-[90px]">{{ $rencana->nama_penilaian }}</span>
                                    </th>
                                @empty
                                    <th class="py-1.5 px-3 text-center">Rencana Penilaian</th>
                                @endforelse
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse ($students as $index => $student)
                                <tr class="hover:bg-slate-50/80 transition-colors searchable-row">
                                    <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="py-1.5 px-3 font-mono font-bold text-slate-700">{{ $student->nis ?? '-' }}</td>
                                    <td class="py-1.5 px-3 font-bold text-slate-800">{{ $student->nama_lengkap }}</td>
                                    @forelse ($rencanaSumatif as $rencana)
                                        @php $score = $mappedGrades[$student->id_siswa][$rencana->id] ?? null; @endphp
                                        <td class="py-1.5 px-2 text-center font-mono font-bold">
                                            @if($score !== null)
                                                <span class="{{ $score < 75 ? 'text-rose-600' : 'text-emerald-700' }}">{{ number_format($score, 0) }}</span>
                                            @else
                                                <span class="text-slate-300">-</span>
                                            @endif
                                        </td>
                                    @empty
                                        <td class="py-1.5 px-3 text-center text-slate-400 italic">Belum ada rencana sumatif.</td>
                                    @endforelse
                                </tr>
                            @empty
                                <tr><td colspan="{{ 3 + max(1, $rencanaSumatif->count()) }}" class="py-8 text-center text-slate-400 text-xs">Belum ada data siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PANEL 3: RINCIAN SAS --}}
            <div id="tabPanelSas" class="tab-panel-detail hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="sasTable">
                        <thead>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1.5 px-3 w-12 text-center">No</th>
                                <th class="py-1.5 px-3 w-28">NIS</th>
                                <th class="py-1.5 px-3">Nama Lengkap Siswa</th>
                                @forelse ($rencanaSas as $rencana)
                                    <th class="py-1.5 px-2 text-center min-w-20">
                                        <span class="block font-mono text-[11px]">{{ $rencana->kode_penilaian }}</span>
                                        <span class="text-[9px] font-normal text-white/75 block truncate max-w-[90px]">{{ $rencana->nama_penilaian }}</span>
                                    </th>
                                @empty
                                    <th class="py-1.5 px-3 text-center">Rencana Penilaian</th>
                                @endforelse
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse ($students as $index => $student)
                                <tr class="hover:bg-slate-50/80 transition-colors searchable-row">
                                    <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="py-1.5 px-3 font-mono font-bold text-slate-700">{{ $student->nis ?? '-' }}</td>
                                    <td class="py-1.5 px-3 font-bold text-slate-800">{{ $student->nama_lengkap }}</td>
                                    @forelse ($rencanaSas as $rencana)
                                        @php $score = $mappedGrades[$student->id_siswa][$rencana->id] ?? null; @endphp
                                        <td class="py-1.5 px-2 text-center font-mono font-bold">
                                            @if($score !== null)
                                                <span class="{{ $score < 75 ? 'text-rose-600' : 'text-emerald-700' }}">{{ number_format($score, 0) }}</span>
                                            @else
                                                <span class="text-slate-300">-</span>
                                            @endif
                                        </td>
                                    @empty
                                        <td class="py-1.5 px-3 text-center text-slate-400 italic">Belum ada rencana SAS.</td>
                                    @endforelse
                                </tr>
                            @empty
                                <tr><td colspan="{{ 3 + max(1, $rencanaSas->count()) }}" class="py-8 text-center text-slate-400 text-xs">Belum ada data siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('myscript')
    <script>
        $(function() {
            function switchDetailTab($btn, $panel) {
                $('.tab-btn-detail').removeClass('bg-white text-slate-800 font-bold').addClass('bg-white/15 text-white/90 hover:bg-white/25 font-semibold');
                $btn.removeClass('bg-white/15 text-white/90 hover:bg-white/25 font-semibold').addClass('bg-white text-slate-800 font-bold');
                $('.tab-panel-detail').addClass('hidden').removeClass('block');
                $panel.removeClass('hidden').addClass('block');
            }

            $('#tabBtnRekap').on('click', () => switchDetailTab($('#tabBtnRekap'), $('#tabPanelRekap')));
            $('#tabBtnSumatif').on('click', () => switchDetailTab($('#tabBtnSumatif'), $('#tabPanelSumatif')));
            $('#tabBtnSas').on('click', () => switchDetailTab($('#tabBtnSas'), $('#tabPanelSas')));

            $("#searchInput").on("keyup", function() {
                const value = $(this).val().toLowerCase();
                $(".searchable-row").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
    @endpush
@endsection
