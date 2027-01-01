@extends('layouts.app')
@section('titlepage', 'Pendaftaran Al Amin Got Talent')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
@endphp

@section('content')
<div class="space-y-4">

    {{-- 1. PAGE HEADER & BREADCRUMB --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-sparkles text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Pendaftaran Got Talent</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Kelola data registrasi peserta lomba, rincian cabang yang diikuti, dan pembuatan akun peserta
            </p>
        </div>

        <div class="flex flex-col sm:items-end gap-2">
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                    <i class="ti ti-smart-home text-xs"></i> Dashboard
                </a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span>Got Talent</span>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span class="font-bold text-slate-800">Pendaftaran</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('pendaftarangottalent.index')
                    <a href="{{ route('pendaftarangottalent.export', request()->all()) }}"
                       class="inline-flex items-center gap-1.5 h-[36px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold rounded-lg text-xs shadow-xs transition">
                        <i class="ti ti-file-spreadsheet text-emerald-600 text-sm"></i>
                        <span>Export Excel</span>
                    </a>
                @endcan
                @can('pendaftarangottalent.create')
                    <button type="button" id="btncreatePendaftaranGotTalent"
                            class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Pendaftaran</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    {{-- 2. STATISTIK PENDAFTAR PER CABANG --}}
    <div class="space-y-2.5">
        <div class="flex items-center justify-between px-1">
            <h3 class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                <i class="ti ti-trophy text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Statistik Pendaftar per Cabang Lomba</span>
            </h3>
            <span class="text-[11px] text-slate-500 font-medium tabular-nums">
                Total Registrasi: <strong class="font-bold" style="color: {{ $themeColor1 }};">{{ $totalPendaftar }} Peserta</strong>
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
            @forelse ($statistikLomba as $stat)
                @php
                    $hasPeserta = $stat->jumlah_peserta > 0;
                    $pct = ($totalPendaftar ?? 0) > 0 ? min(100, round(($stat->jumlah_peserta / $totalPendaftar) * 100)) : 0;
                    $cardBg = $hasPeserta
                        ? "linear-gradient(135deg, {$themeColor1} 0%, {$themeColor2} 100%)"
                        : "linear-gradient(135deg, #e11d48 0%, #9f1239 100%)";
                @endphp
                <div class="rounded-xl p-4 text-white shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 cursor-pointer detail-lomba-card group relative overflow-hidden flex flex-col justify-between"
                     style="background: {{ $cardBg }};"
                     data-id-lomba="{{ $stat->id }}" data-nama-lomba="{{ $stat->jenis_perlombaan }}" data-jenjang="{{ $stat->jenjang_pendidikan }}">
                    {{-- Subtle Decorative Glow & Watermark --}}
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
                    <div class="absolute -right-2 -bottom-4 text-white/[0.08] pointer-events-none group-hover:scale-110 transition-transform duration-300">
                        <i class="{{ $hasPeserta ? 'ti ti-trophy' : 'ti ti-user-off' }} text-[72px]"></i>
                    </div>

                    <div class="relative z-10 flex items-start justify-between gap-2.5">
                        <div class="min-w-0 flex-1">
                            <span class="text-[10.5px] font-bold uppercase tracking-wider text-white/80 block truncate" title="{{ $stat->jenis_perlombaan }}">
                                {{ $stat->jenis_perlombaan }}
                            </span>
                            <div class="text-2xl font-extrabold text-white tracking-tight mt-1 flex items-baseline gap-1.5 tabular-nums">
                                <span>{{ $stat->jumlah_peserta }}</span>
                                <span class="text-[11px] font-medium text-white/75">peserta</span>
                            </div>
                        </div>
                        <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center text-base shrink-0 backdrop-blur-xs">
                            <i class="{{ $hasPeserta ? 'ti ti-trophy' : 'ti ti-user-off' }}"></i>
                        </div>
                    </div>

                    {{-- Mini Progress Bar --}}
                    <div class="relative z-10 mt-3">
                        <div class="w-full h-1 bg-white/20 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-300 rounded-full transition-all duration-300" style="width: {{ $pct }}%;"></div>
                        </div>
                    </div>

                    <div class="relative z-10 mt-2.5 pt-2 border-t border-white/15 flex items-center justify-between text-[11px]">
                        <span class="inline-flex items-center gap-1 truncate text-white/85 font-medium">
                            <i class="ti ti-school text-xs"></i>
                            <span class="truncate">{{ $stat->jenjang_pendidikan }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1 font-bold bg-white/15 group-hover:bg-white/25 px-2 py-0.5 rounded-md text-[10px] text-white shrink-0 transition tabular-nums">
                            <span>{{ $hasPeserta ? $pct . '% • Detail' : 'Kosong' }}</span>
                            @if($hasPeserta)
                                <i class="ti ti-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                            @endif
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="p-5 bg-white border border-slate-200/90 rounded-xl text-center text-slate-400 text-xs">
                        <i class="ti ti-info-circle text-lg mb-1 block"></i>
                        <span>Belum ada data cabang perlombaan untuk dihitung statistiknya.</span>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- 3. FILTER & SEARCH TOOLBAR --}}
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3">
        <form action="{{ route('pendaftarangottalent.index') }}" method="GET" class="w-full">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 w-full">
                <div class="lg:col-span-2 relative">
                    <i class="ti ti-hash absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="nomor_register_search"
                           value="{{ Request('nomor_register_search') }}"
                           placeholder="No. Register..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                <div class="lg:col-span-2 relative">
                    <i class="ti ti-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="nama_lengkap_search"
                           value="{{ Request('nama_lengkap_search') }}"
                           placeholder="Nama peserta..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                <div class="lg:col-span-2 relative">
                    <i class="ti ti-phone absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="no_hp_search"
                           value="{{ Request('no_hp_search') }}"
                           placeholder="No. HP / WA..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                <div class="lg:col-span-2 relative">
                    <i class="ti ti-school absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <select name="id_jenjang_search"
                            class="w-full h-[36px] pl-9 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        <option value="">Semua Jenjang</option>
                        @foreach ($jenjangPendidikan as $d)
                            <option value="{{ $d->id }}" {{ Request('id_jenjang_search') == $d->id ? 'selected' : '' }}>
                                {{ $d->jenjang_pendidikan }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="lg:col-span-3 relative">
                    <i class="ti ti-trophy absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <select name="id_lomba_search"
                            class="w-full h-[36px] pl-9 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        <option value="">Semua Cabang Lomba</option>
                        @foreach ($perlombaan as $l)
                            <option value="{{ $l->id }}" {{ Request('id_lomba_search') == $l->id ? 'selected' : '' }}>
                                {{ $l->jenis_perlombaan }} ({{ $l->jenjangPendidikan->jenjang_pendidikan ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="lg:col-span-1 flex items-center gap-1.5">
                    <button type="submit"
                            class="w-full h-[36px] text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center cursor-pointer"
                            style="background-color: {{ $themeColor1 }};"
                            title="Cari Data">
                        <i class="ti ti-search text-sm"></i>
                    </button>
                    @if(Request('nomor_register_search') || Request('nama_lengkap_search') || Request('no_hp_search') || Request('id_jenjang_search') || Request('id_lomba_search'))
                        <a href="{{ route('pendaftarangottalent.index') }}"
                           class="h-[36px] w-[36px] bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0"
                           title="Reset Filter">
                            <i class="ti ti-refresh text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- 4. DATA TABLE SECTION --}}
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                        <th colspan="9" class="px-3.5 py-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-users text-sm text-white/80"></i>
                                    <span class="text-xs font-bold">Daftar Pendaftar Got Talent</span>
                                </div>
                                <span class="text-[11px] font-semibold text-white/80 tabular-nums">Total: {{ $pendaftaranGotTalent->count() }} Peserta</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                        <th class="py-2 px-3 w-10 text-center">No</th>
                        <th class="py-2 px-3 w-24">Tgl Daftar</th>
                        <th class="py-2 px-3 w-28">No. Register</th>
                        <th class="py-2 px-3">Nama Lengkap</th>
                        <th class="py-2 px-3 w-28">Jenjang</th>
                        <th class="py-2 px-3 w-36">Asal Sekolah</th>
                        <th class="py-2 px-3 w-32">No. HP / WA</th>
                        <th class="py-2 px-3 text-center w-24">Status</th>
                        <th class="py-2 px-3 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white">
                    @forelse ($pendaftaranGotTalent as $d)
                        <tr class="even:bg-slate-50/50 hover:bg-slate-50 transition-colors group">
                            <td class="py-2 px-3 text-center text-slate-400 font-bold text-[11px] tabular-nums">
                                {{ $loop->iteration }}
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap tabular-nums">
                                <span class="text-xs text-slate-600 font-medium">
                                    {{ $d->created_at ? $d->created_at->translatedFormat('d/m/Y') : '-' }}
                                </span>
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap tabular-nums">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200/80">
                                    {{ $d->nomor_register }}
                                </span>
                            </td>

                            <td class="py-2 px-3">
                                <span class="font-bold text-slate-800 text-xs line-clamp-1">
                                    {{ $d->nama_lengkap }}
                                </span>
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap">
                                @if($d->jenjangPendidikan)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10.5px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $d->jenjangPendidikan->jenjang_pendidikan }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic text-xs">-</span>
                                @endif
                            </td>

                            <td class="py-2 px-3 text-slate-600 text-xs">
                                <span class="line-clamp-1" title="{{ $d->asal_sekolah ?? '-' }}">
                                    {{ $d->asal_sekolah ?? '-' }}
                                </span>
                            </td>

                            <td class="py-2 px-3 whitespace-nowrap tabular-nums">
                                @if ($d->no_hp)
                                    @php
                                        preg_match('/\d{9,15}/', $d->no_hp, $phoneMatches);
                                        $cleanPhone = !empty($phoneMatches[0]) ? preg_replace('/^0/', '62', $phoneMatches[0]) : null;
                                    @endphp
                                    @if ($cleanPhone)
                                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80 hover:bg-emerald-100 transition">
                                            <i class="ti ti-brand-whatsapp text-emerald-600 text-xs"></i>
                                            <span>{{ $d->no_hp }}</span>
                                        </a>
                                    @else
                                        <span class="text-xs">{{ $d->no_hp }}</span>
                                    @endif
                                @else
                                    <span class="text-slate-400 text-xs">-</span>
                                @endif
                            </td>

                            <td class="py-2 px-3 text-center whitespace-nowrap">
                                @if (!empty($d->id_user))
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="ti ti-check text-[10px]"></i>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="ti ti-clock text-[10px]"></i>
                                        <span>Belum Buat</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-2 px-3 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button"
                                            class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-sky-50 text-sky-600 border border-slate-200 hover:border-sky-200 flex items-center justify-center transition cursor-pointer showDetailPendaftaranGotTalent"
                                            id_pendaftaran="{{ Crypt::encrypt($d->id) }}"
                                            title="Detail Peserta &amp; Lomba">
                                        <i class="ti ti-info-circle text-sm"></i>
                                    </button>

                                    <a href="{{ route('pendaftarangottalent.show', Crypt::encrypt($d->id)) }}"
                                       class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-indigo-50 text-indigo-600 border border-slate-200 hover:border-indigo-200 flex items-center justify-center transition"
                                       title="Lihat Detail Lengkap">
                                        <i class="ti ti-eye text-sm"></i>
                                    </a>

                                    @can('pendaftarangottalent.edit')
                                        <button type="button"
                                                class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-emerald-50 text-emerald-600 border border-slate-200 hover:border-emerald-200 flex items-center justify-center transition cursor-pointer editPendaftaranGotTalent"
                                                id_pendaftaran="{{ Crypt::encrypt($d->id) }}"
                                                title="Edit Pendaftaran">
                                            <i class="ti ti-edit text-sm"></i>
                                        </button>
                                    @endcan

                                    @can('pendaftarangottalent.index')
                                        @if (empty($d->id_user))
                                            <a href="{{ route('pendaftarangottalent.createuser', Crypt::encrypt($d->id)) }}"
                                               class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-amber-50 text-amber-600 border border-slate-200 hover:border-amber-200 flex items-center justify-center transition"
                                               title="Buat Akun Login Peserta">
                                                <i class="ti ti-user-plus text-sm"></i>
                                            </a>
                                        @endif
                                    @endcan

                                    @can('pendaftarangottalent.delete')
                                        <form method="POST" name="deleteform" class="deleteform inline-block m-0"
                                              action="{{ route('pendaftarangottalent.delete', Crypt::encrypt($d->id)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 flex items-center justify-center transition cursor-pointer delete-confirm"
                                                    title="Hapus Pendaftaran">
                                                <i class="ti ti-trash text-sm"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 text-2xl mb-2.5">
                                        <i class="ti ti-user-x"></i>
                                    </div>
                                    <p class="font-bold text-slate-700 text-xs sm:text-sm">Belum Ada Data Pendaftar</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Data registrasi peserta belum tersedia atau tidak cocok dengan filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Dialogs --}}
<x-modal-form id="mdlcreatePendaftaranGotTalent" size="modal-lg" show="loadcreatePendaftaranGotTalent" title="Tambah Pendaftaran Got Talent" icon="ti ti-user-plus" />
<x-modal-form id="mdleditPendaftaranGotTalent" size="modal-lg" show="loadeditPendaftaranGotTalent" title="Edit Pendaftaran Got Talent" icon="ti ti-edit" />
<x-modal-form id="mdlshowDetailPendaftaranGotTalent" size="modal-lg" show="loadshowDetailPendaftaranGotTalent" title="Detail Peserta & Lomba" icon="ti ti-id" />
<x-modal-form id="mdlDetailPesertaLomba" size="modal-xl" show="loadDetailPesertaLomba" title="Detail Peserta Lomba" icon="ti ti-trophy" />

@endsection

@push('myscript')
<script>
    $(function() {
        $("#btncreatePendaftaranGotTalent").click(function(e) {
            e.preventDefault();
            $('#mdlcreatePendaftaranGotTalent').modal("show");
            $("#loadcreatePendaftaranGotTalent").html(`
                <div class="text-center py-6">
                    <div class="spinner-border text-emerald-600" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Memuat formulir...</p>
                </div>
            `);
            $("#loadcreatePendaftaranGotTalent").load("{{ route('pendaftarangottalent.create') }}");
        });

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

        $(document).on("click", ".showDetailPendaftaranGotTalent", function(e) {
            var id_pendaftaran = $(this).attr("id_pendaftaran");
            e.preventDefault();
            $('#mdlshowDetailPendaftaranGotTalent').modal("show");
            $("#loadshowDetailPendaftaranGotTalent").html(`
                <div class="text-center py-6">
                    <div class="spinner-border text-emerald-600" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Memuat rincian...</p>
                </div>
            `);
            $("#loadshowDetailPendaftaranGotTalent").load("{{ url('/pendaftaran-got-talent') }}/" + id_pendaftaran + "/show");
        });

        $(document).on("click", ".detail-lomba-card", function(e) {
            e.preventDefault();
            var id_lomba = $(this).data("id-lomba");
            var nama_lomba = $(this).data("nama-lomba");
            var jenjang = $(this).data("jenjang");

            $('#mdlDetailPesertaLomba .modal-title').text('Detail Peserta - ' + nama_lomba + ' (' + jenjang + ')');
            $('#mdlDetailPesertaLomba').modal("show");

            $("#loadDetailPesertaLomba").html(`
                <div class="text-center py-6">
                    <div class="spinner-border text-emerald-600" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Memuat data peserta lomba...</p>
                </div>
            `);

            $("#loadDetailPesertaLomba").load("{{ url('/pendaftaran-got-talent/detail-lomba') }}/" + id_lomba);
        });

        $(document).on("click", ".delete-confirm", function(e) {
            e.preventDefault();
            var form = $(this).closest("form");
            Swal.fire({
                title: 'Hapus Pendaftaran?',
                text: "Data registrasi pendaftaran ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
