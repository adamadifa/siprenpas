@extends('layouts.app')
@section('titlepage', 'Input Nilai ' . ($rencana->nama_penilaian ?? 'Asesmen'))

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $isLocked = ($bobot->status ?? 'draft') == 'terkirim';
    @endphp

    <div class="w-full space-y-3.5">
        {{-- 1. Header --}}
        <div>
            <a href="{{ route('penilaian.index', $bobot->id) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                <i class="ti ti-arrow-left text-xs"></i>
                <span>Kembali ke Rekap Nilai</span>
            </a>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">
                Input Nilai {{ ucfirst(strtolower($rencana->kategori_penilaian)) }} - {{ $rencana->nama_penilaian }}
            </h1>
            <p class="text-[11px] font-medium text-slate-400 mt-1">
                Mapel: <strong class="text-slate-600">{{ $bobot->mapel->nama_matpel ?? '-' }}</strong> &bull; Kelas <strong class="text-slate-600">{{ $kelas->nama_kelas ?? '-' }}</strong> ({{ $kelas->unit->nama_unit ?? '-' }})
            </p>
        </div>

        @if ($isLocked)
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl flex items-center gap-2.5 text-amber-900">
                <i class="ti ti-lock text-base text-amber-600 shrink-0"></i>
                <p class="text-xs font-semibold">Nilai Terkunci — Sudah dikirim ke wali kelas untuk rapor.</p>
            </div>
        @endif

        {{-- 2. Score Entry Table --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <form action="{{ route('penilaian.store-nilai') }}" method="POST" id="formSingleNilai" novalidate>
                @csrf
                <input type="hidden" name="rencana_penilaian_id" value="{{ $rencana->id }}">

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="singleNilaiTable">
                        <thead>
                            <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                <th colspan="5" class="px-3.5 py-2 border-b border-white/15">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <i class="ti ti-notebook text-sm text-white/90"></i>
                                            <span class="text-xs font-extrabold tracking-wide">{{ $rencana->kode_penilaian }} ({{ $rencana->nama_penilaian }}) &bull; {{ count($students) }} Siswa</span>
                                        </div>
                                        <div class="relative w-full sm:w-64">
                                            <i class="ti ti-search text-slate-400 text-xs absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                            <input type="text" id="searchSingleInput" placeholder="Cari nama atau NIS siswa..."
                                                class="w-full h-[30px] pl-7 pr-2.5 rounded-lg bg-white text-slate-800 text-xs font-medium placeholder:text-slate-400 focus:outline-none">
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1.5 px-3 w-12 text-center">No</th>
                                <th class="py-1.5 px-3 w-28">NIS</th>
                                <th class="py-1.5 px-3">Santri / Siswa</th>
                                <th class="py-1.5 px-3 w-16 text-center">L/P</th>
                                <th class="py-1.5 px-3 w-32 text-center">Nilai (0-100)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse ($students as $index => $student)
                                @php $nilai = $grades[$student->id_siswa] ?? ''; @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors single-student-row" data-row="{{ $index }}">
                                    <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="py-1.5 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold">
                                            {{ $student->nis ?? $student->id_siswa }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 px-3 font-bold text-slate-800">{{ strtoupper($student->nama_lengkap) }}</td>
                                    <td class="py-1.5 px-3 text-center">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $student->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-700 border border-blue-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                            {{ $student->jenis_kelamin ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 px-3 text-center">
                                        <input type="number" step="0.01" min="0" max="100" data-row="{{ $index }}"
                                            name="nilai[{{ $student->id_siswa }}]" value="{{ $nilai }}" placeholder="-"
                                            class="w-24 h-[32px] px-2 text-center font-mono font-bold text-xs rounded-lg border transition single-score-input {{ $nilai !== '' ? ($nilai < 75 ? 'bg-rose-50 border-rose-300 text-rose-700' : 'bg-emerald-50 border-emerald-300 text-emerald-800') : 'bg-slate-50 border-slate-200 text-slate-800 focus:bg-white focus:border-emerald-500' }}"
                                            {{ $isLocked ? 'disabled' : '' }}>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        <i class="ti ti-users-minus text-2xl block mb-1"></i>
                                        <span class="text-xs font-medium">Tidak ada data siswa.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (!$isLocked)
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2 sticky bottom-0 z-10">
                        <p id="singleScoreErr" class="text-[11px] font-medium text-slate-500">Rentang nilai valid: 0 - 100.</p>
                        <button type="submit" id="btnSaveSingle"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-device-floppy text-sm"></i>
                            <span>Simpan Nilai</span>
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    @push('myscript')
    <script>
        $(function() {
            $("#searchSingleInput").on("keyup", function() {
                const val = $(this).val().toLowerCase().trim();
                $(".single-student-row").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
                });
            });

            function formatSingleCell($input) {
                const val = $input.val().trim();
                if (val === '') {
                    $input.removeClass('bg-rose-50 border-rose-300 text-rose-700 bg-emerald-50 border-emerald-300 text-emerald-800 bg-rose-100 border-rose-500 ring-1 ring-rose-500')
                          .addClass('bg-slate-50 border-slate-200 text-slate-800');
                    return true;
                }
                const num = parseFloat(val);
                if (isNaN(num) || num < 0 || num > 100) {
                    $input.addClass('bg-rose-100 border-rose-500 text-rose-800 ring-1 ring-rose-500')
                          .removeClass('bg-emerald-50 border-emerald-300 text-emerald-800 bg-slate-50 border-slate-200 text-slate-800');
                    return false;
                } else if (num < 75) {
                    $input.addClass('bg-rose-50 border-rose-300 text-rose-700')
                          .removeClass('bg-emerald-50 border-emerald-300 text-emerald-800 bg-slate-50 border-slate-200 text-slate-800 bg-rose-100 border-rose-500 ring-1 ring-rose-500');
                    return true;
                } else {
                    $input.addClass('bg-emerald-50 border-emerald-300 text-emerald-800')
                          .removeClass('bg-rose-50 border-rose-300 text-rose-700 bg-slate-50 border-slate-200 text-slate-800 bg-rose-100 border-rose-500 ring-1 ring-rose-500');
                    return true;
                }
            }

            $('.single-score-input').on('input change', function() {
                formatSingleCell($(this));
                $('#singleScoreErr').removeClass('text-rose-600 font-bold').addClass('text-slate-500').text('Rentang nilai valid: 0 - 100.');
            });

            $('.single-score-input').on('keydown', function(e) {
                const row = parseInt($(this).data('row'));
                if (e.key === 'Enter' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    const next = $(`input.single-score-input[data-row="${row + 1}"]`);
                    if (next.length) next.focus().select();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prev = $(`input.single-score-input[data-row="${row - 1}"]`);
                    if (prev.length) prev.focus().select();
                }
            });

            $('#formSingleNilai').on('submit', function(e) {
                let firstInvalid = null;
                $('.single-score-input').each(function() {
                    if (!formatSingleCell($(this)) && !firstInvalid) {
                        firstInvalid = $(this);
                    }
                });
                if (firstInvalid) {
                    e.preventDefault();
                    $('#singleScoreErr').removeClass('text-slate-500').addClass('text-rose-600 font-bold').text('Terdapat nilai di luar rentang 0 - 100. Periksa kolom bertanda merah.');
                    firstInvalid.focus().select();
                    return false;
                }
                $('#btnSaveSingle').prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
            });
        });
    </script>
    @endpush
@endsection
