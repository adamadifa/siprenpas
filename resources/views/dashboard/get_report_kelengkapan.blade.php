{{-- Report Kelengkapan Data: Standar V2 UI_GUIDELINES.md --}}
@php
    $themeColor1 = '#064e3b';
    $themeColor2 = '#0f766e';
@endphp

<div class="space-y-3.5">

    <!-- ================= 1. STATISTIC CARDS STRIP (SINGLE GRADIENT STRIP) ================= -->
    @if(isset($summary))
    <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
         style="background-color: {{ $themeColor1 }};">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">

            <!-- Metrik 1: Total Santri -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Total Santri</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ number_format($summary['total_santri'] ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">
                        Mapel Aktif: {{ $summary['total_mapel_aktif'] ?? 0 }}/{{ $summary['total_mapel'] ?? 0 }}
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-users text-3xl sm:text-4xl"></i>
                </div>
            </div>

            <!-- Metrik 2: Profil Lengkap -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Profil Lengkap</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ $summary['persen_santri_lengkap'] ?? 0 }}%
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">
                        {{ number_format($summary['total_santri_lengkap'] ?? 0, 0, ',', '.') }} santri lengkap
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-id-badge text-3xl sm:text-4xl"></i>
                </div>
            </div>

            <!-- Metrik 3: Ploting Rombel -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Ploting Rombel</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ $summary['persen_santri_plotted'] ?? 0 }}%
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">
                        {{ number_format($summary['total_santri_plotted'] ?? 0, 0, ',', '.') }} masuk rombel
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-layout-grid text-3xl sm:text-4xl"></i>
                </div>
            </div>

            <!-- Metrik 4: Kesiapan Jadwal -->
            <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                <div class="space-y-0.5 min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block truncate">Kesiapan Jadwal</span>
                    <span class="text-lg sm:text-xl font-black text-white tabular-nums block leading-tight">
                        {{ $summary['persen_jadwal'] ?? 0 }}%
                    </span>
                    <span class="text-[10px] text-white/60 block truncate">
                        {{ $summary['total_kelas_jadwal'] ?? 0 }}/{{ $summary['total_kelas'] ?? 0 }} rombel siap
                    </span>
                </div>
                <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                    <i class="ti ti-calendar-time text-3xl sm:text-4xl"></i>
                </div>
            </div>

        </div>
    </div>
    @endif

    <!-- ================= 2. GRID CARDS VIEW (viewMode === 'list') ================= -->
    <div x-show="viewMode === 'list'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
        @forelse ($reportData as $data)
            @php
                $score = $data['overall_score'];
                if ($score >= 80) {
                    $scoreBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    $scoreLabel = 'Sangat Siap';
                } elseif ($score >= 50) {
                    $scoreBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                    $scoreLabel = 'Cukup Siap';
                } else {
                    $scoreBadge = 'bg-rose-50 text-rose-700 border-rose-200';
                    $scoreLabel = 'Perlu Tindakan';
                }

                // Resolve Unit Logo
                $logoSrc = null;
                if (!empty($data['unit']->logo) && Storage::disk('public')->exists($data['unit']->logo)) {
                    $logoSrc = asset('storage/' . $data['unit']->logo);
                } elseif (!empty($data['unit']->logo) && file_exists(public_path('storage/' . $data['unit']->logo))) {
                    $logoSrc = asset('storage/' . $data['unit']->logo);
                } else {
                    $namaLower = strtolower($data['unit']->nama_unit);
                    if (str_contains($namaLower, 'tk') || str_contains($namaLower, 'calisa') || str_contains($namaLower, 'rabbani')) {
                        $logoSrc = asset('assets/img/logo/tk.png');
                    } elseif (str_contains($namaLower, 'sd') || str_contains($namaLower, 'sdit')) {
                        $logoSrc = asset('assets/img/logo/sdit.png');
                    } elseif (str_contains($namaLower, 'mdu')) {
                        $logoSrc = asset('assets/img/logo/mdu.png');
                    } elseif (str_contains($namaLower, 'mts')) {
                        $logoSrc = asset('assets/img/logo/mts.png');
                    } elseif (str_contains($namaLower, 'ma') || str_contains($namaLower, 'aliyah')) {
                        $logoSrc = asset('assets/img/logo/ma.png');
                    } elseif (str_contains($namaLower, 'asrama') || str_contains($namaLower, 'pesantren')) {
                        $logoSrc = asset('assets/img/logo/asrama.png');
                    } elseif (file_exists(public_path('assets/img/logo/persisalamin.png'))) {
                        $logoSrc = asset('assets/img/logo/persisalamin.png');
                    }
                }
            @endphp

            <div class="bg-white border border-slate-200/80 rounded-xl p-3 sm:p-3.5 shadow-2xs hover:shadow-xs transition-all duration-200 group flex flex-col justify-between">
                <div>
                    <!-- Header Card (Kode + Skor) -->
                    <div class="pb-2 mb-2.5 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-black uppercase tracking-wider text-white tabular-nums"
                                  style="background-color: {{ $themeColor1 }};">
                                {{ $data['unit']->kode_unit }}
                            </span>
                            <span class="text-[11px] font-bold text-slate-400 tabular-nums">#{{ $loop->iteration }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $scoreBadge }} tabular-nums">
                            {{ $score }}% &bull; {{ $scoreLabel }}
                        </span>
                    </div>

                    <!-- Unit Identity -->
                    <div class="flex items-center gap-2.5 mb-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-50 border border-slate-200/80 flex items-center justify-center p-1 overflow-hidden shrink-0">
                            @if ($logoSrc)
                                <img src="{{ $logoSrc }}" alt="{{ $data['unit']->nama_unit }}" class="w-full h-full object-contain">
                            @else
                                <span class="font-black text-slate-700 text-[10px] uppercase">{{ substr($data['unit']->nama_unit, 0, 3) }}</span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 truncate" title="{{ $data['unit']->nama_unit }}">
                                {{ $data['unit']->nama_unit }}
                            </h3>
                            <p class="text-[11px] text-slate-400 truncate">Total {{ number_format($data['santri']['total']) }} santri aktif</p>
                        </div>
                    </div>

                    <!-- 4 Pillars Breakdown (Compact) -->
                    <div class="space-y-2 text-xs">
                        <!-- 1. Kurikulum / Mapel -->
                        <div class="flex items-center justify-between py-1">
                            <span class="text-slate-600 font-medium flex items-center gap-1.5">
                                <i class="ti ti-books text-sm text-slate-400"></i>
                                <span>Kurikulum / Mapel</span>
                            </span>
                            <div class="flex items-center gap-1.5">
                                <span class="font-bold text-slate-800 tabular-nums">{{ $data['mapel']['aktif'] }} Aktif</span>
                                <span class="px-1.5 py-0.5 text-[10px] font-bold rounded {{ $data['mapel']['aktif'] > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $data['mapel']['status'] }}
                                </span>
                            </div>
                        </div>

                        <!-- 2. Jadwal Pelajaran -->
                        @if($data['has_jadwal'])
                            <div class="pt-1.5 border-t border-slate-100 space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600 font-medium flex items-center gap-1.5">
                                        <i class="ti ti-calendar-time text-sm text-slate-400"></i>
                                        <span>Jadwal Pelajaran</span>
                                    </span>
                                    <button type="button"
                                            class="btn-view-jadwal text-[11px] font-bold text-slate-700 hover:text-emerald-800 hover:underline inline-flex items-center gap-0.5 cursor-pointer tabular-nums"
                                            data-kode-unit="{{ $data['unit']->kode_unit }}">
                                        <span>{{ $data['jadwal']['kelas_terjadwal'] }}/{{ $data['jadwal']['total_kelas'] }} Kelas</span>
                                        <i class="ti ti-chevron-right text-[10px]"></i>
                                    </button>
                                </div>
                                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500" style="width: {{ $data['jadwal']['persen'] }}%; background-color: {{ $themeColor2 }};"></div>
                                </div>
                            </div>
                        @endif

                        <!-- 3. Kelengkapan Berkas -->
                        <div class="pt-1.5 border-t border-slate-100 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600 font-medium flex items-center gap-1.5">
                                    <i class="ti ti-id-badge text-sm text-slate-400"></i>
                                    <span>Berkas Santri</span>
                                </span>
                                <button type="button"
                                        class="btn-view-santri-belum-lengkap text-[11px] font-bold {{ $data['santri']['belum_lengkap'] > 0 ? 'text-amber-600 hover:text-amber-800' : 'text-slate-700 hover:text-emerald-800' }} hover:underline inline-flex items-center gap-1 cursor-pointer tabular-nums"
                                        data-kode-unit="{{ $data['unit']->kode_unit }}">
                                    <span>{{ $data['santri']['lengkap'] }}/{{ $data['santri']['total'] }}</span>
                                    @if($data['santri']['belum_lengkap'] > 0)
                                        <span class="px-1.5 py-0.2 bg-amber-50 text-amber-700 rounded text-[9px] font-bold">({{ $data['santri']['belum_lengkap'] }} Belum)</span>
                                    @endif
                                </button>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500" style="width: {{ $data['santri']['persen'] }}%; background-color: {{ $themeColor2 }};"></div>
                            </div>
                        </div>

                        <!-- 4. Ploting Rombel -->
                        <div class="pt-1.5 border-t border-slate-100 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600 font-medium flex items-center gap-1.5">
                                    <i class="ti ti-users-group text-sm text-slate-400"></i>
                                    <span>Ploting Rombel</span>
                                </span>
                                <button type="button"
                                        class="btn-view-santri-belum-plot text-[11px] font-bold {{ $data['ploting']['belum_plotted'] > 0 ? 'text-amber-600 hover:text-amber-800' : 'text-slate-700 hover:text-emerald-800' }} hover:underline inline-flex items-center gap-1 cursor-pointer tabular-nums"
                                        data-kode-unit="{{ $data['unit']->kode_unit }}">
                                    <span>{{ $data['ploting']['plotted'] }}/{{ $data['ploting']['total'] }}</span>
                                    @if($data['ploting']['belum_plotted'] > 0)
                                        <span class="px-1.5 py-0.2 bg-amber-50 text-amber-700 rounded text-[9px] font-bold">({{ $data['ploting']['belum_plotted'] }} Belum)</span>
                                    @endif
                                </button>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500" style="width: {{ $data['ploting']['persen'] }}%; background-color: {{ $themeColor2 }};"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Card -->
                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-[11px] text-slate-400 font-medium">Status: <strong class="text-slate-700">{{ $scoreLabel }}</strong></span>
                    <button type="button"
                            class="btn-view-santri-belum-lengkap inline-flex items-center gap-1 h-7 px-2.5 rounded-lg text-[11px] font-bold text-white transition active:scale-95 cursor-pointer hover:opacity-90"
                            style="background-color: {{ $themeColor1 }};"
                            data-kode-unit="{{ $data['unit']->kode_unit }}">
                        <i class="ti ti-list-details text-xs"></i>
                        <span>Detail Santri</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-xl border border-slate-200/80 shadow-2xs text-slate-400">
                <i class="ti ti-folder-x text-3xl block mb-2 mx-auto"></i>
                <p class="text-xs font-semibold">Tidak ada data unit yang dapat ditampilkan.</p>
            </div>
        @endforelse
    </div>

    <!-- ================= 3. TABLE VIEW (viewMode === 'table', 2-ROW THEAD) ================= -->
    <div x-show="viewMode === 'table'" class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="8" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-school text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Rekap Kesiapan 4 Pilar Data per Unit</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 tabular-nums">Total: {{ count($reportData) }} Unit</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 text-center w-10">No</th>
                        <th class="py-2 px-3">Kode</th>
                        <th class="py-2 px-3">Unit / Jenjang</th>
                        <th class="py-2 px-3 text-center">Mapel Aktif</th>
                        <th class="py-2 px-3 text-center">Jadwal Kelas</th>
                        <th class="py-2 px-3 text-center">Berkas Santri</th>
                        <th class="py-2 px-3 text-center">Ploting Rombel</th>
                        <th class="py-2 px-3 text-center">Skor &amp; Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($reportData as $data)
                        @php
                            $score = $data['overall_score'];
                            if ($score >= 80) {
                                $badgeCls = 'bg-emerald-50 text-emerald-700';
                            } elseif ($score >= 50) {
                                $badgeCls = 'bg-amber-50 text-amber-700';
                            } else {
                                $badgeCls = 'bg-rose-50 text-rose-700';
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-mono font-bold text-slate-800">{{ $data['unit']->kode_unit }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800">{{ $data['unit']->nama_unit }}</td>
                            <td class="py-1.5 px-3 text-center tabular-nums font-semibold text-slate-700">{{ $data['mapel']['aktif'] }}</td>
                            <td class="py-1.5 px-3 text-center tabular-nums">
                                @if($data['has_jadwal'])
                                    <button type="button" class="btn-view-jadwal font-semibold text-slate-700 hover:text-emerald-700 hover:underline cursor-pointer" data-kode-unit="{{ $data['unit']->kode_unit }}">
                                        {{ $data['jadwal']['kelas_terjadwal'] }}/{{ $data['jadwal']['total_kelas'] }} ({{ $data['jadwal']['persen'] }}%)
                                    </button>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center tabular-nums">
                                <button type="button" class="btn-view-santri-belum-lengkap font-semibold {{ $data['santri']['belum_lengkap'] > 0 ? 'text-amber-600' : 'text-emerald-700' }} hover:underline cursor-pointer" data-kode-unit="{{ $data['unit']->kode_unit }}">
                                    {{ $data['santri']['lengkap'] }}/{{ $data['santri']['total'] }} ({{ $data['santri']['persen'] }}%)
                                </button>
                            </td>
                            <td class="py-1.5 px-3 text-center tabular-nums">
                                <button type="button" class="btn-view-santri-belum-plot font-semibold {{ $data['ploting']['belum_plotted'] > 0 ? 'text-amber-600' : 'text-emerald-700' }} hover:underline cursor-pointer" data-kode-unit="{{ $data['unit']->kode_unit }}">
                                    {{ $data['ploting']['plotted'] }}/{{ $data['ploting']['total'] }} ({{ $data['ploting']['persen'] }}%)
                                </button>
                            </td>
                            <td class="py-1.5 px-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold tabular-nums {{ $badgeCls }}">
                                        {{ $score }}%
                                    </span>
                                    <button type="button"
                                            class="btn-view-santri-belum-lengkap w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 flex items-center justify-center transition cursor-pointer"
                                            data-kode-unit="{{ $data['unit']->kode_unit }}"
                                            title="Detail Santri">
                                        <i class="ti ti-eye text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400 text-xs">Tidak ada data unit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
