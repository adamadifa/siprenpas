@extends('layouts.app')
@section('titlepage', 'Rekapitulasi Nilai Siswa')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $isLocked = ($bobot->status ?? 'draft') == 'terkirim';
        $totalBobot = $bobot->bobot_sumatif + $bobot->bobot_sas;
    @endphp

    <div class="w-full space-y-3.5">
        {{-- 1. Header & Actions --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <a href="{{ route('rapor.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                    <i class="ti ti-arrow-left text-xs"></i>
                    <span>Kembali ke Daftar Penilaian</span>
                </a>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Rekapitulasi Nilai Siswa</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Mapel: <strong class="text-slate-600">{{ $jadwal->mapel->nama_matpel ?? '-' }}</strong> &bull; Kelas <strong class="text-slate-600">{{ $jadwal->kelas->nama_kelas ?? '-' }}</strong> ({{ $jadwal->unit->nama_unit ?? '-' }})
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('penilaian.manage', ['bobot_id' => $bobot->id, 'kategori' => 'SUMATIF']) }}"
                    class="h-[34px] px-3 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-xs transition-all inline-flex items-center gap-1.5">
                    <i class="ti ti-notebook text-sm"></i>
                    <span>Kelola Sumatif</span>
                </a>
                <a href="{{ route('penilaian.manage', ['bobot_id' => $bobot->id, 'kategori' => 'SAS']) }}"
                    class="h-[34px] px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-xs transition-all inline-flex items-center gap-1.5">
                    <i class="ti ti-file-certificate text-sm"></i>
                    <span>Kelola SAS</span>
                </a>

                @if ($isLocked)
                    <form action="{{ route('penilaian.batal-kirim') }}" method="POST" id="formBatalKirimPenilaian" class="inline">
                        @csrf
                        <input type="hidden" name="bobot_id" value="{{ $bobot->id }}">
                        <button type="button"
                            class="btn-batal-kirim h-[34px] px-3.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition-all inline-flex items-center gap-1.5 cursor-pointer">
                            <i class="ti ti-arrow-back text-sm"></i>
                            <span>Batal Kirim</span>
                        </button>
                    </form>
                @else
                    <form action="{{ route('penilaian.kirim') }}" method="POST" id="formKirimPenilaian" class="inline">
                        @csrf
                        <input type="hidden" name="bobot_id" value="{{ $bobot->id }}">
                        <button type="button"
                            class="btn-kirim-nilai h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-send text-sm"></i>
                            <span>Kirim ke Rapor</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- 2. Summary Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Mata Pelajaran</p>
                    <p class="text-xs font-extrabold leading-tight mt-0.5 truncate">{{ $jadwal->mapel->nama_matpel ?? '-' }}</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Kelas &amp; Unit</p>
                    <p class="text-xs font-extrabold leading-tight mt-0.5 truncate">Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }} ({{ $jadwal->unit->nama_unit ?? '-' }})</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">TA / Semester</p>
                    <p class="text-xs font-extrabold leading-tight mt-0.5">{{ $jadwal->tahunAjaran->tahun_ajaran ?? '-' }} (Sem. {{ $jadwal->semester ?? '1' }})</p>
                </div>
                <div class="p-3 sm:px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Siswa</p>
                    <p class="text-base font-extrabold leading-tight mt-0.5">{{ count($students) }} Siswa</p>
                </div>
            </div>
        </div>

        {{-- 3. Konfigurasi Bobot Penilaian --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-3.5">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 mb-2.5 border-b border-slate-100">
                <div class="flex items-center gap-1.5">
                    <i class="ti ti-adjustments-horizontal text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span class="text-xs font-bold text-slate-800">Konfigurasi Bobot Penilaian</span>
                </div>
                <span id="badgeTotalBobot" class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $totalBobot == 100 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                    Total: {{ $totalBobot }}%
                </span>
            </div>

            <form action="{{ route('penilaian.store-bobot') }}" method="POST" id="formBobotPenilaian" class="flex flex-col sm:flex-row sm:items-start gap-2.5" novalidate>
                @csrf
                <input type="hidden" name="id" value="{{ $bobot->id }}">

                <div class="field-group flex-1">
                    <label for="input_bobot_sumatif" class="block text-[11px] font-bold text-slate-700 mb-1">Bobot Sumatif (%)</label>
                    <input type="number" id="input_bobot_sumatif" name="bobot_sumatif" value="{{ $bobot->bobot_sumatif }}" min="0" max="100"
                        class="w-full h-[36px] px-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors bobot-calc-input disabled:bg-slate-100"
                        {{ $isLocked ? 'disabled' : '' }} required>
                </div>

                <div class="field-group flex-1">
                    <label for="input_bobot_sas" class="block text-[11px] font-bold text-slate-700 mb-1">Bobot SAS (%)</label>
                    <input type="number" id="input_bobot_sas" name="bobot_sas" value="{{ $bobot->bobot_sas }}" min="0" max="100"
                        class="w-full h-[36px] px-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors bobot-calc-input disabled:bg-slate-100"
                        {{ $isLocked ? 'disabled' : '' }} required>
                </div>

                @if (!$isLocked)
                    <div class="sm:pt-[22px] shrink-0">
                        <button type="submit" id="btnSubmitBobot"
                            class="w-full sm:w-auto h-[36px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-device-floppy text-sm"></i>
                            <span>Simpan Bobot</span>
                        </button>
                    </div>
                @endif
            </form>
            <p id="bobotErrorMsg" class="hidden text-[11px] font-semibold text-rose-600 mt-1.5"></p>
        </div>

        {{-- 4. Rekapitulasi Nilai Table --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="7" class="px-3.5 py-2 border-b border-white/15">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-users text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Rekapitulasi Nilai Siswa ({{ count($students) }} Siswa)</span>
                                    </div>
                                    @if ($isLocked)
                                        <span class="px-2 py-0.5 rounded-full bg-white text-emerald-800 text-[10px] font-bold inline-flex items-center gap-1">
                                            <i class="ti ti-circle-check text-xs"></i> Terkirim ke Rapor
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold inline-flex items-center gap-1">
                                            <i class="ti ti-pencil text-xs"></i> Draft (Dapat Diedit)
                                        </span>
                                    @endif
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3 w-28">NIS</th>
                            <th class="py-1.5 px-3">Santri / Siswa</th>
                            <th class="py-1.5 px-3 w-24 text-center">Sumatif</th>
                            <th class="py-1.5 px-3 w-24 text-center">SAS</th>
                            <th class="py-1.5 px-3 w-28 text-center">Nilai Rapor</th>
                            <th class="py-1.5 px-3">Capaian Kompetensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($students as $student)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[11px] font-bold">
                                        {{ $student->nis ?? $student->id_siswa }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ strtoupper($student->nama_lengkap) }}</td>
                                <td class="py-1.5 px-3 text-center font-mono font-bold text-sky-700">{{ $student->rata_sumatif ?? '0' }}</td>
                                <td class="py-1.5 px-3 text-center font-mono font-bold text-indigo-700">{{ $student->nilai_sas ?? '0' }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-extrabold {{ ($student->nilai_rapor ?? 0) >= 75 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                        {{ $student->nilai_rapor ?? '0' }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 text-[11px] text-slate-600 leading-relaxed">{{ $student->capaian_kompetensi ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-users-minus text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada data siswa terdaftar pada kelas ini.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('myscript')
    <script>
        $(function() {
            function updateBobotSum() {
                const sumatif = parseFloat($('#input_bobot_sumatif').val()) || 0;
                const sas = parseFloat($('#input_bobot_sas').val()) || 0;
                const total = sumatif + sas;
                const $badge = $('#badgeTotalBobot');

                $badge.text(`Total: ${total}%`);
                if (total === 100) {
                    $badge.removeClass('bg-rose-50 text-rose-700 border-rose-200/70').addClass('bg-emerald-50 text-emerald-700 border-emerald-200/70');
                    $('#input_bobot_sumatif, #input_bobot_sas').removeClass('border-rose-500 ring-1 ring-rose-500');
                    $('#bobotErrorMsg').addClass('hidden').text('');
                } else {
                    $badge.removeClass('bg-emerald-50 text-emerald-700 border-emerald-200/70').addClass('bg-rose-50 text-rose-700 border-rose-200/70');
                }
            }

            $('.bobot-calc-input').on('input change', updateBobotSum);

            $('#formBobotPenilaian').on('submit', function(e) {
                const sumatif = parseFloat($('#input_bobot_sumatif').val()) || 0;
                const sas = parseFloat($('#input_bobot_sas').val()) || 0;
                const total = sumatif + sas;

                if (total !== 100) {
                    e.preventDefault();
                    $('#input_bobot_sumatif, #input_bobot_sas').addClass('border-rose-500 ring-1 ring-rose-500');
                    $('#bobotErrorMsg').removeClass('hidden').text(`Total bobot saat ini ${total}%. Jumlah Sumatif (%) dan SAS (%) harus tepat 100%.`);
                    $('#input_bobot_sumatif').focus();
                    return false;
                }

                $('#btnSubmitBobot').prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
            });

            $('.btn-kirim-nilai').click(function(e) {
                e.preventDefault();
                const form = $(this).closest('form');
                Swal.fire({
                    title: 'Kirim Nilai ke Rapor?',
                    text: 'Nilai akan dikunci dan dapat diakses wali kelas untuk pencetakan rapor.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '{{ $themeColor1 }}',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Kirim Nilai',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });

            $('.btn-batal-kirim').click(function(e) {
                e.preventDefault();
                const form = $(this).closest('form');
                window.showDeleteConfirm({
                    title: 'Batal Kirim Nilai?',
                    html: 'Status nilai akan dikembalikan ke <strong>Draft</strong> agar dapat diedit kembali.',
                    confirmText: 'Ya, Buka Kunci'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
    @endpush
@endsection
