@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<div class="space-y-3.5">
    @if ($peserta->count() > 0)
        <div class="p-3 rounded-xl border flex items-center justify-between"
             style="background-color: {{ $themeColor1 }}10; border-color: {{ $themeColor1 }}25;">
            <div class="flex items-center gap-2 text-xs text-slate-700 font-bold">
                <i class="ti ti-users text-base" style="color: {{ $themeColor1 }};"></i>
                <span>Total <strong class="tabular-nums" style="color: {{ $themeColor1 }};">{{ $peserta->count() }} Peserta</strong> Terdaftar pada Cabang Ini</span>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white border border-slate-200"
                  style="color: {{ $themeColor1 }};">
                Data Terverifikasi
            </span>
        </div>

        <div class="border border-slate-200/90 rounded-xl overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                    <thead class="text-white font-bold uppercase tracking-wider text-[10.5px]" style="background-color: {{ $themeColor1 }};">
                        <tr>
                            <th class="py-2.5 px-3 w-10 text-center">No</th>
                            <th class="py-2.5 px-3">No. Register</th>
                            <th class="py-2.5 px-3">Nama Lengkap</th>
                            <th class="py-2.5 px-3">Jenjang</th>
                            <th class="py-2.5 px-3">Asal Sekolah</th>
                            <th class="py-2.5 px-3">No. HP / WA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                        @foreach ($peserta as $index => $p)
                            <tr class="even:bg-slate-50/50 hover:bg-slate-50 transition-colors">
                                <td class="py-2 px-3 text-center text-slate-400 font-bold tabular-nums">
                                    {{ $index + 1 }}
                                </td>
                                <td class="py-2 px-3 font-bold tabular-nums" style="color: {{ $themeColor1 }};">
                                    {{ $p->nomor_register }}
                                </td>
                                <td class="py-2 px-3 font-bold text-slate-800">
                                    {{ $p->nama_lengkap }}
                                </td>
                                <td class="py-2 px-3">
                                    <span class="px-2 py-0.5 rounded text-[10.5px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $p->jenjangPendidikan->jenjang_pendidikan ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-2 px-3 text-slate-600">
                                    {{ $p->asal_sekolah }}
                                </td>
                                <td class="py-2 px-3 tabular-nums">
                                    @if ($p->no_hp)
                                        @php
                                            preg_match('/\d{9,15}/', $p->no_hp, $phoneMatches);
                                            $cleanPhone = !empty($phoneMatches[0]) ? preg_replace('/^0/', '62', $phoneMatches[0]) : null;
                                        @endphp
                                        @if($cleanPhone)
                                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-1 text-emerald-700 font-semibold hover:underline">
                                                <i class="ti ti-brand-whatsapp text-emerald-600"></i>
                                                <span>{{ $p->no_hp }}</span>
                                            </a>
                                        @else
                                            <span>{{ $p->no_hp }}</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="py-8 text-center text-slate-400">
            <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 text-2xl mx-auto mb-2.5">
                <i class="ti ti-user-off"></i>
            </div>
            <h5 class="font-bold text-slate-700 text-sm">Belum Ada Peserta</h5>
            <p class="text-xs text-slate-400 mt-0.5">Cabang perlombaan ini belum memiliki peserta yang terdaftar.</p>
        </div>
    @endif
</div>

<div class="mt-3 pt-3 border-t border-slate-100 flex justify-end">
    <button type="button" class="h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer" data-bs-dismiss="modal">
        Tutup
    </button>
</div>
