@extends('layouts.app')
@section('titlepage', 'Input Nilai ' . ucfirst(strtolower($kategori)))

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $isLocked = ($bobot->status ?? 'draft') == 'terkirim';
        $backJadwalId = \App\Models\JadwalPelajaran::where('kode_kelas', $bobot->kode_kelas)->where('mata_pelajaran_id', $bobot->mata_pelajaran_id)->first()->id ?? '#';
    @endphp

    <div class="w-full space-y-2.5">
        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('penilaian.index', $backJadwalId) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                    <i class="ti ti-arrow-left text-xs"></i>
                    <span>Kembali ke Rekap Nilai</span>
                </a>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Input Nilai {{ ucfirst(strtolower($kategori)) }}</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Mapel: <strong class="text-slate-600">{{ $bobot->mapel->nama_matpel ?? '-' }}</strong> &bull; Kelas <strong class="text-slate-600">{{ $bobot->kelas->nama_kelas ?? '-' }}</strong>@if(!empty($bobot->kelas->unit->nama_unit)) ({{ $bobot->kelas->unit->nama_unit }})@elseif(!empty($bobot->unit->nama_unit)) ({{ $bobot->unit->nama_unit }})@endif
                </p>
            </div>

            @if (!$isLocked)
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="btnTambahKolom" data-bs-toggle="modal" data-bs-target="#mdlAddColumn"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Kolom Asesmen</span>
                    </button>
                </div>
            @endif
        </div>

        @if ($isLocked)
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl flex items-center gap-2.5 text-amber-900">
                <i class="ti ti-lock text-base text-amber-600 shrink-0"></i>
                <p class="text-xs font-semibold">Nilai Terkunci — Buka kunci pengiriman di halaman rekap nilai untuk mengedit kembali.</p>
            </div>
        @endif

        {{-- 2. Matrix Table --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <form action="{{ route('penilaian.store-multi-nilai') }}" method="POST" id="formMatrixNilai" novalidate>
                @csrf

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="nilaiTable">
                        <thead>
                            <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                <th colspan="{{ 4 + max(1, $rencanaPenilaian->count()) }}" class="px-3.5 py-2 border-b border-white/15">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <i class="ti ti-notebook text-sm text-white/90"></i>
                                            <span class="text-xs font-extrabold tracking-wide">Matriks Nilai {{ ucfirst(strtolower($kategori)) }} &bull; {{ count($students) }} Siswa &bull; {{ $rencanaPenilaian->count() }} Kolom</span>
                                        </div>
                                        <div class="relative w-full sm:w-56">
                                            <i class="ti ti-search text-slate-400 text-xs absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                            <input type="text" id="searchInput" placeholder="Cari nama atau NIS siswa..."
                                                class="w-full h-[28px] pl-7 pr-2.5 rounded-lg bg-white text-slate-800 text-[11px] font-medium placeholder:text-slate-400 focus:outline-none">
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1 px-2.5 w-10 text-center" rowspan="2">No</th>
                                <th class="py-1 px-2.5 w-24" rowspan="2">NIS</th>
                                <th class="py-1 px-2.5 min-w-[180px]" rowspan="2">Santri / Siswa</th>
                                <th class="py-1 px-2.5 w-10 text-center" rowspan="2">L/P</th>
                                @if($rencanaPenilaian->count() > 0)
                                    <th class="py-0.5 px-2 text-center border-b border-white/15" colspan="{{ $rencanaPenilaian->count() }}">
                                        Kolom Asesmen
                                    </th>
                                @else
                                    <th class="py-1 px-2.5 text-center">Asesmen</th>
                                @endif
                            </tr>
                            @if($rencanaPenilaian->count() > 0)
                                <tr class="text-white/90 text-[10px] font-bold" style="background-color: {{ $themeColor1 }};">
                                    @foreach ($rencanaPenilaian as $rencana)
                                        <th class="py-1 px-2 text-center min-w-[84px]">
                                            <div class="flex flex-col items-center leading-tight">
                                                <div class="flex items-center gap-1 font-mono text-[11px]">
                                                    <span>{{ $rencana->kode_penilaian }}</span>
                                                    @if (!$isLocked)
                                                        <button type="button" class="text-rose-300 hover:text-rose-100 btn-delete-column cursor-pointer"
                                                            data-id="{{ $rencana->id }}" data-nama="{{ $rencana->nama_penilaian }}" title="Hapus {{ $rencana->kode_penilaian }}">
                                                            <i class="ti ti-x text-[10px]"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                                <span class="text-[9px] font-normal text-white/75 truncate max-w-[85px]" title="{{ $rencana->nama_penilaian }}">{{ $rencana->nama_penilaian }}</span>
                                            </div>
                                        </th>
                                    @endforeach
                                </tr>
                            @endif
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[11px]">
                            @forelse ($students as $rowIndex => $student)
                                <tr class="hover:bg-slate-50/80 transition-colors student-row" data-row="{{ $rowIndex }}">
                                    <td class="py-1 px-2.5 text-center font-semibold text-slate-400">{{ $rowIndex + 1 }}</td>
                                    <td class="py-1 px-2.5">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[10px] font-bold">
                                            {{ $student->nis ?? $student->id_siswa }}
                                        </span>
                                    </td>
                                    <td class="py-1 px-2.5 font-bold text-slate-800 whitespace-nowrap">{{ strtoupper($student->nama_lengkap) }}</td>
                                    <td class="py-1 px-2.5 text-center">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $student->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-700 border border-blue-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                            {{ $student->jenis_kelamin ?? '-' }}
                                        </span>
                                    </td>

                                    @forelse ($rencanaPenilaian as $colIndex => $rencana)
                                        @php $score = $mappedGrades[$student->id_siswa][$rencana->id] ?? ''; @endphp
                                        <td class="py-1 px-1.5 text-center">
                                            <input type="number" step="0.01" min="0" max="100" data-row="{{ $rowIndex }}" data-col="{{ $colIndex }}"
                                                name="nilai[{{ $student->id_siswa }}][{{ $rencana->id }}]" value="{{ $score }}" placeholder="-"
                                                class="w-16 h-[26px] px-1.5 text-center font-mono font-bold text-[11px] rounded-md border transition score-input {{ $score !== '' ? ($score < 75 ? 'bg-rose-50 border-rose-300 text-rose-700' : 'bg-emerald-50 border-emerald-300 text-emerald-800') : 'bg-slate-50 border-slate-200 text-slate-800 focus:bg-white focus:border-emerald-500' }}"
                                                {{ $isLocked ? 'disabled' : '' }}>
                                        </td>
                                    @empty
                                        <td class="py-4 px-3 text-center text-slate-400 italic">
                                            Belum ada kolom asesmen. Klik <strong>Tambah Kolom Asesmen</strong>.
                                        </td>
                                    @endforelse
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 4 + max(1, $rencanaPenilaian->count()) }}" class="py-8 text-center text-slate-400">
                                        <i class="ti ti-users-minus text-2xl block mb-1"></i>
                                        <span class="text-xs font-medium">Tidak ada data siswa.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (!$isLocked && $rencanaPenilaian->count() > 0)
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2 sticky bottom-0 z-10">
                        <p id="matrixScoreErr" class="text-[11px] font-medium text-slate-500">Rentang nilai valid: 0 - 100.</p>
                        <button type="submit" id="btnSaveMulti"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-device-floppy text-sm"></i>
                            <span>Simpan Semua Nilai</span>
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Modal Tambah Kolom Asesmen --}}
    <div class="modal fade" id="mdlAddColumn" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-2xl border border-slate-200/90 shadow-2xl overflow-hidden bg-white">
                <div class="px-5 py-3.5 text-white flex items-center justify-between" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center text-xs">
                            <i class="ti ti-plus"></i>
                        </div>
                        <h5 class="text-sm font-extrabold text-white mb-0">Tambah Kolom {{ ucfirst(strtolower($kategori)) }}</h5>
                    </div>
                    <button type="button" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition cursor-pointer" data-bs-dismiss="modal">
                        <i class="ti ti-x text-xs"></i>
                    </button>
                </div>

                <form action="{{ route('penilaian.store-rencana') }}" method="POST" id="formAddColumn" autocomplete="off" novalidate>
                    @csrf
                    <input type="hidden" name="bobot_penilaian_id" value="{{ $bobot->id }}">
                    <input type="hidden" name="kategori_penilaian" value="{{ $kategori }}">

                    <div class="p-4 space-y-3">
                        <div class="field-group">
                            <label for="create_kode_penilaian" class="block text-[11px] font-bold text-slate-700 mb-1">
                                Kode / Singkatan Kolom <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="ti ti-hash text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text" id="create_kode_penilaian" name="kode_penilaian" maxlength="10"
                                    placeholder="{{ $kategori == 'SUMATIF' ? 'Contoh: PH1, TP1, UTS' : 'Contoh: SAS, PAS' }}"
                                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold uppercase text-slate-800 placeholder:font-sans placeholder:normal-case placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors"
                                    required>
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="create_nama_penilaian" class="block text-[11px] font-bold text-slate-700 mb-1">
                                Nama Materi / Pokok Bahasan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="ti ti-book-2 text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text" id="create_nama_penilaian" name="nama_penilaian" maxlength="100"
                                    placeholder="Contoh: Bab 1 Bilangan Bulat"
                                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors"
                                    required>
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="create_tanggal_penilaian" class="block text-[11px] font-bold text-slate-700 mb-1">
                                Tanggal Pelaksanaan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="ti ti-calendar-event text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text" id="create_tanggal_penilaian" name="tanggal_penilaian" value="{{ date('Y-m-d') }}"
                                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors flatpickr-col-date cursor-pointer"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" data-bs-dismiss="modal"
                            class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" id="btnSubmitAddColumn"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-device-floppy text-sm"></i>
                            <span>Simpan Kolom</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="formDeleteColumn" action="" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('myscript')
    <script>
        $(function() {
            if (typeof flatpickr === 'function') {
                $('.flatpickr-col-date').flatpickr({ dateFormat: "Y-m-d", altInput: true, altFormat: "d-m-Y" });
            }

            $("#searchInput").on("keyup", function() {
                const val = $(this).val().toLowerCase().trim();
                $(".student-row").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
                });
            });

            const $formAdd = $('#formAddColumn');
            const colRules = {
                'kode_penilaian': 'Kode atau singkatan penilaian wajib diisi.',
                'nama_penilaian': 'Nama materi / pokok bahasan wajib diisi.',
                'tanggal_penilaian': 'Tanggal pelaksanaan wajib dipilih.'
            };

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
                $g.append(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1 mb-0">
                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>${msg}</span>
                    </p>
                `);
            }

            $formAdd.find('input').on('input change', function() { clearErr(this); });

            $formAdd.on('submit', function(e) {
                let $firstErr = null;
                Object.keys(colRules).forEach(function(name) {
                    const $el = $formAdd.find(`[name="${name}"]`);
                    if ($el.length && !String($el.val() || '').trim()) {
                        setErr($el, colRules[name]);
                        if (!$firstErr) $firstErr = $el;
                    }
                });
                if ($firstErr) {
                    e.preventDefault();
                    $firstErr.focus();
                    return false;
                }
                $('#btnSubmitAddColumn').prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                    <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span>Menyimpan...</span>
                `);
            });

            function formatScoreCell($input) {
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

            $('.score-input').on('input change', function() {
                formatScoreCell($(this));
                $('#matrixScoreErr').removeClass('text-rose-600 font-bold').addClass('text-slate-500').text('Rentang nilai valid: 0 - 100.');
            });

            $('.score-input').on('keydown', function(e) {
                const row = parseInt($(this).data('row'));
                const col = parseInt($(this).data('col'));
                if (e.key === 'Enter' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    const next = $(`input.score-input[data-row="${row + 1}"][data-col="${col}"]`);
                    if (next.length) next.focus().select();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prev = $(`input.score-input[data-row="${row - 1}"][data-col="${col}"]`);
                    if (prev.length) prev.focus().select();
                }
            });

            $('#formMatrixNilai').on('submit', function(e) {
                let firstInvalid = null;
                $('.score-input').each(function() {
                    if (!formatScoreCell($(this)) && !firstInvalid) {
                        firstInvalid = $(this);
                    }
                });
                if (firstInvalid) {
                    e.preventDefault();
                    $('#matrixScoreErr').removeClass('text-slate-500').addClass('text-rose-600 font-bold').text('Terdapat nilai di luar rentang 0 - 100. Periksa kolom bertanda merah.');
                    firstInvalid.focus().select();
                    return false;
                }
                $('#btnSaveMulti').prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
            });

            $('.btn-delete-column').click(function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const nama = $(this).data('nama');
                window.showDeleteConfirm({
                    title: 'Hapus Kolom Asesmen?',
                    html: `Kolom <strong class="text-slate-800">${nama}</strong> dan semua nilai siswa di dalamnya akan dihapus permanen.`,
                    confirmText: 'Ya, Hapus'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const deleteForm = $('#formDeleteColumn');
                        deleteForm.attr('action', `/penilaian/rencana/${id}`);
                        deleteForm.submit();
                    }
                });
            });
        });
    </script>
    @endpush
@endsection
