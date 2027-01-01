@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<div class="space-y-3.5">
    {{-- Header Banner Info Peserta --}}
    <div class="p-3.5 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3"
         style="background-color: {{ $themeColor1 }}10; border-color: {{ $themeColor1 }}25;">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl text-white flex items-center justify-center text-lg shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-user-check"></i>
            </div>
            <div>
                <h4 class="text-sm font-extrabold text-slate-800">{{ $pendaftaranGotTalent->nama_lengkap }}</h4>
                <div class="flex items-center gap-2 mt-0.5 text-[11px] text-slate-500">
                    <span class="font-bold tabular-nums" style="color: {{ $themeColor1 }};">{{ $pendaftaranGotTalent->nomor_register }}</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>{{ $pendaftaranGotTalent->asal_sekolah }}</span>
                </div>
            </div>
        </div>
        @if($pendaftaranGotTalent->jenjangPendidikan)
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white text-indigo-700 border border-indigo-100 self-start sm:self-center">
                <i class="ti ti-school text-xs"></i>
                <span>{{ $pendaftaranGotTalent->jenjangPendidikan->jenjang_pendidikan }}</span>
            </span>
        @endif
    </div>

    {{-- Data Detail Grid Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
        <div class="p-3 bg-white border border-slate-200/90 rounded-xl space-y-2">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Identitas &amp; Kontak</div>
            <div class="space-y-1.5">
                <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                    <span class="text-slate-500">Tempat, Tgl Lahir</span>
                    <span class="font-bold text-slate-800 text-right tabular-nums">{{ $pendaftaranGotTalent->tempat_lahir ?? '-' }}, {{ $pendaftaranGotTalent->tanggal_lahir ? date('d M Y', strtotime($pendaftaranGotTalent->tanggal_lahir)) : '-' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                    <span class="text-slate-500">WhatsApp / HP</span>
                    @if($pendaftaranGotTalent->no_hp)
                        @php
                            preg_match('/\d{9,15}/', $pendaftaranGotTalent->no_hp, $phoneMatches);
                            $cleanPhone = !empty($phoneMatches[0]) ? preg_replace('/^0/', '62', $phoneMatches[0]) : null;
                        @endphp
                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="font-bold text-emerald-700 hover:underline flex items-center gap-1 tabular-nums">
                            <i class="ti ti-brand-whatsapp text-emerald-600"></i>
                            <span>{{ $pendaftaranGotTalent->no_hp }}</span>
                        </a>
                    @else
                        <span class="font-bold text-slate-800">-</span>
                    @endif
                </div>
                <div class="flex justify-between py-1 gap-2">
                    <span class="text-slate-500">Email</span>
                    <span class="font-bold text-slate-800">{{ $pendaftaranGotTalent->email ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="p-3 bg-white border border-slate-200/90 rounded-xl space-y-2">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi &amp; Waktu Pendaftaran</div>
            <div class="space-y-1.5">
                <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                    <span class="text-slate-500">Alamat Sekolah</span>
                    <span class="font-bold text-slate-800 text-right max-w-[60%] truncate" title="{{ $pendaftaranGotTalent->alamat_sekolah }}">{{ $pendaftaranGotTalent->alamat_sekolah ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100 gap-2">
                    <span class="text-slate-500">Alamat Rumah</span>
                    <span class="font-bold text-slate-800 text-right max-w-[60%] truncate" title="{{ $pendaftaranGotTalent->alamat_rumah }}">{{ $pendaftaranGotTalent->alamat_rumah ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-1 gap-2">
                    <span class="text-slate-500">Waktu Mendaftar</span>
                    <span class="font-bold text-slate-800 tabular-nums">{{ $pendaftaranGotTalent->created_at ? $pendaftaranGotTalent->created_at->translatedFormat('d F Y, H:i') : '-' }} WIB</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Cabang Perlombaan yang Diikuti --}}
    <div class="p-3.5 bg-slate-50 border border-slate-200/90 rounded-xl space-y-2.5">
        <div class="flex items-center justify-between">
            <h5 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="ti ti-trophy text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Cabang Lomba yang Diikuti</span>
            </h5>
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full tabular-nums"
                  style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                {{ $pendaftaranGotTalent->perlombaan ? $pendaftaranGotTalent->perlombaan->count() : 0 }} Lomba
            </span>
        </div>

        @if ($pendaftaranGotTalent->perlombaan && $pendaftaranGotTalent->perlombaan->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach ($pendaftaranGotTalent->perlombaan as $perlombaan)
                    <div class="p-2.5 bg-white border border-slate-200/90 rounded-lg flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-6 h-6 rounded-md font-bold flex items-center justify-center text-[10px] shrink-0 tabular-nums"
                                  style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                                {{ $loop->iteration }}
                            </span>
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 text-xs truncate">{{ $perlombaan->jenis_perlombaan }}</div>
                                <div class="text-[10px] text-indigo-600 font-semibold">{{ $perlombaan->jenjangPendidikan->jenjang_pendidikan ?? '-' }}</div>
                            </div>
                        </div>
                        <span class="font-bold text-[11px] text-slate-800 shrink-0 tabular-nums">
                            {{ !empty($perlombaan->biaya_pendaftaran) ? 'Rp ' . formatRupiah($perlombaan->biaya_pendaftaran) : 'Gratis' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4 text-xs text-slate-400 italic">
                Belum ada cabang perlombaan yang dipilih.
            </div>
        @endif
    </div>
</div>
