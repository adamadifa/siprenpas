@extends('layouts.app')
@section('titlepage', 'Detail Pendaftaran Peserta Got Talent')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
@endphp

@section('content')
<div class="space-y-4">

    {{-- 1. PAGE HEADER & ACTIONS --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('pendaftarangottalent.index') }}"
               class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center shadow-xs transition shrink-0">
                <i class="ti ti-arrow-left text-base"></i>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight">Detail Pendaftaran Peserta</h1>
                <p class="text-[11px] text-slate-500">
                    Informasi lengkap identitas peserta, kontak sekolah, serta cabang perlombaan yang diikuti
                </p>
            </div>
        </div>

        <div class="flex flex-col sm:items-end gap-2">
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                    <i class="ti ti-smart-home text-xs"></i> Dashboard
                </a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <a href="{{ route('pendaftarangottalent.index') }}" class="hover:text-slate-800 transition-colors">Pendaftaran Got Talent</a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span class="font-bold text-slate-800">Detail</span>
            </nav>

            @can('pendaftarangottalent.edit')
                <button type="button"
                        class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition cursor-pointer editPendaftaranGotTalent"
                        style="background-color: {{ $themeColor1 }};"
                        id_pendaftaran="{{ Crypt::encrypt($pendaftaranGotTalent->id) }}">
                    <i class="ti ti-edit text-sm"></i>
                    <span>Edit Data Peserta</span>
                </button>
            @endcan
        </div>
    </div>

    {{-- 2. MAIN DETAIL CARD --}}
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4"
             style="background: linear-gradient(135deg, {{ $themeColor1 }} 0%, {{ $themeColor2 }} 100%);">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-white/15 text-white flex items-center justify-center text-xl border border-white/20 shrink-0">
                    <i class="ti ti-user-check"></i>
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ $pendaftaranGotTalent->nama_lengkap }}</h2>
                    <div class="flex flex-wrap items-center gap-2.5 mt-1 text-xs text-white/85">
                        <span class="font-bold bg-white/15 px-2.5 py-0.5 rounded-md text-white border border-white/20 tabular-nums">
                            {{ $pendaftaranGotTalent->nomor_register }}
                        </span>
                        <span>Asal: <strong class="text-white">{{ $pendaftaranGotTalent->asal_sekolah }}</strong></span>
                    </div>
                </div>
            </div>

            @if($pendaftaranGotTalent->jenjangPendidikan)
                <span class="px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-800 shadow-xs self-start sm:self-center inline-flex items-center gap-1.5">
                    <i class="ti ti-school text-sm" style="color: {{ $themeColor1 }};"></i>
                    <span>{{ $pendaftaranGotTalent->jenjangPendidikan->jenjang_pendidikan }}</span>
                </span>
            @endif
        </div>

        <div class="p-5 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
                <div class="space-y-3">
                    <h3 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5 pb-2 border-b border-slate-100">
                        <i class="ti ti-user text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span>Biodata &amp; Informasi Pribadi</span>
                    </h3>

                    <div class="space-y-2">
                        <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                            <span class="text-slate-500">Tempat, Tanggal Lahir</span>
                            <span class="font-bold text-slate-800 text-right tabular-nums">{{ $pendaftaranGotTalent->tempat_lahir ?? '-' }}, {{ $pendaftaranGotTalent->tanggal_lahir ? date('d F Y', strtotime($pendaftaranGotTalent->tanggal_lahir)) : '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                            <span class="text-slate-500">No. Handphone / WA</span>
                            @if ($pendaftaranGotTalent->no_hp)
                                @php
                                    preg_match('/\d{9,15}/', $pendaftaranGotTalent->no_hp, $phoneMatches);
                                    $cleanPhone = !empty($phoneMatches[0]) ? preg_replace('/^0/', '62', $phoneMatches[0]) : null;
                                @endphp
                                @if ($cleanPhone)
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"
                                       class="inline-flex items-center gap-1 font-bold text-emerald-700 hover:underline tabular-nums">
                                        <i class="ti ti-brand-whatsapp text-emerald-600 text-sm"></i>
                                        <span>{{ $pendaftaranGotTalent->no_hp }}</span>
                                    </a>
                                @else
                                    <span class="font-bold text-slate-800 tabular-nums">{{ $pendaftaranGotTalent->no_hp }}</span>
                                @endif
                            @else
                                <span class="font-bold text-slate-400">-</span>
                            @endif
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                            <span class="text-slate-500">Email</span>
                            <span class="font-bold text-slate-800">{{ $pendaftaranGotTalent->email ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 gap-2">
                            <span class="text-slate-500">Alamat Domisili</span>
                            <span class="font-bold text-slate-800 text-right max-w-[65%]">{{ $pendaftaranGotTalent->alamat_rumah ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5 pb-2 border-b border-slate-100">
                        <i class="ti ti-building-community text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span>Asal Sekolah &amp; Pendaftaran</span>
                    </h3>

                    <div class="space-y-2">
                        <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                            <span class="text-slate-500">Nama Sekolah Asal</span>
                            <span class="font-bold text-slate-800 text-right">{{ $pendaftaranGotTalent->asal_sekolah ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                            <span class="text-slate-500">Alamat Sekolah</span>
                            <span class="font-bold text-slate-800 text-right max-w-[65%]">{{ $pendaftaranGotTalent->alamat_sekolah ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                            <span class="text-slate-500">Waktu Mendaftar</span>
                            <span class="font-bold text-slate-800 tabular-nums">{{ $pendaftaranGotTalent->created_at ? $pendaftaranGotTalent->created_at->translatedFormat('d F Y, H:i') : '-' }} WIB</span>
                        </div>
                        <div class="flex justify-between py-1 gap-2">
                            <span class="text-slate-500">Terakhir Diperbarui</span>
                            <span class="font-bold text-slate-800 tabular-nums">{{ $pendaftaranGotTalent->updated_at ? $pendaftaranGotTalent->updated_at->translatedFormat('d F Y, H:i') : '-' }} WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cabang Perlombaan yang Diikuti --}}
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="ti ti-trophy text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span>Cabang Perlombaan yang Diikuti</span>
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums"
                          style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">
                        {{ $pendaftaranGotTalent->perlombaan ? $pendaftaranGotTalent->perlombaan->count() : 0 }} Cabang Dipilih
                    </span>
                </div>

                @if ($pendaftaranGotTalent->perlombaan && $pendaftaranGotTalent->perlombaan->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($pendaftaranGotTalent->perlombaan as $perlombaan)
                            <div class="p-3.5 bg-slate-50/70 border border-slate-200/90 rounded-xl flex items-start justify-between gap-2.5">
                                <div class="flex items-start gap-2.5 min-w-0">
                                    <div class="w-7 h-7 rounded-lg font-bold flex items-center justify-center text-[11px] shrink-0 tabular-nums"
                                         style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                                        {{ $loop->iteration }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 text-xs">
                                            {{ $perlombaan->jenis_perlombaan }}
                                        </div>
                                        <div class="text-[11px] text-indigo-600 font-semibold mt-0.5">
                                            {{ $perlombaan->jenjangPendidikan->jenjang_pendidikan ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 tabular-nums">
                                    @if (!is_null($perlombaan->biaya_pendaftaran) && $perlombaan->biaya_pendaftaran > 0)
                                        <span class="font-bold text-[11px] text-slate-800 bg-white px-2 py-0.5 rounded-md border border-slate-200 block">
                                            Rp {{ formatRupiah($perlombaan->biaya_pendaftaran) }}
                                        </span>
                                    @else
                                        <span class="font-bold text-[11px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200 block">
                                            Gratis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-5 bg-slate-50 border border-slate-200 rounded-xl text-center text-slate-400 text-xs">
                        <i class="ti ti-trophy-off text-xl mb-1 block"></i>
                        <span>Peserta belum memilih cabang perlombaan.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

<x-modal-form id="mdleditPendaftaranGotTalent" size="modal-lg" show="loadeditPendaftaranGotTalent" title="Edit Pendaftaran Got Talent" icon="ti ti-edit" />

@endsection

@push('myscript')
<script>
    $(function() {
        $(document).on("click", ".editPendaftaranGotTalent", function(e) {
            var id_pendaftaran = $(this).attr("id_pendaftaran");
            e.preventDefault();
            $('#mdleditPendaftaranGotTalent').modal("show");
            $("#loadeditPendaftaranGotTalent").html(`
                <div class="text-center py-6">
                    <div class="spinner-border text-emerald-600" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Memuat formulir...</p>
                </div>
            `);
            $("#loadeditPendaftaranGotTalent").load("{{ url('/pendaftaran-got-talent') }}/" + id_pendaftaran + "/edit");
        });
    });
</script>
@endpush
