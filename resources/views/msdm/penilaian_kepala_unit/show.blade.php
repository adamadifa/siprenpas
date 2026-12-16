@extends('layouts.app')
@section('titlepage', 'Detail Penilaian Kepala Unit')

@section('content')
<div class="space-y-6">

    <!-- ================= 1. HEADER & ACTIONS ================= -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
        <div class="flex items-center gap-3">
            <a href="{{ route('penilaiankepalaunit.index') }}" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-emerald-700 flex items-center justify-center shadow-2xs transition">
                <i class="ti ti-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight">Hasil Penilaian Kepala Unit</h1>
                <p class="text-xs text-slate-500 font-medium">
                    {{ $penilaian->nama_kepala }} &bull; {{ $penilaian->unit->nama_unit ?? $penilaian->kode_unit }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('penilaiankepalaunit.cetak', Crypt::encrypt($penilaian->id)) }}"
               target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-xs transition active:scale-95">
                <i class="ti ti-printer text-sm"></i>
                <span>Cetak Format Resmi</span>
            </a>
            @can('penilaiankepalaunit.edit')
                <a href="{{ route('penilaiankepalaunit.edit', Crypt::encrypt($penilaian->id)) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-xs transition active:scale-95">
                    <i class="ti ti-edit text-sm"></i>
                    <span>Edit Angket</span>
                </a>
            @endcan
        </div>
    </div>

    <!-- ================= 2. SUMMARY BANNER ================= -->
    <div class="rounded-2xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-800 text-white p-5 sm:p-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
            <div class="md:col-span-7 space-y-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/15 border border-white/20 text-emerald-100">
                    {{ $penilaian->unit->nama_unit ?? $penilaian->kode_unit }} &bull; Semester {{ $penilaian->semester }}
                </span>
                <h2 class="text-xl sm:text-2xl font-black tracking-tight">{{ $penilaian->nama_kepala }}</h2>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-emerald-100/90">
                    <span><i class="ti ti-id mr-1"></i>NPP: <strong>{{ $penilaian->npp ?: '-' }}</strong></span>
                    <span><i class="ti ti-calendar mr-1"></i>{{ \Carbon\Carbon::parse($penilaian->tanggal_penilaian)->translatedFormat('l, d F Y') }}</span>
                    @if($penilaian->tahunAjaran)
                        <span><i class="ti ti-school mr-1"></i>TA {{ $penilaian->tahunAjaran->tahun_ajaran }}</span>
                    @endif
                </div>
            </div>

            <div class="md:col-span-5 grid grid-cols-3 gap-2.5">
                <div class="p-3 rounded-xl bg-white/10 border border-white/15 text-center">
                    <span class="text-[10px] text-emerald-200 uppercase font-bold block">Total Skor</span>
                    <span class="text-xl sm:text-2xl font-black">{{ $penilaian->total_skor }}</span>
                    <span class="text-[10px] text-emerald-200 block">/ {{ $penilaian->skor_maksimal }}</span>
                </div>
                <div class="p-3 rounded-xl bg-white/10 border border-white/15 text-center">
                    <span class="text-[10px] text-emerald-200 uppercase font-bold block">Nilai Akhir</span>
                    <span class="text-xl sm:text-2xl font-black">{{ number_format($penilaian->nilai_akhir, 2) }}%</span>
                    <span class="text-[10px] text-emerald-200 block">Skala 100%</span>
                </div>
                <div class="p-3 rounded-xl bg-amber-400/20 border border-amber-300/30 text-center flex flex-col justify-center">
                    <span class="text-[10px] text-amber-200 uppercase font-bold block">Predikat</span>
                    <span class="text-xs sm:text-sm font-black text-amber-200 mt-1">{{ $penilaian->kategori_nilai }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. DETAIL TABEL 32 ASPEK ================= -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-emerald-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ti ti-list-check text-base"></i>
                <h3 class="text-sm font-bold">Rincian Penilaian Administrasi (32 Aspek)</h3>
            </div>
            <span class="text-xs text-emerald-200 font-medium">Maksimal: 32 × 5 = 160</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead class="bg-emerald-900 text-white text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-3.5 w-12 text-center">No</th>
                        <th class="py-3 px-3.5">Administrasi yang Dinilai</th>
                        @for($s = 1; $s <= 5; $s++)
                            <th class="py-3 px-2 w-14 text-center">{{ $s }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($penilaian->details as $det)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-2.5 px-3.5 text-center font-bold text-slate-500 text-xs">{{ $det->no_item }}.</td>
                            <td class="py-2.5 px-3.5 text-slate-800 font-medium text-xs sm:text-[13px]">{{ $det->nama_aspek }}</td>
                            @for($s = 1; $s <= 5; $s++)
                                <td class="py-2 px-2 text-center">
                                    @if((int)$det->skor === $s)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-600 text-white font-bold text-xs shadow-2xs">
                                            <i class="ti ti-check"></i>
                                        </span>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-xs font-bold text-slate-800">
                    <tr>
                        <td colspan="2" class="py-3 px-4 text-right">Jumlah Per Kolom (Item × Skor)</td>
                        @for($s = 1; $s <= 5; $s++)
                            <td class="py-3 px-2 text-center">
                                <span class="block text-slate-900">{{ $rekapKolom[$s]['jumlah_skor'] }}</span>
                                <span class="block text-[10px] text-slate-400 font-normal">{{ $rekapKolom[$s]['jumlah_item'] }} item</span>
                            </td>
                        @endfor
                    </tr>
                    <tr class="bg-emerald-50/80 text-emerald-900">
                        <td colspan="2" class="py-3 px-4 text-right font-black">Jumlah Keseluruhan / Nilai Akhir</td>
                        <td colspan="5" class="py-3 px-4 text-center font-black text-sm">
                            {{ $penilaian->total_skor }} / {{ $penilaian->skor_maksimal }} &rarr; {{ number_format($penilaian->nilai_akhir, 2) }}% ({{ $penilaian->kategori_nilai }})
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if(!empty($penilaian->catatan))
        <div class="bg-amber-50/80 border border-amber-200 rounded-2xl p-4 text-xs text-amber-900">
            <div class="font-bold mb-1 flex items-center gap-1.5">
                <i class="ti ti-notes text-base text-amber-600"></i>
                <span>Catatan / Rekomendasi MSDM:</span>
            </div>
            <p class="leading-relaxed">{{ $penilaian->catatan }}</p>
        </div>
    @endif

</div>
@endsection
