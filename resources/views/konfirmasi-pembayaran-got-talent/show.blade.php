@extends('layouts.app')
@section('titlepage', 'Detail Konfirmasi Pembayaran Got Talent')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
@endphp

@section('content')
<div class="space-y-4">

    {{-- 1. PAGE HEADER & BREADCRUMB --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('konfirmasi-pembayaran-got-talent.index') }}"
               class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center shadow-xs transition shrink-0">
                <i class="ti ti-arrow-left text-base"></i>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight">Detail Verifikasi Pembayaran</h1>
                <p class="text-[11px] text-slate-500">
                    Informasi detail peserta, tagihan cabang perlombaan, bukti transfer &amp; verifikasi status
                </p>
            </div>
        </div>

        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
            <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                <i class="ti ti-smart-home text-xs"></i> Dashboard
            </a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <a href="{{ route('konfirmasi-pembayaran-got-talent.index') }}" class="hover:text-slate-800 transition-colors">Konfirmasi Pembayaran</a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span class="font-bold text-slate-800">Detail</span>
        </nav>
    </div>

    {{-- 2. HERO HIGHLIGHT STATUS CARD --}}
    @php
        $isVerified = $konfirmasi->status == 'diverifikasi';
        $isRejected = $konfirmasi->status == 'ditolak';
        $heroBg = $isVerified
            ? "linear-gradient(135deg, {$themeColor1} 0%, {$themeColor2} 100%)"
            : ($isRejected
                ? "linear-gradient(135deg, #e11d48 0%, #9f1239 100%)"
                : "linear-gradient(135deg, #f59e0b 0%, #d97706 100%)");
    @endphp

    <div class="relative overflow-hidden rounded-xl p-4 sm:p-5 text-white shadow-xs" style="background: {{ $heroBg }};">
        <div class="absolute -right-8 -bottom-8 w-36 h-36 rounded-full bg-white/10 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-2xl text-white shrink-0">
                    <i class="{{ $isVerified ? 'ti ti-discount-check' : ($isRejected ? 'ti ti-circle-x' : 'ti ti-clock-hour-4') }}"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded text-[10.5px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                            {{ $konfirmasi->pendaftaran->nomor_register ?? '-' }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10.5px] font-bold uppercase bg-black/20 text-white/95">
                            {{ $konfirmasi->pendaftaran->jenjangPendidikan->jenjang_pendidikan ?? '-' }}
                        </span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight mt-1">
                        {{ $konfirmasi->pendaftaran->nama_lengkap ?? '-' }}
                    </h2>
                    <p class="text-[11px] text-white/85 mt-0.5 flex items-center gap-1">
                        <i class="ti ti-building-community text-xs"></i>
                        <span>{{ $konfirmasi->pendaftaran->asal_sekolah ?? '-' }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-2.5 border-t lg:border-t-0 border-white/20 pt-3 lg:pt-0">
                <div class="text-left lg:text-right">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80 block">
                        Nominal Transfer Terkonfirmasi
                    </span>
                    <div class="text-2xl font-extrabold tracking-tight text-white tabular-nums mt-0.5">
                        Rp {{ formatRupiah($konfirmasi->jumlah_pembayaran) }}
                    </div>
                </div>

                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white shadow-xs {{ $isVerified ? 'text-emerald-700' : ($isRejected ? 'text-rose-700' : 'text-amber-700') }}">
                    <span class="w-2 h-2 rounded-full {{ $isVerified ? 'bg-emerald-500' : ($isRejected ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
                    <span>Status: {{ $konfirmasi->status }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. TWO COLUMN DETAILED CARDS --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

        {{-- LEFT COLUMN: DETAILS & COMPETITIONS (7 COLS) --}}
        <div class="lg:col-span-7 space-y-4">

            {{-- Card 1: Cabang Perlombaan --}}
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center text-sm"
                             style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                            <i class="ti ti-trophy"></i>
                        </div>
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Pilihan Cabang Perlombaan</h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold tabular-nums"
                          style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">
                        {{ $konfirmasi->pendaftaran && $konfirmasi->pendaftaran->perlombaan ? $konfirmasi->pendaftaran->perlombaan->count() : 0 }} Lomba
                    </span>
                </div>

                <div class="p-4">
                    @if ($konfirmasi->pendaftaran && $konfirmasi->pendaftaran->perlombaan && $konfirmasi->pendaftaran->perlombaan->count() > 0)
                        <div class="space-y-2">
                            @php $totalBiayaLomba = 0; @endphp
                            @foreach ($konfirmasi->pendaftaran->perlombaan as $lomba)
                                @php $totalBiayaLomba += (float) $lomba->biaya_pendaftaran; @endphp
                                <div class="p-2.5 bg-slate-50/70 border border-slate-200/80 rounded-lg flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-7 h-7 rounded-lg text-white flex items-center justify-center text-xs shrink-0"
                                             style="background-color: {{ $themeColor1 }};">
                                            <i class="ti ti-medal"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-slate-800 truncate">{{ $lomba->jenis_perlombaan }}</div>
                                            <div class="text-[10.5px] text-slate-500 flex items-center gap-1 mt-0.5">
                                                <i class="ti ti-school text-xs text-indigo-500"></i>
                                                <span>{{ $lomba->jenjangPendidikan->jenjang_pendidikan ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0 tabular-nums">
                                        <span class="font-bold text-xs {{ !empty($lomba->biaya_pendaftaran) ? 'text-slate-800' : 'text-emerald-700' }}">
                                            {{ !empty($lomba->biaya_pendaftaran) ? 'Rp ' . formatRupiah($lomba->biaya_pendaftaran) : 'Gratis' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach

                            <div class="p-3 rounded-lg border flex items-center justify-between text-xs mt-2 tabular-nums"
                                 style="background-color: {{ $themeColor1 }}10; border-color: {{ $themeColor1 }}25; color: {{ $themeColor1 }};">
                                <span class="font-bold flex items-center gap-1.5">
                                    <i class="ti ti-calculator text-sm"></i>
                                    <span>Total Biaya Registrasi Terdaftar:</span>
                                </span>
                                <span class="font-extrabold text-sm">Rp {{ formatRupiah($totalBiayaLomba) }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic text-center py-4">Tidak ada data cabang perlombaan terkait.</p>
                    @endif
                </div>
            </div>

            {{-- Card 2: Biodata & Kontak Peserta --}}
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                        <i class="ti ti-id-badge-2"></i>
                    </div>
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Biodata &amp; Kontak Peserta</h3>
                </div>

                <div class="p-4 divide-y divide-slate-100 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-2 gap-1">
                        <span class="text-slate-500">Tempat, Tanggal Lahir</span>
                        <span class="font-semibold text-slate-800 tabular-nums">
                            {{ $konfirmasi->pendaftaran->tempat_lahir ?? '-' }}, {{ $konfirmasi->pendaftaran->tanggal_lahir ? date('d M Y', strtotime($konfirmasi->pendaftaran->tanggal_lahir)) : '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-2 gap-1">
                        <span class="text-slate-500">Nomor WhatsApp / HP</span>
                        <span class="font-semibold text-slate-800 tabular-nums">
                            @if ($konfirmasi->pendaftaran && $konfirmasi->pendaftaran->no_hp)
                                @php
                                    preg_match('/\d{9,15}/', $konfirmasi->pendaftaran->no_hp, $phoneMatches);
                                    $cleanPhone = !empty($phoneMatches[0]) ? preg_replace('/^0/', '62', $phoneMatches[0]) : null;
                                @endphp
                                @if ($cleanPhone)
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition">
                                        <i class="ti ti-brand-whatsapp text-emerald-600 text-sm"></i>
                                        <span>{{ $konfirmasi->pendaftaran->no_hp }}</span>
                                    </a>
                                @else
                                    <span>{{ $konfirmasi->pendaftaran->no_hp }}</span>
                                @endif
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-2 gap-1">
                        <span class="text-slate-500">Email Aktif</span>
                        <span class="font-semibold text-slate-800">{{ $konfirmasi->pendaftaran->email ?? '-' }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between py-2 gap-1">
                        <span class="text-slate-500 shrink-0">Alamat Rumah</span>
                        <span class="font-medium text-slate-800 text-right sm:max-w-xs">{{ $konfirmasi->pendaftaran->alamat_rumah ?? '-' }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between py-2 gap-1">
                        <span class="text-slate-500 shrink-0">Alamat Asal Sekolah</span>
                        <span class="font-medium text-slate-800 text-right sm:max-w-xs">{{ $konfirmasi->pendaftaran->alamat_sekolah ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Card 3: Rincian Pengiriman Pembayaran --}}
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center text-sm"
                         style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                        <i class="ti ti-receipt"></i>
                    </div>
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Rincian Pengiriman Pembayaran</h3>
                </div>

                <div class="p-4 divide-y divide-slate-100 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-2 gap-1">
                        <span class="text-slate-500">Tanggal Transfer</span>
                        <span class="font-semibold text-slate-800 tabular-nums">
                            {{ $konfirmasi->tanggal_pembayaran ? DateToIndo($konfirmasi->tanggal_pembayaran) : '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-2 gap-1">
                        <span class="text-slate-500">Metode Pembayaran</span>
                        <span class="font-bold text-slate-800 uppercase bg-slate-100 px-2 py-0.5 rounded border border-slate-200 text-[11px]">
                            {{ $konfirmasi->metode_pembayaran ?? 'Transfer Bank' }}
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-2 gap-1">
                        <span class="text-slate-500">Waktu Unggah Bukti</span>
                        <span class="font-semibold text-slate-800 tabular-nums">
                            {{ $konfirmasi->created_at ? $konfirmasi->created_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                        </span>
                    </div>
                    @if ($konfirmasi->keterangan)
                    <div class="py-2.5">
                        <span class="text-slate-500 block mb-1">Catatan dari Pengirim:</span>
                        <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg text-slate-700 italic text-xs leading-relaxed">
                            "{{ $konfirmasi->keterangan }}"
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: PROOF PREVIEW & VERIFICATION FORM (5 COLS) --}}
        <div class="lg:col-span-5 space-y-4">

            {{-- Card 4: Bukti Transfer --}}
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                            <i class="ti ti-photo"></i>
                        </div>
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Bukti Transfer Fisik</h3>
                    </div>
                    @if ($konfirmasi->bukti_pembayaran)
                        <a href="{{ config('app.web_url') . '/storage/' . $konfirmasi->bukti_pembayaran }}" target="_blank"
                           class="px-2.5 py-1 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-[11px] font-bold inline-flex items-center gap-1 transition">
                            <i class="ti ti-external-link text-xs"></i>
                            <span>Buka Tab Baru</span>
                        </a>
                    @endif
                </div>

                <div class="p-4 text-center">
                    @if ($konfirmasi->bukti_pembayaran)
                        @php
                            $ext = strtolower(pathinfo($konfirmasi->bukti_pembayaran, PATHINFO_EXTENSION));
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            $imageUrl = config('app.web_url') . '/storage/' . $konfirmasi->bukti_pembayaran;
                        @endphp
                        @if ($isImage)
                            <div class="relative w-full">
                                <div id="preview-image-box" class="relative p-2 bg-slate-50 border border-slate-200 rounded-xl overflow-hidden inline-block w-full">
                                    <a href="{{ $imageUrl }}" target="_blank">
                                        <img src="{{ $imageUrl }}"
                                             alt="Bukti Transfer"
                                             onerror="this.style.display='none'; document.getElementById('preview-image-box').style.display='none'; document.getElementById('preview-fallback-box').style.display='flex';"
                                             class="rounded-lg max-h-80 w-auto mx-auto object-contain cursor-zoom-in">
                                    </a>
                                    <div class="mt-2 text-[11px] text-slate-500">
                                        Klik gambar untuk melihat resolusi penuh
                                    </div>
                                </div>

                                <div id="preview-fallback-box" style="display: none;" class="py-6 flex-col items-center justify-center text-slate-400">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-2xl mb-2 mx-auto">
                                        <i class="ti ti-photo-off"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">Berkas Foto Tidak Ditemukan</span>
                                    <span class="text-[11px] text-slate-400 mt-0.5">File bukti transfer tidak tersedia di server</span>
                                    <span class="mt-2 text-[10.5px] text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded border border-slate-200">
                                        {{ basename($konfirmasi->bukti_pembayaran) }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="p-5 bg-slate-50 border border-slate-200 rounded-xl flex flex-col items-center justify-center">
                                <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-xl mb-2">
                                    <i class="ti ti-file-text"></i>
                                </div>
                                <p class="text-xs font-bold text-slate-800 mb-0.5">Dokumen Lampiran Transfer</p>
                                <p class="text-[11px] text-slate-400 mb-3">Format: .{{ strtoupper($ext) }}</p>
                                <a href="{{ $imageUrl }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white rounded-lg font-bold text-xs shadow-xs hover:opacity-90 transition"
                                   style="background-color: {{ $themeColor1 }};">
                                    <i class="ti ti-download text-sm"></i>
                                    <span>Download Bukti File</span>
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="py-6 flex flex-col items-center justify-center text-slate-400">
                            <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-2xl mb-2">
                                <i class="ti ti-photo-off"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Bukti Transfer Belum Tersedia</span>
                            <span class="text-[11px] text-slate-400 mt-0.5">Tidak ada foto atau berkas yang diunggah</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Card 5: Panel Verifikasi Admin --}}
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
                <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center text-sm"
                             style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                            <i class="ti ti-shield-check"></i>
                        </div>
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Panel Verifikasi Admin</h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                          style="background-color: {{ $themeColor1 }}12; color: {{ $themeColor1 }};">
                        Audit Pembayaran
                    </span>
                </div>

                <div class="p-4">
                    @if ($konfirmasi->status == 'pending')
                        <form action="{{ route('konfirmasi-pembayaran-got-talent.update-status', Crypt::encrypt($konfirmasi->id)) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="status" class="block text-[11px] font-bold text-slate-700 mb-1">
                                    Keputusan Verifikasi <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <select name="status" id="status" required
                                            class="w-full h-[36px] pl-3 pr-8 text-xs font-bold bg-slate-50/70 border border-slate-200 rounded-lg appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                                        <option value="diverifikasi">&#10003; Diverifikasi (Setujui Pembayaran)</option>
                                        <option value="ditolak">&#10007; Ditolak (Tidak Valid / Tidak Sesuai)</option>
                                    </select>
                                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            </div>

                            <div>
                                <label for="catatan_admin" class="block text-[11px] font-bold text-slate-700 mb-1">
                                    Catatan Verifikasi (Opsional)
                                </label>
                                <textarea name="catatan_admin" id="catatan_admin" rows="3"
                                          placeholder="Tuliskan catatan alasan jika ditolak atau keterangan tambahan untuk peserta..."
                                          class="w-full p-2.5 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"></textarea>
                            </div>

                            <button type="submit"
                                    class="w-full h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer"
                                    style="background-color: {{ $themeColor1 }};">
                                <i class="ti ti-device-floppy text-sm"></i>
                                <span>Simpan Keputusan Verifikasi</span>
                            </button>
                        </form>
                    @else
                        <div class="space-y-3 text-xs">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between py-1.5 border-b border-slate-100 gap-1">
                                <span class="text-slate-500">Diverifikasi Oleh</span>
                                <span class="font-bold text-slate-800 flex items-center gap-1.5">
                                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px]"
                                          style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                                        <i class="ti ti-user"></i>
                                    </span>
                                    <span>{{ $konfirmasi->verifikator->name ?? 'Administrator' }}</span>
                                </span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between py-1.5 border-b border-slate-100 gap-1">
                                <span class="text-slate-500">Waktu Verifikasi</span>
                                <span class="font-semibold text-slate-800 tabular-nums">
                                    {{ $konfirmasi->diverifikasi_pada ? $konfirmasi->diverifikasi_pada->translatedFormat('d M Y, H:i') : '-' }} WIB
                                </span>
                            </div>
                            @if ($konfirmasi->catatan_admin)
                                <div class="py-1.5">
                                    <span class="text-slate-500 block mb-1">Catatan Verifikator:</span>
                                    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg text-slate-700 text-xs leading-relaxed">
                                        {{ $konfirmasi->catatan_admin }}
                                    </div>
                                </div>
                            @endif

                            <div class="pt-2 border-t border-slate-100">
                                <button type="button" onclick="$('#form-reverify').slideToggle()"
                                        class="w-full h-[34px] px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-xs transition cursor-pointer flex items-center justify-center gap-1.5">
                                    <i class="ti ti-edit text-sm"></i>
                                    <span>Koreksi / Ubah Status Verifikasi</span>
                                </button>

                                <form id="form-reverify" style="display: none;" action="{{ route('konfirmasi-pembayaran-got-talent.update-status', Crypt::encrypt($konfirmasi->id)) }}" method="POST" class="mt-3 pt-3 border-t border-slate-100 space-y-2.5">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Status Baru</label>
                                        <div class="relative">
                                            <select name="status" class="w-full h-[36px] pl-3 pr-8 text-xs font-bold bg-slate-50/70 border border-slate-200 rounded-lg appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                                                <option value="diverifikasi" {{ $konfirmasi->status == 'diverifikasi' ? 'selected' : '' }}>&#10003; Diverifikasi (Setujui)</option>
                                                <option value="ditolak" {{ $konfirmasi->status == 'ditolak' ? 'selected' : '' }}>&#10007; Ditolak (Tidak Valid)</option>
                                            </select>
                                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Catatan Perubahan</label>
                                        <textarea name="catatan_admin" rows="2" class="w-full p-2.5 text-xs font-medium bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" placeholder="Alasan perubahan status...">{{ $konfirmasi->catatan_admin }}</textarea>
                                    </div>
                                    <button type="submit"
                                            class="w-full h-[34px] text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition cursor-pointer"
                                            style="background-color: {{ $themeColor1 }};">
                                        Simpan Perubahan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
