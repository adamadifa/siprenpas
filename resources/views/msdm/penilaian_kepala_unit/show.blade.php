@extends('layouts.app')
@section('titlepage', 'Detail Penilaian Kepala Unit')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
@endphp

@section('content')
<div class="space-y-4">

    {{-- 1. HEADER & ACTIONS --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('penilaiankepalaunit.index') }}"
               class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center shadow-xs transition shrink-0">
                <i class="ti ti-arrow-left text-base"></i>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight">Hasil Penilaian Kepala Unit</h1>
                <p class="text-[11px] text-slate-500">
                    {{ $penilaian->nama_kepala }} &bull; {{ $penilaian->unit->nama_unit ?? $penilaian->kode_unit }}
                </p>
            </div>
        </div>

        <div class="flex flex-col sm:items-end gap-2">
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                    <i class="ti ti-smart-home text-xs"></i> Dashboard
                </a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <a href="{{ route('penilaiankepalaunit.index') }}" class="hover:text-slate-800 transition-colors">Penilaian Kepala Unit</a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span class="font-bold text-slate-800">Detail</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('penilaiankepalaunit.cetak', Crypt::encrypt($penilaian->id)) }}"
                   target="_blank"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-xs shadow-xs transition">
                    <i class="ti ti-printer text-sm"></i>
                    <span>Cetak Resmi</span>
                </a>
                @can('penilaiankepalaunit.edit')
                    <a href="{{ route('penilaiankepalaunit.edit', Crypt::encrypt($penilaian->id)) }}"
                       class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition"
                       style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-edit text-sm"></i>
                        <span>Edit Angket</span>
                    </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- 2. SUMMARY BANNER --}}
    <div class="rounded-xl text-white p-4 sm:p-5 shadow-xs relative overflow-hidden"
         style="background: linear-gradient(135deg, {{ $themeColor1 }} 0%, {{ $themeColor2 }} 100%);">
        <div class="absolute -right-6 -bottom-8 text-white/10 pointer-events-none">
            <i class="ti ti-award text-[140px]"></i>
        </div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
            <div class="lg:col-span-7 space-y-2">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/15 border border-white/20 text-white">
                        <i class="ti ti-building text-xs"></i>
                        {{ $penilaian->unit->nama_unit ?? $penilaian->kode_unit }}
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/15 border border-white/20 text-white">
                        Semester {{ $penilaian->semester }}
                    </span>
                    @if($penilaian->tahunAjaran)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/15 border border-white/20 text-white tabular-nums">
                            TA {{ $penilaian->tahunAjaran->tahun_ajaran }}
                        </span>
                    @endif
                </div>

                <h2 class="text-lg sm:text-xl font-extrabold tracking-tight">{{ $penilaian->nama_kepala }}</h2>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-white/85 tabular-nums">
                    <span class="inline-flex items-center gap-1">
                        <i class="ti ti-id text-xs"></i> NPP: <strong class="text-white">{{ $penilaian->npp ?: '-' }}</strong>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <i class="ti ti-calendar text-xs"></i> {{ \Carbon\Carbon::parse($penilaian->tanggal_penilaian)->translatedFormat('l, d F Y') }}
                    </span>
                </div>

                {{-- Mini Progress Bar --}}
                <div class="pt-1 max-w-md">
                    <div class="w-full h-1.5 bg-white/20 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-300 rounded-full" style="width: {{ min(100, max(0, (float)$penilaian->nilai_akhir)) }}%;"></div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-3 gap-2.5">
                <div class="p-3 rounded-xl bg-white/10 border border-white/15 text-center tabular-nums">
                    <span class="text-[10px] text-white/80 uppercase font-bold block">Total Skor</span>
                    <span class="text-xl font-extrabold">{{ $penilaian->total_skor }}</span>
                    <span class="text-[10px] text-white/75 block">/ {{ $penilaian->skor_maksimal }}</span>
                </div>
                <div class="p-3 rounded-xl bg-white/10 border border-white/15 text-center tabular-nums">
                    <span class="text-[10px] text-white/80 uppercase font-bold block">Nilai Akhir</span>
                    <span class="text-xl font-extrabold">{{ number_format($penilaian->nilai_akhir, 2) }}%</span>
                    <span class="text-[10px] text-white/75 block">Skala 100%</span>
                </div>
                <div class="p-3 rounded-xl bg-amber-400/20 border border-amber-300/30 text-center flex flex-col justify-center">
                    <span class="text-[10px] text-amber-100 uppercase font-bold block">Predikat</span>
                    <span class="text-xs sm:text-sm font-extrabold text-amber-100 mt-1 leading-tight">{{ $penilaian->kategori_nilai }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. DISTRIBUSI SKOR & PENANDATANGAN --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
        {{-- Distribusi Skor --}}
        <div class="lg:col-span-7 bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-700 mb-2 flex items-center gap-1.5">
                <i class="ti ti-chart-bar text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Distribusi Skor (32 Aspek)</span>
            </div>
            <div class="grid grid-cols-5 gap-2 tabular-nums">
                @for($s = 1; $s <= 5; $s++)
                    <div class="rounded-lg bg-slate-50 border border-slate-200/80 px-2 py-2 text-center">
                        <div class="text-[10px] font-bold text-slate-500">Skor {{ $s }}</div>
                        <div class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $rekapKolom[$s]['jumlah_item'] }}</div>
                        <div class="text-[10px] text-slate-400">{{ $rekapKolom[$s]['jumlah_skor'] }} poin</div>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Pejabat Penandatangan --}}
        <div class="lg:col-span-5 bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-700 mb-2 flex items-center gap-1.5">
                <i class="ti ti-writing-sign text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Pejabat Penandatangan</span>
            </div>
            <div class="space-y-1.5 text-[11px]">
                <div class="flex items-center justify-between gap-2 py-0.5 border-b border-slate-100">
                    <span class="text-slate-500">Sekretaris Pesantren</span>
                    <span class="font-bold text-slate-800 text-right">{{ $penilaian->sekretaris_pesantren ?: '-' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2 py-0.5 border-b border-slate-100">
                    <span class="text-slate-500">Kabid Pendidikan</span>
                    <span class="font-bold text-slate-800 text-right">{{ $penilaian->kabid_pendidikan ?: '-' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2 py-0.5">
                    <span class="text-slate-500">Kabid MSDM</span>
                    <span class="font-bold text-slate-800 text-right">{{ $penilaian->kabid_msdm ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($penilaian->catatan))
        <div class="bg-amber-50/80 border border-amber-200 rounded-xl p-3.5 text-xs text-amber-900 flex items-start gap-2.5">
            <i class="ti ti-notes text-base text-amber-600 shrink-0 mt-0.5"></i>
            <div>
                <div class="font-bold mb-0.5">Catatan / Rekomendasi MSDM</div>
                <p class="leading-relaxed text-[11px]">{{ $penilaian->catatan }}</p>
            </div>
        </div>
    @endif

    {{-- 4. DETAIL TABEL 32 ASPEK --}}
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="7" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-list-check text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Rincian Penilaian Administrasi ({{ $penilaian->details->count() }} Aspek)</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 tabular-nums">Maksimal: 32 &times; 5 = 160</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-white/90 text-[11px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-11 text-center">No</th>
                        <th class="py-2 px-3">Administrasi yang Dinilai</th>
                        @for($s = 1; $s <= 5; $s++)
                            <th class="py-2 px-2 w-14 text-center tabular-nums">{{ $s }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($penilaian->details as $det)
                        <tr class="even:bg-slate-50/50 hover:bg-slate-50 transition-colors">
                            <td class="py-1.5 px-3 text-center font-bold text-slate-500 text-[11px] tabular-nums">{{ $det->no_item }}.</td>
                            <td class="py-1.5 px-3 text-slate-800 font-medium text-xs">{{ $det->nama_aspek }}</td>
                            @for($s = 1; $s <= 5; $s++)
                                <td class="py-1.5 px-2 text-center">
                                    @if((int)$det->skor === $s)
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-white font-bold text-xs shadow-2xs"
                                              style="background-color: {{ $themeColor1 }};">
                                            <i class="ti ti-check text-xs"></i>
                                        </span>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-xs font-bold text-slate-800 tabular-nums">
                    <tr>
                        <td colspan="2" class="py-2 px-4 text-right">Jumlah Per Kolom (Item &times; Skor)</td>
                        @for($s = 1; $s <= 5; $s++)
                            <td class="py-2 px-2 text-center">
                                <span class="block text-slate-900">{{ $rekapKolom[$s]['jumlah_skor'] }}</span>
                                <span class="block text-[10px] text-slate-400 font-normal">{{ $rekapKolom[$s]['jumlah_item'] }} item</span>
                            </td>
                        @endfor
                    </tr>
                    <tr class="border-t border-slate-200" style="background-color: {{ $themeColor1 }}10; color: {{ $themeColor1 }};">
                        <td colspan="2" class="py-2.5 px-4 text-right font-extrabold">Jumlah Keseluruhan / Nilai Akhir</td>
                        <td colspan="5" class="py-2.5 px-4 text-center font-extrabold text-sm">
                            {{ $penilaian->total_skor }} / {{ $penilaian->skor_maksimal }} &rarr; {{ number_format($penilaian->nilai_akhir, 2) }}% ({{ $penilaian->kategori_nilai }})
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>
@endsection
