@extends('layouts.app')
@section('titlepage', 'Input Nilai Ekstrakurikuler')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    @endphp

    <div class="w-full space-y-3.5">
        {{-- 1. Header --}}
        <div>
            <a href="{{ route('rapor-siswa.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                <i class="ti ti-arrow-left text-xs"></i>
                <span>Kembali ke Rapor Siswa</span>
            </a>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Input Nilai - {{ $ekskul->nama_ekstrakurikuler }}</h1>
            <p class="text-[11px] font-medium text-slate-400 mt-1">
                Koordinator: <strong class="text-slate-600">{{ $ekskul->guru->nama_guru ?? '-' }}</strong> &bull; Unit: <strong class="text-slate-600">{{ $ekskul->unit->nama_unit ?? '-' }}</strong> &bull; TA: <strong class="text-slate-600">{{ $ekskul->tahunAjaran->tahun_ajaran ?? '-' }}</strong>
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">
            {{-- KIRI: Tambah Anggota Siswa --}}
            <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-4 py-2.5 text-white flex items-center gap-2" style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-user-plus text-sm"></i>
                    <h3 class="text-xs font-extrabold text-white tracking-wide mb-0">Tambah Anggota Siswa</h3>
                </div>

                <div class="p-3.5 space-y-3">
                    <form action="{{ route('rapor-siswa.ekskul.nilai', $ekskul->id) }}" method="GET">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Pilih Kelas / Rombel</label>
                        <div class="relative">
                            <i class="ti ti-door-enter text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <select name="kode_kelas" onchange="this.form.submit()"
                                class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($classes as $c)
                                    <option value="{{ $c->kode_kelas }}" {{ $selectedKodeKelas == $c->kode_kelas ? 'selected' : '' }}>
                                        Kelas {{ $c->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </form>

                    @if($selectedKodeKelas)
                        <form action="{{ route('rapor-siswa.ekskul.add-siswa', $ekskul->id) }}" method="POST" id="formAddSiswaEkskul" class="space-y-2.5">
                            @csrf
                            <input type="hidden" name="nama_ekskul" value="{{ $ekskul->nama_ekstrakurikuler }}">

                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold text-slate-700">Daftar Siswa Kelas</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                    {{ $availableStudents->count() }} Belum Terdaftar
                                </span>
                            </div>

                            @if($availableStudents->count() > 0)
                                <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 flex items-center gap-2">
                                    <input type="checkbox" id="checkAllSiswa" class="w-3.5 h-3.5 rounded text-emerald-600 cursor-pointer accent-emerald-600">
                                    <label for="checkAllSiswa" class="text-[11px] font-bold text-slate-700 cursor-pointer select-none">Pilih Semua Siswa</label>
                                </div>
                            @endif

                            <div class="max-h-64 overflow-y-auto space-y-1.5 border border-slate-200 p-2 rounded-lg bg-slate-50/50">
                                @forelse ($availableStudents as $student)
                                    <label for="checkSiswa{{ $student->id_siswa }}"
                                        class="p-2 rounded-lg border border-slate-200/80 bg-white hover:bg-emerald-50/60 flex items-center gap-2 transition cursor-pointer">
                                        <input type="checkbox" name="student_ids[]" value="{{ $student->id_siswa }}" id="checkSiswa{{ $student->id_siswa }}"
                                            class="student-checkbox w-3.5 h-3.5 rounded text-emerald-600 cursor-pointer accent-emerald-600">
                                        <span class="text-xs font-semibold text-slate-700 select-none flex-1">{{ $student->nama_lengkap }}</span>
                                    </label>
                                @empty
                                    <div class="text-center py-5 text-slate-400">
                                        <i class="ti ti-user-check text-emerald-600 text-xl block mb-1"></i>
                                        <p class="text-[11px] font-medium">Semua siswa di kelas ini sudah terdaftar.</p>
                                    </div>
                                @endforelse
                            </div>

                            <p id="addSiswaErr" class="hidden text-[11px] font-semibold text-rose-600"></p>

                            @if($availableStudents->count() > 0)
                                <button type="submit" id="btnSubmitAddSiswa"
                                    class="w-full h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer"
                                    style="background-color: {{ $themeColor1 }};">
                                    <i class="ti ti-user-plus text-sm"></i>
                                    <span>Tambahkan Siswa Terpilih</span>
                                </button>
                            @endif
                        </form>
                    @else
                        <div class="p-5 bg-slate-50 rounded-lg border border-slate-200 text-center text-slate-400">
                            <i class="ti ti-hand-click text-xl block mb-1"></i>
                            <p class="text-[11px] font-medium">Pilih kelas di atas untuk memuat siswa.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- KANAN: Daftar Siswa & Penilaian --}}
            <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                <form action="{{ route('rapor-siswa.ekskul.save-nilai', $ekskul->id) }}" method="POST" id="formSaveNilaiEkskul">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="enrolledTable">
                            <thead>
                                <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                    <th colspan="6" class="px-3.5 py-2 border-b border-white/15">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <i class="ti ti-users text-sm text-white/90"></i>
                                                <span class="text-xs font-extrabold tracking-wide">Anggota &amp; Penilaian Ekstrakurikuler ({{ $enrolledStudents->count() }} Siswa)</span>
                                            </div>
                                            <div class="relative w-full sm:w-52">
                                                <i class="ti ti-search text-slate-400 text-xs absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                                <input type="text" id="searchEnrolledInput" placeholder="Cari siswa..."
                                                    class="w-full h-[28px] pl-7 pr-2.5 rounded-lg bg-white text-slate-800 text-[11px] font-medium placeholder:text-slate-400 focus:outline-none">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                    <th class="py-1.5 px-3 w-10 text-center">No</th>
                                    <th class="py-1.5 px-3">Nama Siswa</th>
                                    <th class="py-1.5 px-3 w-24">Kelas</th>
                                    <th class="py-1.5 px-3 w-36">Predikat (A-D)</th>
                                    <th class="py-1.5 px-3">Keterangan / Capaian</th>
                                    <th class="py-1.5 px-3 w-14 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($enrolledStudents as $index => $enrolled)
                                    <tr class="hover:bg-slate-50/80 transition-colors enrolled-row">
                                        <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                        <td class="py-1.5 px-3 font-bold text-slate-800 enrolled-name">{{ $enrolled->siswa->nama_lengkap ?? '-' }}</td>
                                        <td class="py-1.5 px-3">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200/70">{{ $enrolled->nama_kelas }}</span>
                                        </td>
                                        <td class="py-1.5 px-3">
                                            <select name="nilai[{{ $enrolled->id_siswa }}]" data-student-id="{{ $enrolled->id_siswa }}"
                                                class="select-grade w-full h-[30px] px-2 rounded-lg border border-slate-200 text-[11px] font-bold text-slate-800 bg-white focus:outline-none focus:border-emerald-500">
                                                <option value="A" {{ $enrolled->nilai == 'A' ? 'selected' : '' }}>A (Sangat Baik)</option>
                                                <option value="B" {{ $enrolled->nilai == 'B' ? 'selected' : '' }}>B (Baik)</option>
                                                <option value="C" {{ $enrolled->nilai == 'C' ? 'selected' : '' }}>C (Cukup Baik)</option>
                                                <option value="D" {{ $enrolled->nilai == 'D' ? 'selected' : '' }}>D (Kurang Baik)</option>
                                            </select>
                                        </td>
                                        <td class="py-1.5 px-3">
                                            <input type="text" name="keterangan[{{ $enrolled->id_siswa }}]" id="remark{{ $enrolled->id_siswa }}"
                                                value="{{ $enrolled->keterangan ?? 'Sangat Baik dalam mengikuti kegiatan ' . $ekskul->nama_ekstrakurikuler }}"
                                                class="w-full h-[30px] px-2.5 rounded-lg border border-slate-200 text-[11px] text-slate-700 focus:outline-none focus:border-emerald-500">
                                        </td>
                                        <td class="py-1.5 px-3 text-center">
                                            <button type="button" title="Keluarkan Siswa"
                                                class="btn-remove-member w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                data-nilai-id="{{ $enrolled->id }}" data-student-name="{{ $enrolled->siswa->nama_lengkap ?? 'Siswa' }}">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400">
                                            <i class="ti ti-users-minus text-2xl block mb-1"></i>
                                            <span class="text-xs font-medium">Belum ada siswa terdaftar. Pilih kelas di panel kiri.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($enrolledStudents->count() > 0)
                        <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-500">Total: <strong>{{ $enrolledStudents->count() }}</strong> Siswa</span>
                            <button type="submit" id="btnSaveNilai"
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
    </div>

    <form id="deleteStudentForm" action="" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('myscript')
    <script>
        $(function() {
            const ekskulName = "{{ $ekskul->nama_ekstrakurikuler }}";

            $('#checkAllSiswa').on('change', function() {
                $('.student-checkbox').prop('checked', $(this).is(':checked'));
                $('#addSiswaErr').addClass('hidden').text('');
            });

            $('.student-checkbox').on('change', function() {
                const total = $('.student-checkbox').length;
                const checked = $('.student-checkbox:checked').length;
                $('#checkAllSiswa').prop('checked', total > 0 && total === checked);
                if (checked > 0) $('#addSiswaErr').addClass('hidden').text('');
            });

            $('#searchEnrolledInput').on('keyup', function() {
                const val = $(this).val().toLowerCase();
                $('#enrolledTable tbody tr.enrolled-row').filter(function() {
                    $(this).toggle($(this).find('.enrolled-name').text().toLowerCase().indexOf(val) > -1);
                });
            });

            $(document).on('change', '.select-grade', function() {
                const grade = $(this).val();
                const studentId = $(this).data('student-id');
                const map = {
                    'A': 'Sangat Baik dalam mengikuti kegiatan ' + ekskulName,
                    'B': 'Baik dalam mengikuti kegiatan ' + ekskulName,
                    'C': 'Cukup Baik dalam mengikuti kegiatan ' + ekskulName,
                    'D': 'Kurang Baik dalam mengikuti kegiatan ' + ekskulName
                };
                $('#remark' + studentId).val(map[grade] || '');
            });

            $(document).on('click', '.btn-remove-member', function(e) {
                e.preventDefault();
                const id = $(this).data('nilai-id');
                const studentName = $(this).data('student-name');
                window.showDeleteConfirm({
                    title: 'Keluarkan Siswa?',
                    html: `Siswa <strong class="text-slate-800">${studentName}</strong> akan dikeluarkan dari ekstrakurikuler ini.`,
                    confirmText: 'Ya, Keluarkan'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const deleteForm = $('#deleteStudentForm');
                        deleteForm.attr('action', '/rapor-siswa/ekstrakurikuler/nilai/' + id);
                        deleteForm.submit();
                    }
                });
            });

            $('#formSaveNilaiEkskul').on('submit', function() {
                $('#btnSaveNilai').prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
            });

            $('#formAddSiswaEkskul').on('submit', function(e) {
                if ($('.student-checkbox:checked').length === 0) {
                    e.preventDefault();
                    $('#addSiswaErr').removeClass('hidden').text('Pilih minimal satu siswa terlebih dahulu.');
                    return false;
                }
                $('#btnSubmitAddSiswa').prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menambahkan...</span>');
            });
        });
    </script>
    @endpush
@endsection
