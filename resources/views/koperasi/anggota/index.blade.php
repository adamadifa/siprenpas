@extends('layouts.app')
@section('titlepage', 'Data Anggota Koperasi')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#117956';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-1">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <i class="ti ti-users text-2xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Anggota Koperasi</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Manajemen keanggotaan koperasi, afiliasi santri/karyawan, dan rekening simpan pinjam
            </p>
        </div>

        <!-- Right Side: Breadcrumb & Actions -->
        <div class="flex flex-col md:items-end gap-2">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500 flex items-center gap-1">
                    <i class="ti ti-building-bank text-sm"></i>
                    <span>Koperasi</span>
                </span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Anggota</span>
            </nav>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                @can('anggota.create')
                    <button type="button" id="btncreateAnggota"
                        class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition-all active:scale-95 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Anggota</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('anggota.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full">
            <!-- Search Input -->
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ Request('nama_lengkap') }}"
                       placeholder="Cari Nama Anggota, NIK, No. Anggota, atau No. HP..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:border-emerald-600 transition">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                    class="w-full sm:w-auto h-[38px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 whitespace-nowrap"
                    style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('nama_lengkap'))
                    <a href="{{ route('anggota.index') }}" class="h-[38px] px-3 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0" title="Reset Pencarian">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 3. DATA TABLE (SEAMLESS SOLID THEME HEADER) ================= -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        
        <!-- Seamless Solid Header -->
        <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white border-0" style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center text-xs font-bold border border-white/20">
                    <i class="ti ti-users"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-extrabold text-white tracking-tight m-0">Daftar Anggota Koperasi</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white border border-white/25">
                    {{ $anggota->total() }} data
                </span>
            </div>
            <div class="text-[11px] text-white/80 font-medium">
                Data master keanggotaan unit koperasi pesantren
            </div>
        </div>

        <!-- Responsive Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-0 border-collapse whitespace-nowrap">
                <!-- Matching Solid Header -->
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-10 text-center text-emerald-100">No</th>
                        <th class="py-2 px-3 text-emerald-100">No. Anggota</th>
                        <th class="py-2 px-3 text-emerald-100">Nama Lengkap</th>
                        <th class="py-2 px-3 text-emerald-100">NIK</th>
                        <th class="py-2 px-3 text-emerald-100">Tempat, Tanggal Lahir</th>
                        <th class="py-2 px-3 text-emerald-100">No. HP / WA</th>
                        <th class="py-2 px-3 text-emerald-100">Siswa Terkait</th>
                        <th class="py-2 px-3 text-emerald-100">Karyawan Terkait</th>
                        <th class="py-2 px-3 text-center w-32 text-emerald-100">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                    @forelse ($anggota as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <!-- No Index -->
                            <td class="py-1.5 px-3 text-center text-slate-400 font-bold whitespace-nowrap">
                                <span class="w-5 h-5 rounded-md bg-slate-100 group-hover:bg-emerald-50 group-hover:text-emerald-700 group-hover:border group-hover:border-emerald-200 inline-flex items-center justify-center font-bold text-slate-600 transition text-[11px]">
                                    {{ $loop->iteration + $anggota->firstItem() - 1 }}
                                </span>
                            </td>

                            <!-- No. Anggota -->
                            <td class="py-1.5 px-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-black font-mono tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                    {{ $d->no_anggota }}
                                </span>
                            </td>

                            <!-- Nama Lengkap -->
                            <td class="py-1.5 px-3 whitespace-nowrap">
                                <a href="{{ route('anggota.show', Crypt::encrypt($d->no_anggota)) }}" 
                                   class="font-bold text-slate-900 uppercase hover:text-emerald-700 transition">
                                    {{ $d->nama_lengkap }}
                                </a>
                            </td>

                            <!-- NIK -->
                            <td class="py-1.5 px-3 font-mono text-slate-600 whitespace-nowrap">
                                {{ $d->nik ?: '-' }}
                            </td>

                            <!-- TTL -->
                            <td class="py-1.5 px-3 text-slate-700 whitespace-nowrap">
                                {{ $d->tempat_lahir ? $d->tempat_lahir . ', ' : '' }}{{ $d->tanggal_lahir ? date('d/m/Y', strtotime($d->tanggal_lahir)) : '-' }}
                            </td>

                            <!-- No. HP / WA -->
                            <td class="py-1.5 px-3 font-mono text-slate-700 whitespace-nowrap">
                                @if ($d->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $d->no_hp)) }}" 
                                       target="_blank" 
                                       class="inline-flex items-center gap-1 text-emerald-700 font-semibold hover:underline">
                                        <i class="ti ti-brand-whatsapp text-emerald-600 text-sm"></i>
                                        <span>{{ $d->no_hp }}</span>
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <!-- Siswa Terkait -->
                            <td class="py-1.5 px-3 whitespace-nowrap">
                                @if ($d->siswa && $d->siswa->count() > 0)
                                    <div class="inline-flex items-center gap-1">
                                        @foreach ($d->siswa as $siswa)
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                                {{ textUpperCase($siswa->nama_lengkap) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>

                            <!-- Karyawan Terkait -->
                            <td class="py-1.5 px-3 whitespace-nowrap">
                                @if ($d->karyawan && $d->karyawan->count() > 0)
                                    <div class="inline-flex items-center gap-1">
                                        @foreach ($d->karyawan as $karyawan)
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-indigo-50 text-indigo-800 border border-indigo-200/80">
                                                {{ textUpperCase($karyawan->nama_lengkap) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>

                            <!-- Action Buttons -->
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1">
                                    <!-- Detail -->
                                    <a href="{{ route('anggota.show', Crypt::encrypt($d->no_anggota)) }}" 
                                       class="w-[26px] h-[26px] rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                       title="Detail Anggota">
                                        <i class="ti ti-file-description text-xs"></i>
                                    </a>

                                    <!-- Edit -->
                                    @can('anggota.edit')
                                        <button type="button" 
                                                class="btnEditAnggota w-[26px] h-[26px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                no_anggota="{{ Crypt::encrypt($d->no_anggota) }}"
                                                title="Edit Anggota">
                                            <i class="ti ti-edit text-xs"></i>
                                        </button>
                                    @endcan

                                    <!-- Hubungkan Siswa -->
                                    <button type="button" 
                                            class="btnHubungkanSiswa w-[26px] h-[26px] rounded-md bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                            no_anggota="{{ Crypt::encrypt($d->no_anggota) }}"
                                            title="Hubungkan Siswa">
                                        <i class="ti ti-school text-xs"></i>
                                    </button>

                                    <!-- Hubungkan Karyawan -->
                                    <button type="button" 
                                            class="btnHubungkanKaryawan w-[26px] h-[26px] rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                            no_anggota="{{ Crypt::encrypt($d->no_anggota) }}"
                                            title="Hubungkan Karyawan">
                                        <i class="ti ti-user-check text-xs"></i>
                                    </button>

                                    <!-- Delete -->
                                    @can('anggota.delete')
                                        <form method="POST" 
                                              action="{{ route('anggota.delete', Crypt::encrypt($d->no_anggota)) }}" 
                                              class="inline-block deleteform m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                    class="delete-confirm w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                    data-name="{{ $d->nama_lengkap }}"
                                                    data-sub="No. Anggota: {{ $d->no_anggota }}"
                                                    title="Hapus Anggota">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400 bg-white">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                                    <i class="ti ti-users-minus"></i>
                                </div>
                                <h4 class="text-sm font-bold text-slate-700">Belum Ada Data Anggota</h4>
                                <p class="text-xs text-slate-400 mt-1">Data anggota koperasi belum ditambahkan atau tidak sesuai filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if ($anggota->hasPages() || $anggota->total() > 0)
            <div class="px-4 py-3 border-t border-slate-200/80 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <div>
                    Menampilkan <span class="font-bold text-slate-700">{{ $anggota->firstItem() ?? 0 }}</span> - <span class="font-bold text-slate-700">{{ $anggota->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $anggota->total() }}</span> data
                </div>
                <div>
                    {{ $anggota->links() }}
                </div>
            </div>
        @endif

    </div>

</div>

<!-- Modal Form Create & Edit (Dynamic Modal) -->
<x-modal-form id="mdlAnggota" size="modal-xl" show="loadmodalAnggota" title="" icon="ti ti-users" />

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
                        <p class="text-[11px] text-slate-500 mb-0 truncate">Relasikan akun anggota koperasi dengan data santri terdaftar</p>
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
                        <input type="hidden" id="no_anggota_hidden" name="no_anggota">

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
                    <div id="siswa-terhubung" class="p-3 space-y-2 max-h-60 overflow-y-auto bg-slate-50/40">
                        <!-- Dynamic list of connected students -->
                    </div>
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
                        <input type="hidden" id="no_anggota_hidden_karyawan" name="no_anggota">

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
                    <div id="karyawan-terhubung" class="p-3 space-y-2 max-h-60 overflow-y-auto bg-slate-50/40">
                        <!-- Dynamic list of connected employees -->
                    </div>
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

        // Open Modal Create
        $("#btncreateAnggota").click(function(e) {
            e.preventDefault();
            $('#mdlAnggota').modal("show");
            $("#mdlAnggota").find(".modal-title").text("Tambah Anggota Koperasi");
            $("#loadmodalAnggota").html(`
                <div class="flex flex-col items-center justify-center p-12 text-center bg-white">
                    <div class="w-9 h-9 border-3 border-emerald-500 border-t-transparent rounded-full animate-spin mb-3"></div>
                    <span class="text-slate-500 text-xs font-semibold">Memuat formulir anggota...</span>
                </div>
            `);
            $("#loadmodalAnggota").load("{{ route('anggota.create') }}");
        });

        // Open Modal Edit
        $(document).on('click', '.btnEditAnggota', function(e) {
            e.preventDefault();
            var no_anggota = $(this).attr("no_anggota");
            $('#mdlAnggota').modal("show");
            $("#mdlAnggota").find(".modal-title").text("Edit Anggota Koperasi");
            $("#loadmodalAnggota").html(`
                <div class="flex flex-col items-center justify-center p-12 text-center bg-white">
                    <div class="w-9 h-9 border-3 border-emerald-500 border-t-transparent rounded-full animate-spin mb-3"></div>
                    <span class="text-slate-500 text-xs font-semibold">Memuat data profil...</span>
                </div>
            `);
            $("#loadmodalAnggota").load('/anggota/' + no_anggota + '/edit');
        });

        // ==========================================
        // FITUR HUBUNGKAN SISWA / SANTRI
        // ==========================================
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
                $('#id_siswa').html('<option value="">-- Pilih / Cari Siswa --</option>');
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
                    <span>Memuat siswa terhubung...</span>
                </div>
            `);
            $.get('/anggota/get-siswa-terhubung/' + no_anggota, function(data) {
                var html = '';
                if (data.length > 0) {
                    $.each(data, function(index, siswa) {
                        html += `
                            <div class="flex items-center justify-between p-3.5 bg-white border border-slate-200/90 rounded-xl shadow-2xs hover:border-emerald-300 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0">
                                        <i class="ti ti-school text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 text-xs sm:text-sm uppercase truncate">${siswa.nama_lengkap}</div>
                                        <div class="text-slate-400 text-[11px] flex items-center gap-2 mt-0.5">
                                            <span>ID: <strong class="text-slate-600">${siswa.id_siswa}</strong></span>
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
                        <div class="p-6 bg-white border border-dashed border-slate-200/90 rounded-xl text-center text-slate-400">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                <i class="ti ti-school-off"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-700">Belum Ada Santri Terhubung</div>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pilih santri pada form di atas untuk menghubungkan data.</p>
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
            var no_anggota = $('#no_anggota_hidden').val();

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
                            window.showSuccessAlert('Hubungan siswa berhasil dihapus!', 'Berhasil!');
                            loadSiswaTerhubung(no_anggota);
                        } else {
                            window.showErrorAlert(response.message || 'Gagal menghapus hubungan', 'Gagal!');
                        }
                    });
                }
            });
        });

        // ==========================================
        // FITUR HUBUNGKAN KARYAWAN / PEGAWAI
        // ==========================================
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
                $('#npp').html('<option value="">-- Pilih / Cari Karyawan --</option>');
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
                                    <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-xs shrink-0">
                                        <i class="ti ti-briefcase text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 text-xs sm:text-sm uppercase truncate">${karyawan.nama_lengkap}</div>
                                        <div class="text-slate-400 text-[11px] flex items-center gap-2 mt-0.5">
                                            <span>NPP: <strong class="text-slate-600">${karyawan.npp}</strong></span>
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
                        <div class="p-6 bg-white border border-dashed border-slate-200/90 rounded-xl text-center text-slate-400">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                <i class="ti ti-user-off"></i>
                            </div>
                            <div class="text-xs font-bold text-slate-700">Belum Ada Karyawan Terhubung</div>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pilih pegawai pada form di atas untuk menghubungkan data.</p>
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
            var no_anggota = $('#no_anggota_hidden_karyawan').val();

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
                            loadKaryawanTerhubung(no_anggota);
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

        // Konfirmasi Delete Anggota
        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var name = $(this).data('name') || '';
            var sub = $(this).data('sub') || '';
            window.showDeleteConfirm({
                title: 'Hapus Anggota Koperasi?',
                message: 'Data anggota beserta relasi rekening dan simpan pinjam akan dihapus.',
                itemName: name,
                itemSub: sub,
                warningNote: 'Data yang telah dihapus tidak dapat dipulihkan kembali.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.submit()
            });
        });
    });
</script>
@endpush
