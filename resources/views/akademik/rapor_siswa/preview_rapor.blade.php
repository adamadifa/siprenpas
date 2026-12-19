@extends('layouts.app')
@section('titlepage', 'Preview & Cetak Rapor')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';

        // Compute quick summary metrics from $subjects
        $allScores = collect();
        foreach ($subjects as $m) {
            if ($m->children->count() > 0) {
                foreach ($m->children as $ch) {
                    $allScores->push((float) ($ch->grade->nilai_rapor ?? 0));
                }
            } else {
                $allScores->push((float) ($m->grade->nilai_rapor ?? 0));
            }
        }
        $totalMapel = $allScores->count();
        $filledMapel = $allScores->filter(fn($v) => $v > 0)->count();
        $avgNilai = $filledMapel > 0 ? round($allScores->filter(fn($v) => $v > 0)->avg(), 1) : 0;
        $tuntasCount = $allScores->filter(fn($v) => $v >= 75)->count();
    @endphp

    <div class="w-full space-y-3">
        {{-- 1. Top Navigation & Title --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <div>
                <a href="{{ route('rapor-siswa.show', $kelas->kode_kelas ?? '') }}"
                    class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                    <i class="ti ti-arrow-left text-xs"></i>
                    <span>Kembali ke Detail Kelas</span>
                </a>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Preview &amp; Cetak Rapor Siswa</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Ringkasan capaian akademik, kehadiran, &amp; unduh dokumen rapor PDF.
                </p>
            </div>

            <form action="{{ route('rapor-siswa.pdf', Crypt::encrypt($pendaftaran->no_pendaftaran)) }}" method="POST" target="_blank" class="shrink-0">
                @csrf
                <button type="submit"
                    class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                    style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-printer text-sm"></i>
                    <span>Cetak &amp; Unduh PDF</span>
                </button>
            </form>
        </div>

        {{-- 2. Student Hero Strip (Solid Theme Color) --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="p-3.5 sm:px-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-white/15">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-base font-extrabold shrink-0">
                        {{ strtoupper(substr($siswa->nama_lengkap ?? 'S', 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-sm sm:text-base font-extrabold tracking-tight text-white truncate">{{ strtoupper($siswa->nama_lengkap) }}</h2>
                        <div class="flex items-center gap-2 text-[11px] text-white/80 mt-0.5 flex-wrap">
                            <span class="font-mono">NIS: <strong class="text-white">{{ $pendaftaran->nis ?? '-' }}</strong></span>
                            <span class="text-white/40">&bull;</span>
                            <span class="font-mono">NISN: <strong class="text-white">{{ $siswa->nisn ?? '-' }}</strong></span>
                            <span class="text-white/40">&bull;</span>
                            <span class="font-mono">Reg: <strong class="text-white">{{ $pendaftaran->no_pendaftaran }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                    <span class="px-2.5 py-1 rounded-lg bg-white/15 text-[11px] font-bold text-white">
                        <i class="ti ti-door-enter mr-1"></i>Kelas {{ $kelas->nama_kelas ?? '-' }}
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-white/15 text-[11px] font-bold text-white">
                        <i class="ti ti-school mr-1"></i>{{ $kelas->unit->nama_unit ?? '-' }}
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-white/15 text-[11px] font-bold text-white">
                        TA {{ $activeTa->tahun_ajaran ?? '-' }} &bull; Sem. {{ ($activeSemester->semester ?? 1) == 1 ? 'Ganjil' : 'Genap' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-2.5 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Rata-Rata Nilai</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $avgNilai }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-award text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Mapel Dinilai</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $filledMapel }} <span class="text-[11px] font-semibold text-white/75">/ {{ $totalMapel }}</span></p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-books text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Mapel Tuntas (&ge;75)</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $tuntasCount }} <span class="text-[11px] font-semibold text-white/75">Mapel</span></p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-circle-check text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Ketidakhadiran</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ ($kehadiran->sakit ?? 0) + ($kehadiran->izin ?? 0) + ($kehadiran->alpa ?? 0) }} <span class="text-[11px] font-semibold text-white/75">Hari</span></p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-calendar-check text-sm text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Two-Column Detail & Preview --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">
            {{-- KIRI: Biodata Ringkas & Presensi --}}
            <div class="lg:col-span-4 space-y-3">
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-3.5 py-2 border-b border-slate-100 flex items-center gap-2 bg-slate-50/70">
                        <div class="w-6 h-6 rounded-md bg-emerald-50 border border-emerald-200/70 flex items-center justify-center" style="color: {{ $themeColor1 }};">
                            <i class="ti ti-id-badge-2 text-xs"></i>
                        </div>
                        <h3 class="text-xs font-extrabold text-slate-800 mb-0">Identitas &amp; Kehadiran</h3>
                    </div>

                    <div class="p-3.5 space-y-2 text-xs">
                        <div class="flex items-center justify-between py-1 border-b border-slate-100">
                            <span class="text-slate-400">Nama Lengkap</span>
                            <span class="font-bold text-slate-800 text-right">{{ strtoupper($siswa->nama_lengkap) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-slate-100">
                            <span class="text-slate-400">NIS / NISN</span>
                            <span class="font-mono font-semibold text-slate-700">{{ $pendaftaran->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-slate-100">
                            <span class="text-slate-400">Kelas / Unit</span>
                            <span class="font-bold text-slate-800">{{ $kelas->nama_kelas ?? '-' }} ({{ $kelas->unit->nama_unit ?? '-' }})</span>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-slate-100">
                            <span class="text-slate-400">Periode Rapor</span>
                            <span class="font-semibold text-slate-700">{{ $activeTa->tahun_ajaran ?? '-' }} &bull; Sem. {{ $activeSemester->semester ?? 1 }}</span>
                        </div>

                        <div class="pt-1.5">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Rekap Ketidakhadiran</span>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="p-2 rounded-lg bg-amber-50/70 border border-amber-200/60 text-center">
                                    <span class="block text-[10px] font-bold text-amber-700">Sakit</span>
                                    <span class="text-sm font-extrabold text-amber-800">{{ $kehadiran->sakit ?? 0 }}</span>
                                    <span class="text-[9px] text-amber-600 block">Hari</span>
                                </div>
                                <div class="p-2 rounded-lg bg-sky-50/70 border border-sky-200/60 text-center">
                                    <span class="block text-[10px] font-bold text-sky-700">Izin</span>
                                    <span class="text-sm font-extrabold text-sky-800">{{ $kehadiran->izin ?? 0 }}</span>
                                    <span class="text-[9px] text-sky-600 block">Hari</span>
                                </div>
                                <div class="p-2 rounded-lg bg-rose-50/70 border border-rose-200/60 text-center">
                                    <span class="block text-[10px] font-bold text-rose-700">Alpa</span>
                                    <span class="text-sm font-extrabold text-rose-800">{{ $kehadiran->alpa ?? 0 }}</span>
                                    <span class="text-[9px] text-rose-600 block">Hari</span>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('rapor-siswa.pdf', Crypt::encrypt($pendaftaran->no_pendaftaran)) }}" method="POST" target="_blank" class="pt-2">
                            @csrf
                            <button type="submit"
                                class="w-full h-[36px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer shadow-xs"
                                style="background-color: {{ $themeColor1 }};">
                                <i class="ti ti-file-type-pdf text-sm"></i>
                                <span>Download Dokumen Rapor PDF</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- KANAN: Preview Nilai Akhir Akademik --}}
            <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                <th colspan="4" class="px-3.5 py-2 border-b border-white/15">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <i class="ti ti-table text-sm text-white/90"></i>
                                            <span class="text-xs font-extrabold tracking-wide">Preview Nilai Akhir Akademik</span>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $totalMapel }} Mata Pelajaran</span>
                                    </div>
                                </th>
                            </tr>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1.5 px-3 w-10 text-center">No</th>
                                <th class="py-1.5 px-3">Mata Pelajaran</th>
                                <th class="py-1.5 px-3 w-28 text-center">Keterangan</th>
                                <th class="py-1.5 px-3 w-24 text-center">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @php $index = 1; @endphp
                            @forelse ($subjects as $mapel)
                                @if ($mapel->children->count() > 0)
                                    <tr class="bg-slate-50/90">
                                        <td class="py-1.5 px-3 text-center font-bold text-slate-500">{{ $index++ }}</td>
                                        <td colspan="3" class="py-1.5 px-3 font-bold text-slate-800">
                                            <i class="ti ti-folder text-amber-500 mr-1"></i>{{ $mapel->nama_matpel }}
                                        </td>
                                    </tr>
                                    @foreach ($mapel->children as $child)
                                        @php $nilai = $child->grade->nilai_rapor ?? 0; @endphp
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="py-1.5 px-3 text-center text-slate-300"><i class="ti ti-point text-xs"></i></td>
                                            <td class="py-1.5 px-3 pl-6 text-slate-700 font-medium">
                                                <i class="ti ti-corner-down-right text-emerald-600 text-xs mr-1"></i>{{ $child->nama_matpel }}
                                            </td>
                                            <td class="py-1.5 px-3 text-center">
                                                @if($nilai >= 75)
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Tuntas</span>
                                                @elseif($nilai > 0)
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">Belum Tuntas</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-400 border border-slate-200/70">Belum Dinilai</span>
                                                @endif
                                            </td>
                                            <td class="py-1.5 px-3 text-center">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-extrabold {{ $nilai >= 75 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : ($nilai > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200/70' : 'bg-slate-100 text-slate-400 border border-slate-200/70') }}">
                                                    {{ $nilai }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    @php $nilai = $mapel->grade->nilai_rapor ?? 0; @endphp
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-1.5 px-3 text-center font-semibold text-slate-400">{{ $index++ }}</td>
                                        <td class="py-1.5 px-3 font-bold text-slate-800">{{ $mapel->nama_matpel }}</td>
                                        <td class="py-1.5 px-3 text-center">
                                            @if($nilai >= 75)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Tuntas</span>
                                            @elseif($nilai > 0)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">Belum Tuntas</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-400 border border-slate-200/70">Belum Dinilai</span>
                                            @endif
                                        </td>
                                        <td class="py-1.5 px-3 text-center">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-extrabold {{ $nilai >= 75 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : ($nilai > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200/70' : 'bg-slate-100 text-slate-400 border border-slate-200/70') }}">
                                                {{ $nilai }}
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400 text-xs">Belum ada mata pelajaran aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($totalMapel > 0)
                            <tfoot>
                                <tr class="bg-slate-50 border-t border-slate-200 text-xs font-bold">
                                    <td colspan="3" class="py-2 px-3 text-right text-slate-600">Rata-Rata Nilai Keseluruhan</td>
                                    <td class="py-2 px-3 text-center font-mono text-sm font-extrabold" style="color: {{ $themeColor1 }};">{{ $avgNilai }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
