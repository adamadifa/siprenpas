@extends('layouts.app')
@section('titlepage', 'Master Perlombaan Got Talent')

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
                <i class="ti ti-trophy text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Master Perlombaan</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Kelola kategori cabang perlombaan Al Amin Got Talent, ketentuan biaya, berkas juknis &amp; narahubung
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
                <span class="font-bold text-slate-800">Perlombaan</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('perlombaan.delete')
                    <form id="formResetDataGotTalent" action="{{ route('perlombaan.reset-data') }}" method="POST" class="inline m-0">
                        @csrf
                        <button type="button" id="btnResetDataGotTalent"
                                class="inline-flex items-center gap-1.5 h-[36px] px-3.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 font-bold rounded-lg text-xs transition cursor-pointer">
                            <i class="ti ti-trash-x text-sm"></i>
                            <span>Reset Data Got Talent</span>
                        </button>
                    </form>
                @endcan
                @can('perlombaan.create')
                    <button type="button" id="btncreatePerlombaan"
                            class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Perlombaan</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    {{-- 2. EXECUTIVE STATISTICS SUMMARY --}}
    <div class="rounded-xl shadow-xs text-white p-4 sm:p-5 relative overflow-hidden"
         style="background: linear-gradient(135deg, {{ $themeColor1 }} 0%, {{ $themeColor2 }} 100%);">
        <div class="absolute -right-6 -bottom-8 text-white/10 pointer-events-none">
            <i class="ti ti-trophy text-[140px]"></i>
        </div>

        <div class="relative z-10 grid grid-cols-2 lg:grid-cols-4 gap-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
            <div class="px-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Total Cabang</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">Lomba</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">
                    {{ $stats['total_lomba'] ?? $perlombaan->count() }}
                </div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-trophy text-xs"></i>
                    <span>Kategori aktif</span>
                </div>
            </div>

            <div class="px-2 pt-3 lg:pt-0 lg:pl-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Jenjang Peserta</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">Jenjang</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">
                    {{ $stats['total_jenjang'] ?? '-' }}
                </div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-school text-xs"></i>
                    <span>Tingkat sasaran</span>
                </div>
            </div>

            <div class="px-2 pt-3 lg:pt-0 lg:pl-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Total Pendaftar</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">Orang</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">
                    {{ $stats['total_peserta'] ?? 0 }}
                </div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-users text-xs"></i>
                    <span>Peserta terdaftar</span>
                </div>
            </div>

            <div class="px-2 pt-3 lg:pt-0 lg:pl-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Juknis Terunggah</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">Berkas</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">
                    {{ $stats['total_juknis'] ?? '-' }}
                </div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-file-certificate text-xs"></i>
                    <span>Panduan lomba</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. FILTER TOOLBAR --}}
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3">
        <form action="{{ route('perlombaan.index') }}" method="GET" class="w-full">
            <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full">
                <div class="flex-1 min-w-0 w-full relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="jenis_perlombaan_search"
                           value="{{ Request('jenis_perlombaan_search') }}"
                           placeholder="Cari cabang perlombaan..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                <div class="w-full sm:w-56 shrink-0 relative">
                    <i class="ti ti-school absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <select name="id_jenjang_search"
                            class="w-full h-[36px] pl-9 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        <option value="">Semua Jenjang Pendidikan</option>
                        @foreach ($jenjangPendidikan as $d)
                            <option value="{{ $d->id }}" {{ Request('id_jenjang_search') == $d->id ? 'selected' : '' }}>
                                {{ $d->jenjang_pendidikan }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                    <button type="submit"
                            class="w-full sm:w-auto h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-search text-sm"></i>
                        <span>Cari</span>
                    </button>
                    @if(Request('jenis_perlombaan_search') || Request('id_jenjang_search'))
                        <a href="{{ route('perlombaan.index') }}"
                           class="h-[36px] w-[36px] bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0"
                           title="Reset Filter">
                            <i class="ti ti-refresh text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- 4. DATA LIST GRID CARDS --}}
    <div class="space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <span class="font-bold text-slate-800 text-xs sm:text-sm flex items-center gap-1.5">
                    <i class="ti ti-layout-grid text-base" style="color: {{ $themeColor1 }};"></i>
                    <span>Daftar Cabang Lomba</span>
                </span>
                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                <span class="text-[11px]">Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $perlombaan->count() }}</strong> cabang perlombaan</span>
            </div>
            <div class="text-[11px] text-slate-400 font-medium">
                Al Amin Got Talent Series
            </div>
        </div>

        @if($perlombaan->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach ($perlombaan as $d)
                    <div class="bg-white border border-slate-200/90 hover:border-slate-300 rounded-xl p-3.5 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between group relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1" style="background-color: {{ $themeColor1 }};"></div>

                        <div>
                            {{-- Poster & Top Badges --}}
                            <div class="relative w-full aspect-video rounded-lg overflow-hidden bg-slate-100 border border-slate-200/80 mb-3 group/img">
                                @if ($d->thumbnail)
                                    <img src="{{ asset('storage/' . $d->thumbnail) }}" alt="{{ $d->jenis_perlombaan }}"
                                         class="w-full h-full object-cover group-hover/img:scale-105 transition-transform duration-300 cursor-pointer"
                                         onclick="showPosterPreview('{{ asset('storage/' . $d->thumbnail) }}', '{{ addslashes($d->jenis_perlombaan) }}')">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                                        <span class="px-2.5 py-1 bg-white/95 text-slate-800 rounded-lg text-[11px] font-bold shadow-sm flex items-center gap-1">
                                            <i class="ti ti-zoom-in" style="color: {{ $themeColor1 }};"></i>
                                            <span>Lihat Poster</span>
                                        </span>
                                    </div>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 bg-slate-50">
                                        <i class="ti ti-trophy text-2xl opacity-50 mb-1" style="color: {{ $themeColor1 }};"></i>
                                        <span class="text-[10px] font-semibold text-slate-400">Got Talent</span>
                                    </div>
                                @endif

                                @if($d->jenjangPendidikan)
                                    <div class="absolute top-2 left-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-white/95 text-slate-700 shadow-xs border border-slate-200/80">
                                            <i class="ti ti-school text-xs" style="color: {{ $themeColor1 }};"></i>
                                            <span>{{ $d->jenjangPendidikan->jenjang_pendidikan }}</span>
                                        </span>
                                    </div>
                                @endif

                                <div class="absolute top-2 right-2">
                                    @if (!is_null($d->biaya_pendaftaran) && $d->biaya_pendaftaran > 0)
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold text-white shadow-xs tabular-nums"
                                              style="background-color: {{ $themeColor1 }};">
                                            Rp {{ formatRupiah($d->biaya_pendaftaran) }}
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-600 text-white shadow-xs">
                                            Gratis
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Title --}}
                            <h3 class="font-bold text-slate-800 text-sm leading-snug line-clamp-2" title="{{ $d->jenis_perlombaan }}">
                                {{ $d->jenis_perlombaan }}
                            </h3>

                            {{-- Info Specs --}}
                            <div class="mt-2.5 space-y-1.5 pt-2.5 border-t border-slate-100 text-[11px]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-400 flex items-center gap-1 shrink-0">
                                        <i class="ti ti-user-check text-xs"></i>
                                        <span>Kontak:</span>
                                    </span>
                                    @if ($d->contact_person)
                                        @php
                                            preg_match('/\d{9,15}/', $d->contact_person, $phoneMatches);
                                            $cleanPhone = !empty($phoneMatches[0]) ? preg_replace('/^0/', '62', $phoneMatches[0]) : null;
                                        @endphp
                                        @if ($cleanPhone)
                                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"
                                               class="font-semibold text-emerald-700 hover:underline flex items-center gap-1 truncate tabular-nums" title="Hubungi via WhatsApp">
                                                <i class="ti ti-brand-whatsapp text-emerald-600 text-xs shrink-0"></i>
                                                <span class="truncate">{{ $d->contact_person }}</span>
                                            </a>
                                        @else
                                            <span class="font-medium text-slate-700 truncate">{{ $d->contact_person }}</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-400 flex items-center gap-1 shrink-0">
                                        <i class="ti ti-users text-xs"></i>
                                        <span>Pendaftar:</span>
                                    </span>
                                    <span class="font-bold tabular-nums {{ ($d->pendaftaran_count ?? 0) > 0 ? 'text-sky-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200/80 text-[10px]' : 'text-slate-500' }}">
                                        {{ $d->pendaftaran_count ?? 0 }} Peserta
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Card Footer Actions --}}
                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            @if ($d->juknis_juklak)
                                <a href="{{ asset('storage/' . $d->juknis_juklak) }}" target="_blank"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 h-8 px-3 bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold rounded-lg text-[11px] border border-slate-200 transition"
                                   title="Unduh Panduan Juknis">
                                    <i class="ti ti-download text-xs" style="color: {{ $themeColor1 }};"></i>
                                    <span>Juknis</span>
                                </a>
                            @else
                                <span class="flex-1 inline-flex items-center justify-center gap-1 h-8 px-3 bg-slate-50 text-slate-400 font-medium rounded-lg text-[11px] border border-slate-100 cursor-not-allowed">
                                    <i class="ti ti-file-off text-xs"></i>
                                    <span>No Juknis</span>
                                </span>
                            @endif

                            <div class="flex items-center gap-1.5 shrink-0">
                                @can('perlombaan.edit')
                                    <button type="button"
                                            class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 flex items-center justify-center transition cursor-pointer editPerlombaan"
                                            id_perlombaan="{{ Crypt::encrypt($d->id) }}"
                                            title="Edit Cabang Perlombaan">
                                        <i class="ti ti-edit text-sm"></i>
                                    </button>
                                @endcan

                                @can('perlombaan.delete')
                                    <form method="POST" name="deleteform" class="deleteform inline-block m-0"
                                          action="{{ route('perlombaan.delete', Crypt::encrypt($d->id)) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 flex items-center justify-center transition cursor-pointer delete-confirm"
                                                title="Hapus Cabang Perlombaan">
                                            <i class="ti ti-trash text-sm"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-slate-200/90 rounded-xl p-10 text-center shadow-xs">
                <div class="w-14 h-14 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-center text-slate-400 text-2xl mx-auto mb-3">
                    <i class="ti ti-trophy-off"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Belum Ada Cabang Perlombaan</h4>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                    Data cabang perlombaan belum tersedia atau tidak cocok dengan filter pencarian.
                </p>
            </div>
        @endif
    </div>

</div>

{{-- Poster Preview Modal --}}
<div class="modal fade" id="mdlPosterPreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border border-slate-200/90 shadow-2xl rounded-xl bg-white overflow-hidden">
            <div class="px-4 py-3 bg-white border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-slate-800 text-xs sm:text-sm">
                    <i class="ti ti-photo text-base" style="color: {{ $themeColor1 }};"></i>
                    <span id="posterPreviewTitle">Poster Perlombaan</span>
                </div>
                <button type="button" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer" data-bs-dismiss="modal">
                    <i class="ti ti-x text-base"></i>
                </button>
            </div>
            <div class="p-4 bg-slate-50 flex items-center justify-center">
                <img id="posterPreviewImg" src="" alt="Poster" class="max-h-[75vh] w-auto rounded-lg object-contain shadow-sm border border-slate-200">
            </div>
        </div>
    </div>
</div>

{{-- Modal Form Create & Edit --}}
<x-modal-form id="mdlcreatePerlombaan" size="max-w-lg" show="loadcreatePerlombaan" title="Tambah Cabang Perlombaan" icon="ti ti-trophy" />
<x-modal-form id="mdleditPerlombaan" size="max-w-lg" show="loadeditPerlombaan" title="Edit Cabang Perlombaan" icon="ti ti-edit" />

@endsection

@push('myscript')
<script>
    function showPosterPreview(url, title) {
        $('#posterPreviewImg').attr('src', url);
        $('#posterPreviewTitle').text(title);
        $('#mdlPosterPreview').modal('show');
    }

    $(function() {
        $("#btncreatePerlombaan").click(function(e) {
            e.preventDefault();
            $('#mdlcreatePerlombaan').modal("show");
            $("#loadcreatePerlombaan").html(`
                <div class="text-center py-6">
                    <div class="spinner-border text-emerald-600" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Memuat formulir...</p>
                </div>
            `);
            $("#loadcreatePerlombaan").load('{{ route("perlombaan.create") }}');
        });

        $(document).on("click", ".editPerlombaan", function(e) {
            var id_perlombaan = $(this).attr("id_perlombaan");
            e.preventDefault();
            $('#mdleditPerlombaan').modal("show");
            $("#loadeditPerlombaan").html(`
                <div class="text-center py-6">
                    <div class="spinner-border text-emerald-600" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Memuat formulir...</p>
                </div>
            `);
            $("#loadeditPerlombaan").load('/perlombaan/' + id_perlombaan + '/edit');
        });

        $(document).on("click", "#btnResetDataGotTalent", function(e) {
            e.preventDefault();
            var form = $("#formResetDataGotTalent");
            Swal.fire({
                title: 'Reset Semua Data Got Talent?',
                html: `<div class="text-xs text-left text-slate-600 space-y-2">
                        <p class="font-medium text-rose-600">Perhatian: Tindakan ini TIDAK DAPAT dibatalkan!</p>
                        <p>Data berikut akan dihapus seluruhnya:</p>
                        <ul class="list-disc list-inside space-y-1 text-slate-500">
                            <li>Semua Cabang <b>Perlombaan</b> &amp; file lampirannya (juknis, poster)</li>
                            <li>Semua data <b>Pendaftaran Got Talent</b></li>
                            <li>Semua <b>Konfirmasi Pembayaran Got Talent</b> &amp; file bukti transfer</li>
                            <li>Semua <b>Akun Pengguna (Users)</b> dari pendaftaran Got Talent / role peserta</li>
                        </ul>
                       </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Reset Bersih!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Mereset Data...',
                        text: 'Mohon tunggu, proses penghapusan sedang berlangsung.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    form.submit();
                }
            });
        });

        $(document).on("click", ".delete-confirm", function(e) {
            e.preventDefault();
            var form = $(this).closest("form");
            Swal.fire({
                title: 'Hapus Perlombaan?',
                text: "Data cabang perlombaan ini akan dihapus secara permanen!",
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
