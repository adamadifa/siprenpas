@extends('layouts.app')
@section('titlepage', 'Detail Siswa - ' . $siswa->nama_lengkap)

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $fotoSiswa = !empty($siswa->foto) ? $siswa->foto : null;
@endphp

@section('content')
<div class="w-full space-y-3.5">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ti ti-school text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Profil & Biodata Siswa</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Informasi detail biodata, domisili, dan data orang tua santri
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <a href="{{ route('siswa.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-database text-sm"></i>
                    <span>Siswa</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Detail</span>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('siswa.index') }}" class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-bold border border-slate-200/80 rounded-lg text-xs shadow-2xs transition active:scale-95">
                    <i class="ti ti-arrow-left text-sm"></i>
                    <span>Kembali ke Data Siswa</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= 2. PROFILE HERO BANNER CARD ================= -->
    <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs overflow-hidden">
        <!-- Solid Banner Strip (Anti-Gradient) -->
        <div class="h-24 sm:h-28 relative" style="background-color: {{ $themeColor1 }};">
            <div class="absolute top-3.5 right-3.5">
                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-white/15 text-white border border-white/25">
                    Tahun Masuk {{ $siswa->tahun_masuk ?? '-' }}
                </span>
            </div>
        </div>

        <!-- Profile Info Bar -->
        <div class="px-4 sm:px-6 pb-5 pt-0 relative">
            <div class="flex flex-col sm:flex-row items-center sm:items-end justify-between gap-4 -mt-12 sm:-mt-14">

                <!-- Avatar & Identity -->
                <div class="flex flex-col sm:flex-row items-center sm:items-end gap-3.5 text-center sm:text-left">
                    <div class="relative shrink-0">
                        <div class="w-24 h-28 sm:w-28 sm:h-32 rounded-xl bg-white p-1 shadow-md ring-4 ring-white overflow-hidden border border-slate-200">
                            @if ($fotoSiswa && Storage::disk('public')->exists('photos/pendaftaran/' . $fotoSiswa))
                                <img src="{{ asset('storage/photos/pendaftaran/' . $fotoSiswa) }}" alt="{{ $siswa->nama_lengkap }}" class="w-full h-full object-cover rounded-lg">
                            @elseif ($fotoSiswa && Storage::disk('public')->exists('photos/siswa/' . $fotoSiswa))
                                <img src="{{ asset('storage/photos/siswa/' . $fotoSiswa) }}" alt="{{ $siswa->nama_lengkap }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <div class="w-full h-full rounded-lg {{ $siswa->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }} flex flex-col items-center justify-center font-black text-2xl">
                                    {{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        @if($siswa->jenis_kelamin == 'L')
                            <span class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs ring-2 ring-white shadow-xs" title="Laki-laki">
                                <i class="ti ti-gender-male"></i>
                            </span>
                        @else
                            <span class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-rose-500 text-white flex items-center justify-center text-xs ring-2 ring-white shadow-xs" title="Perempuan">
                                <i class="ti ti-gender-female"></i>
                            </span>
                        @endif
                    </div>

                    <div class="space-y-1 sm:pb-1">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                {{ ucwords(strtolower($siswa->nama_lengkap)) }}
                            </h2>
                            @if($siswa->jenis_kelamin == 'L')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">
                                    Laki-laki
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                    Perempuan
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1 font-bold text-slate-800 font-mono bg-slate-100 px-2 py-0.5 rounded border border-slate-200 text-[11px]">
                                ID: {{ $siswa->id_siswa }}
                            </span>
                            <span class="inline-flex items-center gap-1 font-semibold text-slate-700 bg-slate-50 px-2 py-0.5 rounded border border-slate-200/80 text-[11px]">
                                NISN: {{ $siswa->nisn ?? '-' }}
                            </span>
                            <span class="inline-flex items-center gap-1 font-bold text-white px-2 py-0.5 rounded text-[11px]"
                                  style="background-color: {{ $themeColor1 }};">
                                Masuk {{ $siswa->tahun_masuk ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ================= 3. DETAIL CONTENT GRID ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3.5">

        <!-- Left: Biodata & Wilayah -->
        <div class="space-y-3.5">
            <!-- Biodata Diri Card -->
            <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs p-3.5 sm:p-4 space-y-3">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-200/80">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-200/70 flex items-center justify-center text-sm font-bold shadow-2xs" style="color: {{ $themeColor1 }};">
                        <i class="ti ti-user"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-800 leading-tight">1. Biodata Lengkap Santri</h3>
                        <p class="text-[11px] text-slate-500">Data pribadi kelahiran dan status dalam keluarga</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="space-y-0.5">
                        <span class="text-slate-400 block font-medium text-[11px]">Tempat Lahir</span>
                        <span class="font-bold text-slate-800">{{ $siswa->tempat_lahir ?? '-' }}</span>
                    </div>

                    <div class="space-y-0.5">
                        <span class="text-slate-400 block font-medium text-[11px]">Tanggal Lahir</span>
                        <span class="font-bold text-slate-800">
                            {{ !empty($siswa->tanggal_lahir) ? DateToIndo($siswa->tanggal_lahir) : '-' }}
                        </span>
                    </div>

                    <div class="space-y-0.5">
                        <span class="text-slate-400 block font-medium text-[11px]">Anak Ke-</span>
                        <span class="font-bold text-slate-800">{{ $siswa->anak_ke ?? '-' }}</span>
                    </div>

                    <div class="space-y-0.5">
                        <span class="text-slate-400 block font-medium text-[11px]">Jumlah Saudara</span>
                        <span class="font-bold text-slate-800">{{ $siswa->jumlah_saudara ?? '-' }} orang</span>
                    </div>
                </div>
            </div>

            <!-- Domisili & Wilayah Card -->
            <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs p-3.5 sm:p-4 space-y-3">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-200/80">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-200/70 flex items-center justify-center text-sm font-bold shadow-2xs" style="color: {{ $themeColor1 }};">
                        <i class="ti ti-map-pins"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-800 leading-tight">2. Alamat & Domisili</h3>
                        <p class="text-[11px] text-slate-500">Lokasi tempat tinggal dan wilayah administratif</p>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="space-y-1">
                        <span class="text-slate-400 block font-medium text-[11px]">Alamat Lengkap</span>
                        <p class="font-semibold text-slate-800 leading-relaxed p-2.5 bg-slate-50/80 rounded-lg border border-slate-200">
                            {{ $siswa->alamat ?? '-' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block font-medium text-[11px]">Provinsi</span>
                            <span class="font-bold text-slate-800">{{ $siswa->province_name ?? '-' }}</span>
                        </div>

                        <div class="space-y-0.5">
                            <span class="text-slate-400 block font-medium text-[11px]">Kabupaten / Kota</span>
                            <span class="font-bold text-slate-800">{{ $siswa->regency_name ?? '-' }}</span>
                        </div>

                        <div class="space-y-0.5">
                            <span class="text-slate-400 block font-medium text-[11px]">Kecamatan</span>
                            <span class="font-bold text-slate-800">{{ $siswa->district_name ?? '-' }}</span>
                        </div>

                        <div class="space-y-0.5">
                            <span class="text-slate-400 block font-medium text-[11px]">Desa / Kelurahan</span>
                            <span class="font-bold text-slate-800">{{ $siswa->village_name ?? '-' }}</span>
                        </div>

                        <div class="space-y-0.5">
                            <span class="text-slate-400 block font-medium text-[11px]">Kode Pos</span>
                            <span class="font-bold text-slate-800 font-mono">{{ $siswa->kode_pos ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Data Orang Tua / Wali -->
        <div class="space-y-3.5">
            <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs p-3.5 sm:p-4 space-y-3">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-200/80">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-200/70 flex items-center justify-center text-sm font-bold shadow-2xs" style="color: {{ $themeColor1 }};">
                        <i class="ti ti-users-group"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-800 leading-tight">3. Data Orang Tua / Wali</h3>
                        <p class="text-[11px] text-slate-500">Informasi keluarga, ayah, ibu, dan kontak darurat</p>
                    </div>
                </div>

                <!-- No KK & Kontak -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs p-3 bg-slate-50 rounded-xl border border-slate-200/80">
                    <div class="space-y-0.5">
                        <span class="text-slate-400 block font-medium text-[11px]">Nomor Kartu Keluarga (KK)</span>
                        <span class="font-bold text-slate-800 font-mono">{{ $siswa->no_kk ?? '-' }}</span>
                    </div>

                    <div class="space-y-0.5">
                        <span class="text-slate-400 block font-medium text-[11px]">No. WhatsApp / HP Orang Tua</span>
                        @if(!empty($siswa->no_hp_orang_tua))
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $siswa->no_hp_orang_tua)) }}"
                               target="_blank"
                               class="font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1 transition">
                                <i class="ti ti-brand-whatsapp text-sm"></i>
                                <span>{{ $siswa->no_hp_orang_tua }}</span>
                                <i class="ti ti-external-link text-[10px] text-slate-400"></i>
                            </a>
                        @else
                            <span class="font-bold text-slate-400">-</span>
                        @endif
                    </div>
                </div>

                <!-- Ayah Card -->
                <div class="p-3 bg-slate-50/70 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                    <div class="flex items-center gap-1.5 font-bold border-b border-slate-200/80 pb-2" style="color: {{ $themeColor1 }};">
                        <i class="ti ti-user-check text-sm"></i>
                        <span>Data Ayah Kandung</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">Nama Ayah</span>
                            <span class="font-bold text-slate-900">{{ $siswa->nama_ayah ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">NIK Ayah</span>
                            <span class="font-semibold text-slate-700 font-mono">{{ $siswa->nik_ayah ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">Pendidikan</span>
                            <span class="font-semibold text-slate-700">{{ $siswa->pendidikan_ayah ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">Pekerjaan</span>
                            <span class="font-semibold text-slate-700">{{ $siswa->pekerjaan_ayah ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Ibu Card -->
                <div class="p-3 bg-slate-50/70 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                    <div class="flex items-center gap-1.5 font-bold text-rose-700 border-b border-slate-200/80 pb-2">
                        <i class="ti ti-user-heart text-sm"></i>
                        <span>Data Ibu Kandung</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">Nama Ibu</span>
                            <span class="font-bold text-slate-900">{{ $siswa->nama_ibu ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">NIK Ibu</span>
                            <span class="font-semibold text-slate-700 font-mono">{{ $siswa->nik_ibu ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">Pendidikan</span>
                            <span class="font-semibold text-slate-700">{{ $siswa->pendidikan_ibu ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-slate-400 block text-[11px]">Pekerjaan</span>
                            <span class="font-semibold text-slate-700">{{ $siswa->pekerjaan_ibu ?? '-' }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection
