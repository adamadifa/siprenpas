@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $isScanIn = ($status == 'in');
    $foto = $isScanIn ? $presensi->foto_in : $presensi->foto_out;
    $jamScan = $isScanIn ? $presensi->jam_in : $presensi->jam_out;
    $lokasiScan = $isScanIn ? $presensi->lokasi_in : $presensi->lokasi_out;
    $titleScan = $isScanIn ? 'Presensi Masuk (IN)' : 'Presensi Pulang (OUT)';

    $fotoExists = !empty($foto) && Storage::disk('public')->exists('/uploads/absensi/' . $foto);

    $hasGps = false;
    $latScan = null;
    $lngScan = null;
    if (!empty($lokasiScan) && str_contains($lokasiScan, ',')) {
        $parts = explode(',', $lokasiScan);
        if (count($parts) >= 2 && is_numeric(trim($parts[0])) && is_numeric(trim($parts[1]))) {
            $latScan = (float) trim($parts[0]);
            $lngScan = (float) trim($parts[1]);
            $hasGps = true;
        }
    }

    $terlambat = null;
    if ($isScanIn && !empty($presensi->jam_in) && !empty($presensi->jam_masuk)) {
        $jam_masuk_ref = $presensi->tanggal . ' ' . $presensi->jam_masuk;
        $terlambat = hitungjamterlambat($presensi->jam_in, $jam_masuk_ref);
    }
@endphp

<div class="space-y-3.5">

    <!-- ================= 1. HEADER STATUS BANNER ================= -->
    <div class="p-3.5 rounded-xl border {{ $isScanIn ? 'bg-emerald-50/80 border-emerald-200/80' : 'bg-blue-50/80 border-blue-200/80' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg text-white flex items-center justify-center text-lg shrink-0 shadow-2xs"
                 style="background-color: {{ $isScanIn ? $themeColor1 : '#2563eb' }};">
                <i class="ti {{ $isScanIn ? 'ti-login-2' : 'ti-logout-2' }}"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider {{ $isScanIn ? 'text-emerald-800' : 'text-blue-800' }}">
                        {{ $titleScan }}
                    </span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-[11px] text-slate-600 font-semibold tabular-nums">
                        {{ DateToIndo($presensi->tanggal) }}
                    </span>
                </div>
                <div class="text-lg sm:text-xl font-black text-slate-900 tracking-tight flex items-baseline gap-1 mt-0.5 tabular-nums">
                    {{ !empty($jamScan) ? date('H:i:s', strtotime($jamScan)) : '--:--:--' }}
                    <span class="text-[11px] font-semibold text-slate-500">WIB</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-center">
            @if($isScanIn)
                @if($terlambat && ($terlambat['menitterlambat'] ?? 0) > 0)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 text-xs font-bold border border-rose-200 tabular-nums">
                        <i class="ti ti-alert-triangle text-sm"></i>
                        <span>Terlambat {{ $terlambat['menitterlambat'] }} Menit</span>
                    </span>
                @elseif(!empty($jamScan))
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200">
                        <i class="ti ti-circle-check text-sm"></i>
                        <span>Tepat Waktu</span>
                    </span>
                @endif
            @else
                @if(!empty($jamScan))
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 text-xs font-bold border border-blue-200">
                        <i class="ti ti-circle-check text-sm"></i>
                        <span>Pulang Tercatat</span>
                    </span>
                @endif
            @endif
        </div>
    </div>

    <!-- ================= 2. TWO-COLUMN GRID: LEFT (INFO & PHOTO) / RIGHT (MAP & GPS) ================= -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5">

        <!-- Left Column: Identity & Photo Selfie (Span 5) -->
        <div class="md:col-span-5 space-y-3 flex flex-col justify-between">
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 space-y-2.5">
                <div class="flex items-center gap-2.5">
                    @if(!empty($presensi->foto) && Storage::disk('public')->exists('photos/karyawan/' . $presensi->foto))
                        <img src="{{ getfotoKaryawan($presensi->foto) }}" alt="{{ $presensi->nama_lengkap }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200/90 shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-slate-200 text-slate-700 font-extrabold flex items-center justify-center border border-slate-300/70 text-sm shrink-0">
                            {{ strtoupper(substr($presensi->nama_lengkap, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <h4 class="font-bold text-slate-800 text-xs sm:text-sm truncate mb-0.5" title="{{ $presensi->nama_lengkap }}">
                            {{ textCamelCase($presensi->nama_lengkap) }}
                        </h4>
                        <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                            <span class="font-bold text-slate-700 bg-white px-1.5 py-0.5 rounded border border-slate-200 tabular-nums">{{ $presensi->npp }}</span>
                            <span>&bull;</span>
                            <span class="truncate font-semibold text-slate-700">{{ $presensi->nama_unit ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-200/70 grid grid-cols-2 gap-2 text-[11px]">
                    <div>
                        <span class="text-slate-400 block text-[10px]">Jabatan</span>
                        <span class="font-semibold text-slate-700 truncate block">{{ $presensi->nama_jabatan ?: 'Pegawai' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px]">Shift / Jam Kerja</span>
                        <span class="font-semibold text-slate-700 truncate block tabular-nums">
                            {{ $presensi->nama_jam_kerja ?: '-' }}
                            @if(!empty($presensi->jam_masuk))
                                <span class="text-slate-400 font-normal">({{ substr($presensi->jam_masuk, 0, 5) }}-{{ substr($presensi->jam_pulang, 0, 5) }})</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex-1 flex flex-col">
                @if ($fotoExists)
                    <div class="relative rounded-xl overflow-hidden border border-slate-200/90 bg-slate-100 group flex-1 min-h-[200px]">
                        <img src="{{ url('/storage/uploads/absensi/' . $foto) }}"
                             alt="Foto {{ $titleScan }}"
                             class="w-full h-full min-h-[200px] max-h-[280px] object-cover object-center">
                        <div class="absolute inset-x-0 bottom-0 bg-slate-900/70 flex items-center justify-between p-2.5">
                            <span class="inline-flex items-center gap-1 text-white text-[11px] font-semibold">
                                <i class="ti ti-camera"></i>
                                <span>Verifikasi Wajah</span>
                            </span>
                            <a href="{{ url('/storage/uploads/absensi/' . $foto) }}"
                               target="_blank"
                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-white hover:bg-slate-100 text-slate-800 text-[10.5px] font-bold transition">
                                <i class="ti ti-external-link"></i>
                                <span>Buka Foto</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-5 text-center flex flex-col items-center justify-center flex-1 min-h-[180px]">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center text-xl border border-slate-200 mb-2">
                            <i class="ti ti-fingerprint"></i>
                        </div>
                        <h5 class="text-xs font-bold text-slate-800 mb-0.5">Presensi Mesin / Tanpa Foto</h5>
                        <p class="text-[11px] text-slate-400 max-w-[220px] leading-relaxed">
                            Absensi tercatat langsung dari mesin biometrik atau RFID tanpa tangkapan kamera selfie.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: GPS Location & Map (Span 7) -->
        <div class="md:col-span-7 flex flex-col space-y-2.5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="ti ti-map-pin text-sm" style="color: {{ $themeColor1 }};"></i>
                    <h4 class="text-xs font-bold text-slate-700">Verifikasi Lokasi GPS</h4>
                </div>
                @if($hasGps)
                    <a href="https://www.google.com/maps?q={{ $latScan }},{{ $lngScan }}"
                       target="_blank"
                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 text-[11px] font-semibold transition active:scale-95">
                        <i class="ti ti-map-2 text-xs"></i>
                        <span>Buka Google Maps</span>
                    </a>
                @endif
            </div>

            @if($hasGps)
                <div class="relative rounded-xl overflow-hidden border border-slate-200/90 bg-slate-100 flex-1 min-h-[250px]">
                    <div id="presensiMap" class="w-full h-full min-h-[250px] z-10"></div>
                </div>

                <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                    <div class="flex items-center gap-1.5 text-slate-600 tabular-nums">
                        <i class="ti ti-current-location text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span>Koordinat: <strong class="text-slate-800">{{ $latScan }}, {{ $lngScan }}</strong></span>
                    </div>
                    <div class="flex items-center gap-1.5 text-slate-500">
                        <i class="ti ti-building text-slate-400"></i>
                        <span>Kantor: <strong class="text-slate-700">{{ $cabang->nama_cabang ?? 'Pusat' }}</strong> (Rad: {{ $cabang->radius_cabang ?? 100 }}m)</span>
                    </div>
                </div>
            @else
                <div class="flex-1 rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-6 flex flex-col items-center justify-center text-center min-h-[250px]">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl border border-amber-200 mb-2.5">
                        <i class="ti ti-map-pin-off"></i>
                    </div>
                    <h5 class="text-xs sm:text-sm font-bold text-slate-800 mb-1">Titik Koordinat GPS Tidak Tersedia</h5>
                    <p class="text-[11px] text-slate-500 max-w-sm mb-3 leading-relaxed">
                        Data kehadiran ini dicatat langsung tanpa koordinat GPS seluler (dari mesin biometrik kantor atau absensi manual).
                    </p>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-white border border-slate-200 text-[11px] text-slate-600">
                        <i class="ti ti-building-community" style="color: {{ $themeColor1 }};"></i>
                        <span>Pusat Absensi: <strong class="text-slate-800">{{ $cabang->nama_cabang ?? 'Pusat' }}</strong> (Radius {{ $cabang->radius_cabang ?? 100 }}m)</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- ================= 3. FOOTER ACTIONS ================= -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
        <button type="button"
                class="h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition active:scale-95 cursor-pointer"
                data-bs-dismiss="modal">
            Tutup
        </button>
    </div>
</div>

@if($hasGps)
<script>
    setTimeout(function() {
        try {
            const mapContainer = document.getElementById('presensiMap');
            if (!mapContainer) return;

            const latEmployee = {{ $latScan }};
            const lngEmployee = {{ $lngScan }};
            const latOffice = {{ $latitude ?? 0 }};
            const lngOffice = {{ $longitude ?? 0 }};
            const radiusOffice = {{ $cabang->radius_cabang ?? 100 }};

            const map = L.map('presensiMap', {
                center: [latEmployee, lngEmployee],
                zoom: 16,
                scrollWheelZoom: false
            });

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const employeeMarker = L.marker([latEmployee, lngEmployee]).addTo(map);
            employeeMarker.bindPopup(`
                <div class="text-xs font-sans">
                    <strong class="font-bold text-slate-800">{{ $presensi->nama_lengkap }}</strong><br>
                    <span class="text-slate-500 font-medium">{{ $titleScan }}</span><br>
                    <span class="text-emerald-700 font-bold">${latEmployee.toFixed(6)}, ${lngEmployee.toFixed(6)}</span>
                </div>
            `).openPopup();

            if (latOffice !== 0 && lngOffice !== 0) {
                const officeCircle = L.circle([latOffice, lngOffice], {
                    color: '#e11d48',
                    fillColor: '#f43f5e',
                    fillOpacity: 0.15,
                    radius: radiusOffice
                }).addTo(map);
                officeCircle.bindPopup(`<div class="text-xs font-sans"><strong>Radius Kantor ({{ $cabang->nama_cabang ?? 'Pusat' }})</strong><br>${radiusOffice} meter</div>`);
            }

            setTimeout(() => map.invalidateSize(), 300);
            setTimeout(() => map.invalidateSize(), 600);
        } catch (e) {
            console.error("Map initialization error:", e);
        }
    }, 200);
</script>
@endif
