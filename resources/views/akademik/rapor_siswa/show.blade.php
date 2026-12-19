@extends('layouts.app')
@section('titlepage', 'Detail Progress Rapor')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $totalMapel = $monitoringData->count();
        $completedMapel = $monitoringData->where('completion_rate', 100)->count();
        $avgMapelProgress = $totalMapel > 0 ? round($monitoringData->avg('completion_rate')) : 0;
        $totalSiswa = $students->count();
    @endphp

    <div class="w-full space-y-2.5">
        {{-- 1. Header --}}
        <div>
            <a href="{{ route('rapor-siswa.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                <i class="ti ti-arrow-left text-xs"></i>
                <span>Kembali ke Progress Rapor</span>
            </a>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Detail Progress Rapor - Kelas {{ $class->nama_kelas }}</h1>
            <p class="text-[11px] font-medium text-slate-400 mt-1">
                Monitoring kelengkapan penilaian mata pelajaran &amp; cetak rapor siswa ({{ $class->unit->nama_unit ?? '-' }}).
            </p>
        </div>

        {{-- 2. Summary Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Rombel / Kelas</p>
                    <p class="text-base font-extrabold leading-tight mt-0.5">{{ $class->nama_kelas }}</p>
                    <p class="text-[10px] text-white/75 mt-0.5 truncate">{{ $class->unit->nama_unit ?? '-' }}</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Wali Kelas</p>
                    <p class="text-xs font-extrabold leading-tight mt-0.5 truncate">{{ $class->waliKelas->nama_guru ?? 'Belum Ditentukan' }}</p>
                    <p class="text-[10px] text-white/75 mt-0.5">TA {{ $activeTa->tahun_ajaran ?? '-' }}</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Siswa</p>
                    <p class="text-lg font-extrabold leading-tight mt-0.5">{{ $totalSiswa }} <span class="text-xs font-semibold text-white/75">Siswa</span></p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Kelengkapan Mapel</p>
                    <p class="text-lg font-extrabold leading-tight mt-0.5">{{ $completedMapel }}/{{ $totalMapel }} <span class="text-xs font-semibold text-white/75">({{ $avgMapelProgress }}%)</span></p>
                </div>
            </div>
        </div>

        {{-- 3. Tabbed Content --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-3 pt-2 flex border-b border-white/15 gap-1.5 overflow-x-auto text-white" style="background-color: {{ $themeColor1 }};">
                <button type="button" id="tabBtnProgressMapel"
                    class="subtab-button px-3 py-1.5 text-[11px] font-bold bg-white text-slate-800 rounded-t-lg inline-flex items-center gap-1.5 transition cursor-pointer">
                    <i class="ti ti-chart-bar text-xs"></i>
                    <span>Progress Penilaian Mapel</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 text-slate-700 subtab-badge">{{ $monitoringData->count() }}</span>
                </button>
                <button type="button" id="tabBtnDaftarSiswa"
                    class="subtab-button px-3 py-1.5 text-[11px] font-semibold bg-white/15 text-white/90 hover:bg-white/25 rounded-t-lg inline-flex items-center gap-1.5 transition cursor-pointer">
                    <i class="ti ti-users text-xs"></i>
                    <span>Daftar Siswa &amp; Cetak Rapor</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-white/20 text-white subtab-badge">{{ $students->count() }}</span>
                </button>
            </div>

            {{-- SUBTAB 1: PROGRESS MAPEL --}}
            <div id="subtabPanelProgressMapel" class="subtab-panel block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="mapelTable">
                        <thead>
                            <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                <th colspan="7" class="px-3.5 py-2 border-b border-white/15">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="text-xs font-extrabold tracking-wide">Status Penilaian Per Mata Pelajaran</span>
                                        <div class="relative w-full sm:w-56">
                                            <i class="ti ti-search text-slate-400 text-xs absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                            <input type="text" id="searchMapelInput" placeholder="Cari mapel / guru..."
                                                class="w-full h-[28px] pl-7 pr-2.5 rounded-lg bg-white text-slate-800 text-[11px] font-medium placeholder:text-slate-400 focus:outline-none">
                                        </div>
                                    </div>
                                </th>
                            </tr>
                                <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1 px-2.5 w-10 text-center">No</th>
                                <th class="py-1 px-2.5">Mata Pelajaran</th>
                                <th class="py-1 px-2.5">Guru Pengampu</th>
                                <th class="py-1 px-2.5 text-center">Rencana</th>
                                <th class="py-1 px-2.5 w-44">Progress</th>
                                <th class="py-1 px-2.5 text-center">Status</th>
                                <th class="py-1 px-2.5 w-24 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[11px]">
                            @forelse ($monitoringData as $index => $data)
                                <tr class="hover:bg-slate-50/80 transition-colors mapel-row">
                                    <td class="py-1 px-2.5 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="py-1 px-2.5 font-bold text-slate-800 mapel-name">{{ $data->mapel_nama }}</td>
                                    <td class="py-1 px-2.5 font-medium text-slate-700 guru-name">{{ $data->guru_nama }}</td>
                                    <td class="py-1 px-2.5 text-center font-semibold text-slate-600">{{ $data->rencana_count }}</td>
                                    <td class="py-1 px-2.5">
                                        <div class="flex items-center gap-1.5">
                                            <div class="flex-1 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                <div class="h-full rounded-full {{ $data->completion_rate === 100 ? 'bg-emerald-500' : ($data->completion_rate > 0 ? 'bg-sky-500' : 'bg-rose-500') }}" style="width: {{ $data->completion_rate }}%"></div>
                                            </div>
                                            <span class="text-[10px] font-bold min-w-7 text-right {{ $data->completion_rate === 100 ? 'text-emerald-600' : ($data->completion_rate > 0 ? 'text-sky-600' : 'text-rose-600') }}">{{ $data->completion_rate }}%</span>
                                        </div>
                                    </td>
                                    <td class="py-1 px-2.5 text-center">
                                        @if ($data->status === 'Belum Ada Rencana')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">Belum Rencana</span>
                                        @elseif ($data->status === 'Belum Diisi')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">Belum Diisi</span>
                                        @elseif ($data->status === 'Belum Lengkap')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200/70">Belum Lengkap</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Lengkap</span>
                                        @endif
                                    </td>
                                    <td class="py-1 px-2.5 text-center">
                                        <a href="{{ route('rapor-siswa.nilai', $data->jadwal_id) }}"
                                            class="h-6 px-2 rounded-md text-white text-[10px] font-bold hover:opacity-90 transition-all inline-flex items-center gap-1"
                                            style="background-color: {{ $themeColor1 }};">
                                            <i class="ti ti-chart-bar text-[11px]"></i>
                                            <span>Lihat</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">
                                        <i class="ti ti-books-off text-2xl block mb-1"></i>
                                        <span class="text-xs font-medium">Belum ada mata pelajaran terdaftar.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- SUBTAB 2: DAFTAR SISWA & CETAK RAPOR --}}
            <div id="subtabPanelDaftarSiswa" class="subtab-panel hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="studentsTable">
                        <thead>
                            <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                <th colspan="6" class="px-3.5 py-2 border-b border-white/15">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="text-xs font-extrabold tracking-wide">Data Siswa Terdaftar &amp; Cetak Rapor</span>
                                        <div class="relative w-full sm:w-56">
                                            <i class="ti ti-search text-slate-400 text-xs absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                            <input type="text" id="searchStudentInput" placeholder="Cari nama siswa / NIS..."
                                                class="w-full h-[28px] pl-7 pr-2.5 rounded-lg bg-white text-slate-800 text-[11px] font-medium placeholder:text-slate-400 focus:outline-none">
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1.5 px-3 w-12 text-center">No</th>
                                <th class="py-1.5 px-3 w-28">NIS</th>
                                <th class="py-1.5 px-3">Nama Lengkap Siswa</th>
                                <th class="py-1.5 px-3 text-center">L/P</th>
                                <th class="py-1.5 px-3 text-center">No. Pendaftaran</th>
                                <th class="py-1.5 px-3 w-28 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse ($students as $index => $student)
                                <tr class="hover:bg-slate-50/80 transition-colors student-row">
                                    <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="py-1.5 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold student-nis">
                                            {{ $student->nis ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 px-3 font-bold text-slate-800 student-name">{{ $student->nama_lengkap }}</td>
                                    <td class="py-1.5 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $student->jenis_kelamin == 'L' ? 'bg-sky-50 text-sky-700 border border-sky-200/70' : 'bg-pink-50 text-pink-700 border border-pink-200/70' }}">
                                            {{ $student->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 px-3 text-center font-mono text-slate-600">{{ $student->no_pendaftaran }}</td>
                                    <td class="py-1.5 px-3 text-center">
                                        <a href="{{ route('rapor-siswa.preview', Crypt::encrypt($student->no_pendaftaran)) }}"
                                            class="h-7 px-2.5 rounded-lg text-white text-[11px] font-bold hover:opacity-90 transition-all inline-flex items-center gap-1"
                                            style="background-color: {{ $themeColor1 }};">
                                            <i class="ti ti-printer text-xs"></i>
                                            <span>Cetak</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">
                                        <i class="ti ti-users-minus text-2xl block mb-1"></i>
                                        <span class="text-xs font-medium">Tidak ada siswa terdaftar.</span>
                                    </td>
                                </tr>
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
            function switchSubtab(tab) {
                $('.subtab-button').removeClass('bg-white text-slate-800 font-bold').addClass('bg-white/15 text-white/90 hover:bg-white/25 font-semibold');
                $('.subtab-button .subtab-badge').removeClass('bg-slate-100 text-slate-700').addClass('bg-white/20 text-white');
                $('.subtab-panel').addClass('hidden').removeClass('block');

                const $btn = tab === 'siswa' ? $('#tabBtnDaftarSiswa') : $('#tabBtnProgressMapel');
                const $panel = tab === 'siswa' ? $('#subtabPanelDaftarSiswa') : $('#subtabPanelProgressMapel');
                $btn.removeClass('bg-white/15 text-white/90 hover:bg-white/25 font-semibold').addClass('bg-white text-slate-800 font-bold');
                $btn.find('.subtab-badge').removeClass('bg-white/20 text-white').addClass('bg-slate-100 text-slate-700');
                $panel.removeClass('hidden').addClass('block');
            }

            $('#tabBtnProgressMapel').on('click', () => switchSubtab('mapel'));
            $('#tabBtnDaftarSiswa').on('click', () => switchSubtab('siswa'));

            $('#searchMapelInput').on('keyup', function() {
                const val = $(this).val().toLowerCase();
                $('#mapelTable tbody tr.mapel-row').filter(function() {
                    const mapel = $(this).find('.mapel-name').text().toLowerCase();
                    const guru = $(this).find('.guru-name').text().toLowerCase();
                    $(this).toggle(mapel.indexOf(val) > -1 || guru.indexOf(val) > -1);
                });
            });

            $('#searchStudentInput').on('keyup', function() {
                const val = $(this).val().toLowerCase();
                $('#studentsTable tbody tr.student-row').filter(function() {
                    const name = $(this).find('.student-name').text().toLowerCase();
                    const nis = $(this).find('.student-nis').text().toLowerCase();
                    $(this).toggle(name.indexOf(val) > -1 || nis.indexOf(val) > -1);
                });
            });
        });
    </script>
    @endpush
@endsection
