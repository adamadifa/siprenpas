@php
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

<div class="space-y-4">

    <!-- ================= 1. HEADER STATUS BANNER ================= -->
    <div class="p-3.5 sm:p-4 rounded-2xl border {{ $isScanIn ? 'bg-gradient-to-r from-emerald-50 to-teal-50/80 border-emerald-200/80' : 'bg-gradient-to-r from-blue-50 to-indigo-50/80 border-blue-200/80' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl {{ $isScanIn ? 'bg-emerald-600 text-white' : 'bg-blue-600 text-white' }} flex items-center justify-center text-xl shrink-0 shadow-sm">
                <i class="ti {{ $isScanIn ? 'ti-login-2' : 'ti-logout-2' }}"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-black uppercase tracking-wider {{ $isScanIn ? 'text-emerald-800' : 'text-blue-800' }}">
                        {{ $titleScan }}
                    </span>
                    <span class="text-slate-300">•</span>
                    <span class="text-xs text-slate-600 font-semibold">
                        {{ DateToIndo($presensi->tanggal) }}
                    </span>
                </div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-baseline gap-1 mt-0.5">
                    {{ !empty($jamScan) ? date('H:i:s', strtotime($jamScan)) : '--:--:--' }}
                    <span class="text-xs font-semibold text-slate-500">WIB</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-center">
            @if($isScanIn)
                @if($terlambat && ($terlambat['menitterlambat'] ?? 0) > 0)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-100 text-rose-800 text-xs font-bold border border-rose-200 shadow-2xs">
                        <i class="ti ti-alert-triangle text-sm"></i>
                        <span>Terlambat {{ $terlambat['menitterlambat'] }} Menit</span>
                    </span>
                @elseif(!empty($jamScan))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200 shadow-2xs">
                        <i class="ti ti-circle-check text-sm"></i>
                        <span>Tepat Waktu</span>
                    </span>
                @endif
            @else
                @if(!empty($jamScan))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-100 text-blue-800 text-xs font-bold border border-blue-200 shadow-2xs">
                        <i class="ti ti-circle-check text-sm"></i>
                        <span>Pulang Tercatat</span>
                    </span>
                @endif
            @endif
        </div>
    </div>

    <!-- ================= 2. TWO-COLUMN GRID: LEFT (INFO & PHOTO) / RIGHT (MAP & GPS) ================= -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        
        <!-- Left Column: Identity & Photo Selfie (Span 5) -->
        <div class="md:col-span-5 space-y-3.5 flex flex-col justify-between">
            
            <!-- Employee Card -->
            <div class="p-3.5 bg-slate-50/90 rounded-2xl border border-slate-200/90 space-y-3 shadow-2xs">
                <div class="flex items-center gap-3">
                    @if(!empty($presensi->foto) && Storage::disk('public')->exists('photos/karyawan/' . $presensi->foto))
                        <img src="{{ getfotoKaryawan($presensi->foto) }}" alt="{{ $presensi->nama_lengkap }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200/90 shadow-2xs shrink-0">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-800 font-extrabold flex items-center justify-center border border-emerald-200 text-sm shadow-2xs shrink-0">
                            {{ strtoupper(substr($presensi->nama_lengkap, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <h4 class="font-bold text-slate-800 text-sm truncate mb-0.5" title="{{ $presensi->nama_lengkap }}">
                            {{ textCamelCase($presensi->nama_lengkap) }}
                        </h4>
                        <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                            <span class="font-mono font-bold text-slate-700 bg-white px-1.5 py-0.2 rounded border border-slate-200">{{ $presensi->npp }}</span>
                            <span>•</span>
                            <span class="truncate font-semibold text-slate-700">{{ $presensi->nama_unit ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-2.5 border-t border-slate-200/70 grid grid-cols-2 gap-2 text-[11px]">
                    <div>
                        <span class="text-slate-400 block text-[10px]">Jabatan:</span>
                        <span class="font-semibold text-slate-700 truncate block">{{ $presensi->nama_jabatan ?: 'Pegawai' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px]">Shift / Jam Kerja:</span>
                        <span class="font-semibold text-slate-700 truncate block">
                            {{ $presensi->nama_jam_kerja ?: '-' }}
                            @if(!empty($presensi->jam_masuk))
                                <span class="text-slate-400 font-normal">({{ substr($presensi->jam_masuk, 0, 5) }}-{{ substr($presensi->jam_pulang, 0, 5) }})</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Photo Selfie or Placeholder -->
            <div class="flex-1 flex flex-col">
                @if ($fotoExists)
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200/90 shadow-2xs bg-slate-100 group flex-1 min-h-[220px]">
                        <img src="{{ url('/storage/uploads/absensi/' . $foto) }}" 
                             alt="Foto {{ $titleScan }}" 
                             class="w-full h-full min-h-[220px] max-h-[300px] object-cover object-center group-hover:scale-102 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent flex items-end justify-between p-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold border border-white/20">
                                <i class="ti ti-camera"></i>
                                <span>Verifikasi Wajah</span>
                            </span>
                            <a href="{{ url('/storage/uploads/absensi/' . $foto) }}" 
                               target="_blank" 
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white/90 hover:bg-white text-slate-800 text-[11px] font-bold shadow-xs transition active:scale-95">
                                <i class="ti ti-external-link"></i>
                                <span>Buka Foto</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-6 text-center flex flex-col items-center justify-center flex-1 min-h-[200px]">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl border border-emerald-100 shadow-2xs mb-2">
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
        <div class="md:col-span-7 flex flex-col space-y-3">
            
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs font-bold border border-emerald-200">
                        <i class="ti ti-map-pin"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Verifikasi Lokasi GPS</h4>
                </div>
                @if($hasGps)
                    <a href="https://www.google.com/maps?q={{ $latScan }},{{ $lngScan }}" 
                       target="_blank" 
                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-semibold transition active:scale-95 shadow-2xs">
                        <i class="ti ti-map-2 text-xs"></i>
                        <span>Buka Google Maps</span>
                    </a>
                @endif
            </div>

            @if($hasGps)
                <!-- Leaflet Map Container -->
                <div class="relative rounded-2xl overflow-hidden border border-slate-200/90 shadow-inner bg-slate-100 flex-1 min-h-[260px] sm:min-h-[290px]">
                    <div id="presensiMap" class="w-full h-full min-h-[260px] sm:min-h-[290px] z-10"></div>
                </div>

                <!-- Meta Location Info Strip -->
                <div class="p-3 bg-slate-50/90 rounded-2xl border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] shadow-2xs">
                    <div class="flex items-center gap-2 text-slate-600">
                        <i class="ti ti-current-location text-emerald-600 text-sm"></i>
                        <span>Koordinat: <code class="font-mono font-bold text-emerald-800 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200/70">{{ $latScan }}, {{ $lngScan }}</code></span>
                    </div>
                    <div class="flex items-center gap-1.5 text-slate-500">
                        <i class="ti ti-building text-slate-400"></i>
                        <span>Kantor: <strong class="text-slate-700">{{ $cabang->nama_cabang ?? 'Pusat' }}</strong> (Rad: {{ $cabang->radius_cabang ?? 100 }}m)</span>
                    </div>
                </div>
            @else
                <!-- Empty GPS Card -->
                <div class="flex-1 rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 p-6 sm:p-8 flex flex-col items-center justify-center text-center min-h-[260px] sm:min-h-[290px]">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-3xl border border-amber-200 shadow-2xs mb-3">
                        <i class="ti ti-map-pin-off"></i>
                    </div>
                    <h5 class="text-sm font-bold text-slate-800 mb-1">Titik Koordinat GPS Tidak Tersedia</h5>
                    <p class="text-xs text-slate-500 max-w-sm mb-4 leading-relaxed">
                        Data kehadiran ini dicatat langsung tanpa koordinat GPS seluler (biasanya dari mesin biometrik kantor atau absensi manual).
                    </p>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-[11px] text-slate-600 shadow-2xs">
                        <i class="ti ti-building-community text-emerald-600"></i>
                        <span>Pusat Absensi: <strong class="text-slate-800">{{ $cabang->nama_cabang ?? 'Pusat' }}</strong> (Radius {{ $cabang->radius_cabang ?? 100 }}m)</span>
                    </div>
                </div>
            @endif

        </div>

    </div>

    <!-- ================= 3. FOOTER ACTIONS ================= -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
        <button type="button" 
                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition active:scale-95 cursor-pointer" 
                data-bs-dismiss="modal">
            <i class="ti ti-x mr-1"></i> Tutup
        </button>
    </div>

</div>

<!-- ================= LEAFLET MAP INITIALIZATION ================= -->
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
            
            // Marker Employee
            const employeeMarker = L.marker([latEmployee, lngEmployee]).addTo(map);
            employeeMarker.bindPopup(`
                <div class="text-xs font-sans">
                    <strong class="font-bold text-slate-800">{{ $presensi->nama_lengkap }}</strong><br>
                    <span class="text-slate-500 font-medium">{{ $titleScan }}</span><br>
                    <span class="font-mono text-emerald-700 font-bold">${latEmployee.toFixed(6)}, ${lngEmployee.toFixed(6)}</span>
                </div>
            `).openPopup();
            
            // Office Circle
            if (latOffice !== 0 && lngOffice !== 0) {
                const officeCircle = L.circle([latOffice, lngOffice], {
                    color: '#e11d48',
                    fillColor: '#f43f5e',
                    fillOpacity: 0.15,
                    radius: radiusOffice
                }).addTo(map);
                officeCircle.bindPopup(`<div class="text-xs font-sans"><strong>Radius Kantor ({{ $cabang->nama_cabang ?? 'Pusat' }})</strong><br>${radiusOffice} meter</div>`);
            }
            
            // Invalidate size once modal transition finishes
            setTimeout(() => map.invalidateSize(), 300);
            setTimeout(() => map.invalidateSize(), 600);
        } catch (e) {
            console.error("Map initialization error:", e);
        }
    }, 200);
</script>
@endif
