@extends('layouts.app')
@section('titlepage', 'Detail Anggota Koperasi')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. TOP HEADER & NAVIGATION ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <i class="ti ti-id-badge-2 text-2xl" style="color: {{ $themeColor1 }};"></i>
                <span>Detail Anggota Koperasi</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Informasi profil lengkap, identitas kependudukan, alamat domisili, dan relasi santri/karyawan
            </p>
        </div>

        <!-- Right: Breadcrumb & Actions -->
        <div class="flex flex-col md:items-end gap-2">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <a href="{{ route('anggota.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-building-bank text-sm"></i>
                    <span>Anggota</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Detail</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('anggota.index') }}" 
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-arrow-left text-sm"></i>
                    <span>Kembali</span>
                </a>
                @can('anggota.edit')
                    <button type="button" 
                            class="btnEditAnggota inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer"
                            no_anggota="{{ Crypt::encrypt($anggota->no_anggota) }}"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-edit text-sm"></i>
                        <span>Edit Profil</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. MEMBER PROFILE CARD (SOLID THEME) ================= -->
    <div class="rounded-2xl shadow-xs p-4 text-white" style="background-color: {{ $themeColor1 }};">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <!-- Left: Avatar & Primary Info -->
            <div class="flex items-center gap-3.5">
                <!-- Cute Avatar + Active Dot -->
                <div class="relative shrink-0">
                    <div class="w-14 h-14 rounded-2xl bg-white text-slate-900 flex items-center justify-center font-black text-xl shadow-xs border-2 border-white/80">
                        {{ strtoupper(substr($anggota->nama_lengkap, 0, 1)) }}
                    </div>
                    <span class="absolute -bottom-1 -right-1 w-4.5 h-4.5 rounded-full bg-emerald-400 border-2 border-white flex items-center justify-center text-emerald-950 text-[9px] font-black" title="Anggota Aktif">
                        <i class="ti ti-check"></i>
                    </span>
                </div>

                <!-- Details -->
                <div class="space-y-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-base sm:text-lg font-black text-white uppercase tracking-tight truncate m-0">
                            {{ $anggota->nama_lengkap }}
                        </h2>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-mono font-bold bg-white/15 text-white border border-white/25">
                            {{ $anggota->no_anggota }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-white text-emerald-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                        </span>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3 text-white/80 text-[11px] flex-wrap font-medium">
                        <span class="inline-flex items-center gap-1">
                            <i class="ti ti-id text-white/70"></i>
                            <span>NIK:</span>
                            <strong class="text-white font-mono">{{ $anggota->nik ?: '-' }}</strong>
                        </span>
                        <span class="text-white/40">&bull;</span>
                        <span class="inline-flex items-center gap-1">
                            <i class="ti ti-gender-bigender text-white/70"></i>
                            <span>{{ $anggota->jenis_kelamin == 'P' ? 'Perempuan' : ($anggota->jenis_kelamin == 'L' ? 'Laki-Laki' : '-') }}</span>
                        </span>
                        <span class="text-white/40">&bull;</span>
                        <span class="inline-flex items-center gap-1">
                            <i class="ti ti-school text-white/70"></i>
                            <span>{{ $anggota->pendidikan_terakhir ?: '-' }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right: Quick Stats & WhatsApp -->
            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white/15 border border-white/20 text-[11px]">
                    <i class="ti ti-school text-xs"></i>
                    <span><b>{{ $anggota->siswa ? $anggota->siswa->count() : 0 }}</b> Santri</span>
                </div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white/15 border border-white/20 text-[11px]">
                    <i class="ti ti-briefcase text-xs"></i>
                    <span><b>{{ $anggota->karyawan ? $anggota->karyawan->count() : 0 }}</b> Pegawai</span>
                </div>
                @if ($anggota->no_hp)
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $anggota->no_hp)) }}" 
                       target="_blank" 
                       class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-emerald-50 text-emerald-800 font-bold rounded-lg text-xs shadow-xs transition active:scale-95 shrink-0 cursor-pointer">
                        <i class="ti ti-brand-whatsapp text-emerald-600 text-sm"></i>
                        <span>{{ $anggota->no_hp }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- ================= 3. DETAILS GRID ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
        
        <!-- LEFT COLUMN: Data Pribadi & Data Keluarga -->
        <div class="space-y-4">

            <!-- Card 1: Data Pribadi -->
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-2.5 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs font-bold">
                            <i class="ti ti-user-check"></i>
                        </div>
                        <h3 class="text-xs font-extrabold text-white uppercase tracking-wider m-0">Data Pribadi</h3>
                    </div>
                    <span class="text-[10px] font-semibold text-white/75">Identitas</span>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <!-- No. Anggota -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-hash"></i></span>
                            <span>No. Anggota</span>
                        </span>
                        <span class="font-mono font-extrabold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200/80 text-[11px]">
                            {{ $anggota->no_anggota }}
                        </span>
                    </div>

                    <!-- NIK -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-id"></i></span>
                            <span>NIK (KTP)</span>
                        </span>
                        <span class="font-mono font-bold text-slate-800">
                            {{ $anggota->nik ?: '-' }}
                        </span>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-user"></i></span>
                            <span>Nama Lengkap</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_lengkap }}
                        </span>
                    </div>

                    <!-- Tempat, Tanggal Lahir -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-calendar"></i></span>
                            <span>Tempat, Tanggal Lahir</span>
                        </span>
                        <span class="font-semibold text-slate-800 text-right">
                            @if ($anggota->tempat_lahir || $anggota->tanggal_lahir)
                                {{ $anggota->tempat_lahir ?: '-' }}, {{ $anggota->tanggal_lahir ? DateToIndo($anggota->tanggal_lahir) : '-' }}
                            @else
                                -
                            @endif
                        </span>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-gender-bigender"></i></span>
                            <span>Jenis Kelamin</span>
                        </span>
                        <span>
                            @if ($anggota->jenis_kelamin == 'L')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    Laki-Laki
                                </span>
                            @elseif ($anggota->jenis_kelamin == 'P')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    Perempuan
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </span>
                    </div>

                    <!-- Pendidikan Terakhir -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-school"></i></span>
                            <span>Pendidikan Terakhir</span>
                        </span>
                        <span class="font-bold text-slate-800">
                            {{ $anggota->pendidikan_terakhir ?: '-' }}
                        </span>
                    </div>

                    <!-- Status Pernikahan -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-heart"></i></span>
                            <span>Status Pernikahan</span>
                        </span>
                        <span>
                            @if($anggota->status_pernikahan == 'M')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Menikah
                                </span>
                            @elseif($anggota->status_pernikahan == 'BM')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    Belum Menikah
                                </span>
                            @elseif($anggota->status_pernikahan == 'JD')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    Janda / Duda
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </span>
                    </div>

                    <!-- Nomor WhatsApp / HP -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center text-[11px]"><i class="ti ti-brand-whatsapp"></i></span>
                            <span>No. HP / WhatsApp</span>
                        </span>
                        <span class="font-mono font-bold text-emerald-700">
                            {{ $anggota->no_hp ?: '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Data Keluarga & Kerabat -->
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-2.5 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs font-bold">
                            <i class="ti ti-users-group"></i>
                        </div>
                        <h3 class="text-xs font-extrabold text-white uppercase tracking-wider m-0">Data Keluarga & Kerabat</h3>
                    </div>
                    <span class="text-[10px] font-semibold text-white/75">Keluarga</span>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <!-- Nama Pasangan -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-heart-handshake"></i></span>
                            <span>Nama Pasangan</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_pasangan ?: '-' }}
                        </span>
                    </div>

                    <!-- Pekerjaan Pasangan -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-briefcase"></i></span>
                            <span>Pekerjaan Pasangan</span>
                        </span>
                        <span class="font-semibold text-slate-800">
                            {{ $anggota->pekerjaan_pasangan ?: '-' }}
                        </span>
                    </div>

                    <!-- Nama Ibu Kandung -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-woman"></i></span>
                            <span>Nama Ibu Kandung</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_ibu ?: '-' }}
                        </span>
                    </div>

                    <!-- Nama Saudara -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-user-plus"></i></span>
                            <span>Nama Saudara</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_saudara ?: '-' }}
                        </span>
                    </div>

                    <!-- Jumlah Tanggungan -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-users"></i></span>
                            <span>Jumlah Tanggungan</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                            {{ $anggota->jml_tanggungan ? $anggota->jml_tanggungan . ' Jiwa' : '0 Jiwa' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: Alamat & Relasi Terhubung -->
        <div class="space-y-4">

            <!-- Card 3: Alamat & Domisili -->
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-2.5 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs font-bold">
                            <i class="ti ti-map-pin"></i>
                        </div>
                        <h3 class="text-xs font-extrabold text-white uppercase tracking-wider m-0">Alamat & Tempat Tinggal</h3>
                    </div>
                    <span class="text-[10px] font-semibold text-white/75">Domisili</span>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <!-- Alamat Lengkap -->
                    <div class="px-4 py-2.5 flex items-start justify-between gap-4 bg-emerald-50/25 hover:bg-emerald-50/40 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2 shrink-0">
                            <span class="w-5 h-5 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center text-[11px]"><i class="ti ti-map-pin"></i></span>
                            <span>Alamat Lengkap</span>
                        </span>
                        <span class="font-semibold text-slate-900 text-right leading-relaxed">
                            {{ $anggota->alamat ?: '-' }}
                        </span>
                    </div>

                    <!-- Desa / Kelurahan -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-building"></i></span>
                            <span>Desa / Kelurahan</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_desa ?: '-' }}
                        </span>
                    </div>

                    <!-- Kecamatan -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-building-community"></i></span>
                            <span>Kecamatan</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_kecamatan ?: '-' }}
                        </span>
                    </div>

                    <!-- Kabupaten / Kota -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-building-monument"></i></span>
                            <span>Kabupaten / Kota</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_kabupaten ?: '-' }}
                        </span>
                    </div>

                    <!-- Provinsi -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-map"></i></span>
                            <span>Provinsi</span>
                        </span>
                        <span class="font-bold text-slate-900 uppercase">
                            {{ $anggota->nama_provinsi ?: '-' }}
                        </span>
                    </div>

                    <!-- Kode Pos -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-mail"></i></span>
                            <span>Kode Pos</span>
                        </span>
                        <span class="font-mono font-bold text-slate-800">
                            {{ $anggota->kode_pos ?: '-' }}
                        </span>
                    </div>

                    <!-- Status Tempat Tinggal -->
                    <div class="px-4 py-2 flex items-center justify-between gap-4 hover:bg-emerald-50/30 transition">
                        <span class="text-slate-500 font-semibold flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]"><i class="ti ti-home"></i></span>
                            <span>Status Tempat Tinggal</span>
                        </span>
                        <span>
                            @if($anggota->status_tinggal == 'MS')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Milik Sendiri
                                </span>
                            @elseif($anggota->status_tinggal == 'MK')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    Milik Keluarga
                                </span>
                            @elseif($anggota->status_tinggal == 'SK')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    Sewa / Kontrak
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 4: Santri / Siswa Terhubung -->
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-2.5 flex items-center justify-between gap-2 text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs font-bold">
                            <i class="ti ti-school"></i>
                        </div>
                        <h3 class="text-xs font-extrabold text-white uppercase tracking-wider m-0">Santri / Siswa Terhubung</h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white border border-white/25">
                            {{ $anggota->siswa ? $anggota->siswa->count() : 0 }} Santri
                        </span>
                        <button type="button" 
                                class="btnHubungkanSiswa inline-flex items-center gap-1 px-2.5 py-1 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold rounded-md text-[11px] shadow-2xs transition active:scale-95 cursor-pointer"
                                no_anggota="{{ Crypt::encrypt($anggota->no_anggota) }}">
                            <i class="ti ti-plus text-xs"></i>
                            <span>Hubungkan</span>
                        </button>
                    </div>
                </div>

                <div class="p-4">
                    @if($anggota->siswa && $anggota->siswa->count() > 0)
                        <div class="space-y-2.5">
                            @foreach($anggota->siswa as $siswa)
                                <div class="flex items-center justify-between p-3.5 bg-white border border-slate-200/90 rounded-xl shadow-2xs hover:border-emerald-300 transition">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                            <i class="ti ti-school text-base"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-slate-900 text-xs sm:text-sm uppercase truncate">{{ $siswa->nama_lengkap }}</div>
                                            <div class="text-slate-400 text-[11px] flex items-center gap-2 mt-0.5">
                                                <span>ID: <strong class="text-slate-700">{{ $siswa->id_siswa }}</strong></span>
                                                @if($siswa->nisn)
                                                    <span>•</span>
                                                    <span>NISN: <strong class="text-slate-700">{{ $siswa->nisn }}</strong></span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" 
                                            class="btnHapusHubungan w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs shrink-0" 
                                            data-id-siswa="{{ $siswa->id_siswa }}" 
                                            title="Putuskan Hubungan">
                                        <i class="ti ti-trash text-sm"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 bg-slate-50/50 border border-dashed border-slate-200 rounded-xl text-center text-slate-400">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                <i class="ti ti-school-off"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-700">Belum Ada Santri Terhubung</div>
                            <p class="text-[11px] text-slate-400 mt-0.5 max-w-xs mx-auto">Relasikan anggota koperasi dengan santri untuk integrasi data.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card 5: Guru / Karyawan Terhubung -->
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 py-2.5 flex items-center justify-between gap-2 text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs font-bold">
                            <i class="ti ti-briefcase"></i>
                        </div>
                        <h3 class="text-xs font-extrabold text-white uppercase tracking-wider m-0">Guru / Karyawan Terhubung</h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white border border-white/25">
                            {{ $anggota->karyawan ? $anggota->karyawan->count() : 0 }} Pegawai
                        </span>
                        <button type="button" 
                                class="btnHubungkanKaryawan inline-flex items-center gap-1 px-2.5 py-1 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold rounded-md text-[11px] shadow-2xs transition active:scale-95 cursor-pointer"
                                no_anggota="{{ Crypt::encrypt($anggota->no_anggota) }}">
                            <i class="ti ti-plus text-xs"></i>
                            <span>Hubungkan</span>
                        </button>
                    </div>
                </div>

                <div class="p-4">
                    @if($anggota->karyawan && $anggota->karyawan->count() > 0)
                        <div class="space-y-2.5">
                            @foreach($anggota->karyawan as $karyawan)
                                <div class="flex items-center justify-between p-3.5 bg-white border border-slate-200/90 rounded-xl shadow-2xs hover:border-indigo-300 transition">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                            <i class="ti ti-briefcase text-base"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-slate-900 text-xs sm:text-sm uppercase truncate">{{ $karyawan->nama_lengkap }}</div>
                                            <div class="text-slate-400 text-[11px] flex items-center gap-2 mt-0.5">
                                                <span>NPP: <strong class="text-slate-700">{{ $karyawan->npp }}</strong></span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" 
                                            class="btnHapusHubunganKaryawan w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs shrink-0" 
                                            data-npp="{{ $karyawan->npp }}" 
                                            title="Putuskan Hubungan">
                                        <i class="ti ti-trash text-sm"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 bg-slate-50/50 border border-dashed border-slate-200 rounded-xl text-center text-slate-400">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                <i class="ti ti-user-off"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-700">Belum Ada Pegawai Terhubung</div>
                            <p class="text-[11px] text-slate-400 mt-0.5 max-w-xs mx-auto">Relasikan anggota koperasi dengan data karyawan untuk integrasi simpan pinjam.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>

<!-- Modal Form Edit -->
<x-modal-form id="mdlAnggota" size="modal-xl" show="loadmodalAnggota" title="Edit Anggota Koperasi" icon="ti ti-users" />

<!-- Modal Hubungkan Siswa -->
<div class="modal fade" id="mdlHubungkanSiswa" tabindex="-1" aria-labelledby="mdlHubungkanSiswaLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 580px;">
        <div class="modal-content border border-slate-200/90 shadow-2xl rounded-2xl bg-white overflow-hidden">
            <!-- Modal Header -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/90 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm shrink-0 font-bold" style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-school"></i>
                    </div>
                    <div class="min-w-0">
                        <h5 class="modal-title text-sm font-extrabold text-slate-900 tracking-tight truncate mb-0" id="mdlHubungkanSiswaLabel">Hubungkan Santri / Siswa</h5>
                        <p class="text-[11px] text-slate-500 mb-0 truncate">Relasikan anggota koperasi dengan data santri terdaftar</p>
                    </div>
                </div>
                <button type="button" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-base"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4 bg-white space-y-3.5">
                <!-- 1. Form Hubungkan Santri Baru -->
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-xl p-3.5 space-y-2.5">
                    <form id="formHubungkanSiswa" class="space-y-2.5" novalidate>
                        <input type="hidden" id="no_anggota_hidden" name="no_anggota" value="{{ Crypt::encrypt($anggota->no_anggota) }}">

                        <div class="field-group">
                            <label for="id_siswa" class="block text-[11px] font-bold text-slate-700 mb-1">
                                Pilih Santri / Siswa <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center">
                                <div class="relative flex-1 min-w-0 select2-anggota-wrap">
                                    <select class="form-select select2 w-full" id="id_siswa" name="id_siswa" required>
                                        <option value="">-- Cari Nama Siswa / ID --</option>
                                    </select>
                                </div>
                                <button type="button"
                                        class="inline-flex items-center justify-center gap-1.5 px-4 h-[36px] text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer shrink-0"
                                        id="btnSimpanHubungan"
                                        style="background-color: {{ $themeColor1 }};">
                                    <i class="ti ti-link text-sm"></i>
                                    <span>Hubungkan</span>
                                </button>
                            </div>
                        </div>

                        <div class="px-2.5 py-2 bg-emerald-50/70 border border-emerald-200/80 rounded-lg flex items-center gap-2 text-[11px] text-emerald-900">
                            <i class="ti ti-info-circle text-emerald-700 text-sm shrink-0"></i>
                            <span>Satu anggota dapat terhubung dengan beberapa santri (orang tua / wali santri).</span>
                        </div>
                    </form>
                </div>

                <!-- 2. Daftar Santri Yang Sudah Terhubung -->
                <div class="bg-white border border-slate-200/90 rounded-xl overflow-hidden">
                    <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                        <div class="flex items-center gap-1.5">
                            <i class="ti ti-list-check text-sm"></i>
                            <h6 class="text-xs font-extrabold text-white tracking-tight m-0">Santri Yang Sudah Terhubung</h6>
                        </div>
                        <span class="text-[10px] font-semibold text-white/80">Daftar Relasi</span>
                    </div>
                    <div id="siswa-terhubung" class="p-3 space-y-2 max-h-60 overflow-y-auto bg-slate-50/40"></div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-5 py-3 bg-white border-t border-slate-200/90 flex justify-end">
                <button type="button" class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hubungkan Karyawan -->
<div class="modal fade" id="mdlHubungkanKaryawan" tabindex="-1" aria-labelledby="mdlHubungkanKaryawanLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 580px;">
        <div class="modal-content border border-slate-200/90 shadow-2xl rounded-2xl bg-white overflow-hidden">
            <!-- Modal Header -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/90 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm shrink-0 font-bold" style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-briefcase"></i>
                    </div>
                    <div class="min-w-0">
                        <h5 class="modal-title text-sm font-extrabold text-slate-900 tracking-tight truncate mb-0" id="mdlHubungkanKaryawanLabel">Hubungkan Guru / Karyawan</h5>
                        <p class="text-[11px] text-slate-500 mb-0 truncate">Relasikan anggota koperasi dengan data pegawai terdaftar</p>
                    </div>
                </div>
                <button type="button" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-base"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4 bg-white space-y-3.5">
                <!-- 1. Form Hubungkan Karyawan Baru -->
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-xl p-3.5 space-y-2.5">
                    <form id="formHubungkanKaryawan" class="space-y-2.5" novalidate>
                        <input type="hidden" id="no_anggota_hidden_karyawan" name="no_anggota" value="{{ Crypt::encrypt($anggota->no_anggota) }}">

                        <div class="field-group">
                            <label for="npp" class="block text-[11px] font-bold text-slate-700 mb-1">
                                Pilih Pegawai / Karyawan <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center">
                                <div class="relative flex-1 min-w-0 select2-anggota-wrap">
                                    <select class="form-select select2 w-full" id="npp" name="npp" required>
                                        <option value="">-- Cari Nama Karyawan / NPP --</option>
                                    </select>
                                </div>
                                <button type="button"
                                        class="inline-flex items-center justify-center gap-1.5 px-4 h-[36px] text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer shrink-0"
                                        id="btnSimpanHubunganKaryawan"
                                        style="background-color: {{ $themeColor1 }};">
                                    <i class="ti ti-link text-sm"></i>
                                    <span>Hubungkan</span>
                                </button>
                            </div>
                        </div>

                        <div class="px-2.5 py-2 bg-emerald-50/70 border border-emerald-200/80 rounded-lg flex items-center gap-2 text-[11px] text-emerald-900">
                            <i class="ti ti-info-circle text-emerald-700 text-sm shrink-0"></i>
                            <span>Menghubungkan anggota dengan data karyawan memudahkan integrasi simpanan dan pembiayaan.</span>
                        </div>
                    </form>
                </div>

                <!-- 2. Daftar Karyawan Yang Sudah Terhubung -->
                <div class="bg-white border border-slate-200/90 rounded-xl overflow-hidden">
                    <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                        <div class="flex items-center gap-1.5">
                            <i class="ti ti-list-check text-sm"></i>
                            <h6 class="text-xs font-extrabold text-white tracking-tight m-0">Karyawan Yang Sudah Terhubung</h6>
                        </div>
                        <span class="text-[10px] font-semibold text-white/80">Daftar Relasi</span>
                    </div>
                    <div id="karyawan-terhubung" class="p-3 space-y-2 max-h-60 overflow-y-auto bg-slate-50/40"></div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-5 py-3 bg-white border-t border-slate-200/90 flex justify-end">
                <button type="button" class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .select2-anggota-wrap .select2-container--default .select2-selection--single {
        height: 36px !important;
        border-radius: 0.5rem !important;
        border: 1px solid #e2e8f0 !important;
        display: flex !important;
        align-items: center !important;
        padding-left: 0.5rem !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        background-color: #ffffff !important;
    }
    .select2-anggota-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important;
        color: #1e293b !important;
    }
    .select2-anggota-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 34px !important;
    }
</style>
@endsection

@push('myscript')
<script>
    $(function() {
        // Initialize Select2 in Modals
        $('#id_siswa').select2({
            dropdownParent: $('#mdlHubungkanSiswa'),
            placeholder: '-- Cari Nama Siswa / ID --',
            allowClear: true,
            width: '100%'
        });

        $('#npp').select2({
            dropdownParent: $('#mdlHubungkanKaryawan'),
            placeholder: '-- Cari Nama Karyawan / NPP --',
            allowClear: true,
            width: '100%'
        });

        // Edit Modal
        $(".btnEditAnggota").click(function(e) {
            var no_anggota = $(this).attr("no_anggota");
            e.preventDefault();
            $('#mdlAnggota').modal("show");
            $("#loadmodalAnggota").html(`
                <div class="flex flex-col items-center justify-center p-12 text-center bg-white">
                    <div class="w-9 h-9 border-3 border-emerald-500 border-t-transparent rounded-full animate-spin mb-3"></div>
                    <span class="text-slate-500 text-xs font-semibold">Memuat data profil...</span>
                </div>
            `);
            $("#loadmodalAnggota").load('/anggota/' + no_anggota + '/edit');
        });

        // Hubungkan Siswa Modal
        $(document).on('click', '.btnHubungkanSiswa', function(e) {
            e.preventDefault();
            var no_anggota = $(this).attr("no_anggota");
            $('#no_anggota_hidden').val(no_anggota);
            $('#mdlHubungkanSiswa').modal("show");

            loadSiswaOptions();
            loadSiswaTerhubung(no_anggota);
        });

        function loadSiswaOptions() {
            $.get('/anggota/get-siswa-options', function(data) {
                $('#id_siswa').html('<option value="">-- Cari Nama Siswa / ID --</option>');
                $.each(data, function(index, siswa) {
                    $('#id_siswa').append('<option value="' + siswa.id_siswa + '">' + siswa.nama_lengkap + ' (' + siswa.id_siswa + ')</option>');
                });
                $('#id_siswa').val('').trigger('change');
            });
        }

        function loadSiswaTerhubung(no_anggota) {
            $("#siswa-terhubung").html(`
                <div class="text-center py-6 text-xs text-slate-400">
                    <div class="w-6 h-6 border-2 border-emerald-500 border-t-transparent rounded-full animate-spin mx-auto mb-2"></div>
                    <span>Memuat santri terhubung...</span>
                </div>
            `);
            $.get('/anggota/get-siswa-terhubung/' + no_anggota, function(data) {
                var html = '';
                if (data.length > 0) {
                    $.each(data, function(index, siswa) {
                        html += `
                            <div class="flex items-center justify-between p-3.5 bg-white border border-slate-200/90 rounded-xl shadow-2xs hover:border-emerald-300 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                        <i class="ti ti-school text-base"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 text-xs sm:text-sm uppercase truncate">${siswa.nama_lengkap}</div>
                                        <div class="text-slate-400 text-[11px] flex items-center gap-2 mt-0.5">
                                            <span>ID: <strong class="text-slate-700">${siswa.id_siswa}</strong></span>
                                            ${siswa.nisn ? `<span>•</span><span>NISN: <strong class="text-slate-700">${siswa.nisn}</strong></span>` : ''}
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btnHapusHubungan w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs shrink-0" data-id-siswa="${siswa.id_siswa}" title="Putuskan Hubungan">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </div>
                        `;
                    });
                } else {
                    html = `
                        <div class="p-6 bg-slate-50/50 border border-dashed border-slate-200 rounded-xl text-center text-slate-400">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                <i class="ti ti-school-off"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-700">Belum Ada Santri Terhubung</div>
                            <p class="text-[11px] text-slate-400 mt-0.5 max-w-xs mx-auto">Relasikan anggota koperasi dengan santri untuk integrasi data.</p>
                        </div>
                    `;
                }
                $('#siswa-terhubung').html(html);
            });
        }

        $('#btnSimpanHubungan').click(function() {
            var btn = $(this);
            var no_anggota = $('#no_anggota_hidden').val();
            var id_siswa = $('#id_siswa').val();

            if (!id_siswa) {
                window.showWarningAlert('Silakan pilih santri/siswa terlebih dahulu.', 'Perhatian');
                return;
            }

            btn.prop('disabled', true).html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Menyimpan...</span>');

            $.post('/anggota/hubungkan-siswa', {
                _token: $('meta[name="csrf-token"]').attr('content'),
                no_anggota: no_anggota,
                id_siswa: id_siswa
            }, function(response) {
                btn.prop('disabled', false).html('<i class="ti ti-link text-sm"></i><span>Hubungkan Santri</span>');
                if (response.success) {
                    window.showSuccessAlert('Santri berhasil dihubungkan!', 'Berhasil!');
                    loadSiswaTerhubung(no_anggota);
                    $('#id_siswa').val('').trigger('change');
                } else {
                    window.showErrorAlert(response.message || 'Gagal menghubungkan siswa', 'Gagal!');
                }
            }).fail(function() {
                btn.prop('disabled', false).html('<i class="ti ti-link text-sm"></i><span>Hubungkan Santri</span>');
                window.showErrorAlert('Terjadi kesalahan sistem saat menghubungkan data', 'Error!');
            });
        });

        $(document).on('click', '.btnHapusHubungan', function() {
            var id_siswa = $(this).data('id-siswa');
            var no_anggota = $('#no_anggota_hidden').val() || "{{ Crypt::encrypt($anggota->no_anggota) }}";

            window.showDeleteConfirm({
                title: 'Putuskan Hubungan Santri?',
                message: 'Yakin ingin memutuskan hubungan santri ini dari anggota?',
                warningNote: 'Relasi santri dapat dihubungkan kembali kapan saja.',
                confirmText: 'Ya, Putuskan',
                onConfirm: () => {
                    $.post('/anggota/hapus-hubungan-siswa', {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        no_anggota: no_anggota,
                        id_siswa: id_siswa
                    }, function(response) {
                        if (response.success) {
                            window.showSuccessAlert('Hubungan santri berhasil dihapus!', 'Berhasil!');
                            setTimeout(() => location.reload(), 800);
                        } else {
                            window.showErrorAlert(response.message || 'Gagal menghapus hubungan', 'Gagal!');
                        }
                    });
                }
            });
        });

        // Hubungkan Karyawan Modal
        $(document).on('click', '.btnHubungkanKaryawan', function(e) {
            e.preventDefault();
            var no_anggota = $(this).attr("no_anggota");
            $('#no_anggota_hidden_karyawan').val(no_anggota);
            $('#mdlHubungkanKaryawan').modal("show");

            loadKaryawanOptions();
            loadKaryawanTerhubung(no_anggota);
        });

        function loadKaryawanOptions() {
            $.get('/anggota/get-karyawan-options', function(data) {
                $('#npp').html('<option value="">-- Cari Nama Karyawan / NPP --</option>');
                $.each(data, function(index, karyawan) {
                    $('#npp').append('<option value="' + karyawan.npp + '">' + karyawan.nama_lengkap + ' (' + karyawan.npp + ')</option>');
                });
                $('#npp').val('').trigger('change');
            });
        }

        function loadKaryawanTerhubung(no_anggota) {
            $("#karyawan-terhubung").html(`
                <div class="text-center py-6 text-xs text-slate-400">
                    <div class="w-6 h-6 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin mx-auto mb-2"></div>
                    <span>Memuat karyawan terhubung...</span>
                </div>
            `);
            $.get('/anggota/get-karyawan-terhubung/' + no_anggota, function(data) {
                var html = '';
                if (data.length > 0) {
                    $.each(data, function(index, karyawan) {
                        html += `
                            <div class="flex items-center justify-between p-3.5 bg-white border border-slate-200/90 rounded-xl shadow-2xs hover:border-indigo-300 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                        <i class="ti ti-briefcase text-base"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 text-xs sm:text-sm uppercase truncate">${karyawan.nama_lengkap}</div>
                                        <div class="text-slate-400 text-[11px] flex items-center gap-2 mt-0.5">
                                            <span>NPP: <strong class="text-slate-700">${karyawan.npp}</strong></span>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btnHapusHubunganKaryawan w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs shrink-0" data-npp="${karyawan.npp}" title="Putuskan Hubungan">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </div>
                        `;
                    });
                } else {
                    html = `
                        <div class="p-6 bg-slate-50/50 border border-dashed border-slate-200 rounded-xl text-center text-slate-400">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                <i class="ti ti-user-off"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-700">Belum Ada Pegawai Terhubung</div>
                            <p class="text-[11px] text-slate-400 mt-0.5 max-w-xs mx-auto">Relasikan anggota koperasi dengan data karyawan untuk integrasi simpan pinjam.</p>
                        </div>
                    `;
                }
                $('#karyawan-terhubung').html(html);
            });
        }

        $('#btnSimpanHubunganKaryawan').click(function() {
            var btn = $(this);
            var no_anggota = $('#no_anggota_hidden_karyawan').val();
            var npp = $('#npp').val();

            if (!npp) {
                window.showWarningAlert('Silakan pilih karyawan terlebih dahulu.', 'Perhatian');
                return;
            }

            btn.prop('disabled', true).html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Menyimpan...</span>');

            $.post('/anggota/hubungkan-karyawan', {
                _token: $('meta[name="csrf-token"]').attr('content'),
                no_anggota: no_anggota,
                npp: npp
            }, function(response) {
                btn.prop('disabled', false).html('<i class="ti ti-link text-sm"></i><span>Hubungkan Karyawan</span>');
                if (response.success) {
                    window.showSuccessAlert('Karyawan berhasil dihubungkan!', 'Berhasil!');
                    loadKaryawanTerhubung(no_anggota);
                    $('#npp').val('').trigger('change');
                } else {
                    window.showErrorAlert(response.message || 'Gagal menghubungkan karyawan', 'Gagal!');
                }
            }).fail(function() {
                btn.prop('disabled', false).html('<i class="ti ti-link text-sm"></i><span>Hubungkan Karyawan</span>');
                window.showErrorAlert('Terjadi kesalahan sistem saat menghubungkan data', 'Error!');
            });
        });

        $(document).on('click', '.btnHapusHubunganKaryawan', function() {
            var npp = $(this).data('npp');
            var no_anggota = $('#no_anggota_hidden_karyawan').val() || "{{ Crypt::encrypt($anggota->no_anggota) }}";

            window.showDeleteConfirm({
                title: 'Putuskan Hubungan Karyawan?',
                message: 'Yakin ingin memutuskan hubungan karyawan ini dari anggota?',
                warningNote: 'Relasi karyawan dapat dihubungkan kembali kapan saja.',
                confirmText: 'Ya, Putuskan',
                onConfirm: () => {
                    $.post('/anggota/hapus-hubungan-karyawan', {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        no_anggota: no_anggota,
                        npp: npp
                    }, function(response) {
                        if (response.success) {
                            window.showSuccessAlert('Hubungan karyawan berhasil dihapus!', 'Berhasil!');
                            setTimeout(() => location.reload(), 800);
                        } else {
                            window.showErrorAlert(response.message || 'Gagal menghapus hubungan', 'Gagal!');
                        }
                    });
                }
            });
        });

        // Reload page on modal dismiss if connections changed
        $('#mdlHubungkanSiswa, #mdlHubungkanKaryawan').on('hidden.bs.modal', function () {
            location.reload();
        });
    });
</script>
@endpush
