@extends('layouts.app')
@section('titlepage', 'Penilaian Kepala Unit')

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
                <i class="ti ti-clipboard-check text-xl" style="color: {{ $themeColor1 }};"></i>
                Penilaian Kepala Unit
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Angket evaluasi administrasi kepala sekolah / madrasah (<span class="tabular-nums">32</span> aspek &times; <span class="tabular-nums">5</span> opsi skor, maks. <span class="tabular-nums">160</span>)
            </p>
        </div>

        <div class="flex flex-col sm:items-end gap-2">
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                    <i class="ti ti-smart-home text-xs"></i> Dashboard
                </a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span>MSDM &amp; Layanan</span>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span class="font-bold text-slate-800">Penilaian Kepala Unit</span>
            </nav>

            @can('penilaiankepalaunit.create')
                <a href="{{ route('penilaiankepalaunit.create') }}"
                   class="h-[36px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition-all inline-flex items-center gap-1.5"
                   style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-plus text-sm"></i>
                    <span>Isi Angket Penilaian</span>
                </a>
            @endcan
        </div>
    </div>

    {{-- 2. EXECUTIVE STATISTICS SUMMARY --}}
    <div class="rounded-xl shadow-xs text-white p-4 sm:p-5 relative overflow-hidden"
         style="background: linear-gradient(135deg, {{ $themeColor1 }} 0%, {{ $themeColor2 }} 100%);">
        <div class="absolute -right-6 -bottom-8 text-white/10 pointer-events-none">
            <i class="ti ti-clipboard-check text-[140px]"></i>
        </div>

        <div class="relative z-10 grid grid-cols-2 lg:grid-cols-4 gap-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
            <div class="px-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Total Penilaian</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">Angket</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">{{ number_format($stats['total_penilaian']) }}</div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-file-check text-xs"></i>
                    <span>Dokumen tersimpan</span>
                </div>
            </div>

            <div class="px-2 pt-3 lg:pt-0 lg:pl-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Rata-rata Nilai</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white tabular-nums">Skor / 160</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">{{ number_format($stats['rata_nilai'], 1) }}%</div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-chart-bar text-xs"></i>
                    <span>Persentase akhir</span>
                </div>
            </div>

            <div class="px-2 pt-3 lg:pt-0 lg:pl-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Nilai Tertinggi</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">Top</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">{{ number_format($stats['nilai_tertinggi'], 1) }}%</div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-trophy text-xs"></i>
                    <span>Capaian terbaik</span>
                </div>
            </div>

            <div class="px-2 pt-3 lg:pt-0 lg:pl-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">Unit Dinilai</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">Unit</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1 tabular-nums">{{ number_format($stats['jumlah_unit']) }}</div>
                <div class="mt-1.5 text-[11px] text-white/80 flex items-center gap-1">
                    <i class="ti ti-building text-xs"></i>
                    <span>Sekolah / Madrasah</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. FILTER TOOLBAR --}}
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-3">
        <form action="{{ route('penilaiankepalaunit.index') }}" method="GET" class="w-full">
            <div class="flex flex-col md:flex-row items-center gap-2.5 w-full">
                <div class="flex-1 min-w-0 w-full relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="text"
                           name="nama_kepala"
                           value="{{ Request('nama_kepala') }}"
                           placeholder="Cari Nama Kepala Unit atau NPP..."
                           class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                <div class="w-full md:w-44 shrink-0 relative">
                    <select name="kode_unit" class="w-full h-[36px] pl-3 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        <option value="">Semua Unit</option>
                        @foreach ($units as $u)
                            <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                                {{ $u->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="w-full md:w-36 shrink-0 relative">
                    <select name="semester" class="w-full h-[36px] pl-3 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        <option value="">Semua Semester</option>
                        <option value="Ganjil" {{ Request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ Request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="w-full md:w-40 shrink-0 relative">
                    <select name="kode_ta" class="w-full h-[36px] pl-3 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition tabular-nums">
                        <option value="">Tahun Ajaran</option>
                        @foreach ($tahunajaran as $ta)
                            <option value="{{ $ta->kode_ta }}" {{ Request('kode_ta') == $ta->kode_ta ? 'selected' : '' }}>
                                {{ $ta->tahun_ajaran }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="flex items-center gap-2 shrink-0 w-full md:w-auto">
                    <button type="submit"
                            class="w-full md:w-auto h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-search text-sm"></i>
                        <span>Cari</span>
                    </button>
                    @if(Request('nama_kepala') || Request('kode_unit') || Request('semester') || Request('kode_ta'))
                        <a href="{{ route('penilaiankepalaunit.index') }}"
                           class="h-[36px] w-[36px] bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0"
                           title="Reset Filter">
                            <i class="ti ti-refresh text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- 4. COMPACT CARDS LIST --}}
    <div class="space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <span class="font-bold text-slate-800 text-xs sm:text-sm flex items-center gap-1.5">
                    <i class="ti ti-list-check text-base" style="color: {{ $themeColor1 }};"></i>
                    <span>Daftar Hasil Penilaian</span>
                </span>
                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                <span class="text-[11px]">Menampilkan <strong class="text-slate-800 font-bold tabular-nums">{{ $penilaian->firstItem() ?? 0 }}-{{ $penilaian->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold tabular-nums">{{ $penilaian->total() }}</strong> penilaian</span>
            </div>
            <div class="text-[11px] text-slate-400 font-medium tabular-nums">
                Rumus: <strong class="text-slate-700">Skor / (32 &times; 5) &times; 100%</strong>
            </div>
        </div>

        @forelse ($penilaian as $d)
            @php
                $badgeColor = match(true) {
                    $d->nilai_akhir >= 85 => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    $d->nilai_akhir >= 70 => 'bg-teal-50 text-teal-700 border-teal-200',
                    $d->nilai_akhir >= 55 => 'bg-amber-50 text-amber-700 border-amber-200',
                    default => 'bg-rose-50 text-rose-700 border-rose-200',
                };
            @endphp
            <div class="bg-white border border-slate-200/90 hover:border-slate-300 rounded-xl px-4 py-3 shadow-xs transition-all group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="hidden sm:flex w-6 h-6 rounded-md bg-slate-100 text-slate-500 text-[10px] font-bold items-center justify-center shrink-0 border border-slate-200/60 tabular-nums">
                            {{ $loop->iteration + $penilaian->firstItem() - 1 }}
                        </div>

                        <div class="w-11 h-11 rounded-xl flex flex-col items-center justify-center shrink-0 border"
                             style="background-color: {{ $themeColor1 }}10; border-color: {{ $themeColor1 }}25; color: {{ $themeColor1 }};">
                            <span class="text-xs font-extrabold leading-none tabular-nums">{{ number_format($d->nilai_akhir, 0) }}%</span>
                            <span class="text-[9px] font-bold opacity-80 mt-0.5 tabular-nums">{{ $d->total_skor }}/160</span>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 truncate max-w-[240px] sm:max-w-xs md:max-w-sm">
                                    {{ $d->nama_kepala }}
                                </h4>

                                @if(!empty($d->npp))
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/80 tabular-nums">
                                        {{ $d->npp }}
                                    </span>
                                @endif

                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->unit->nama_unit ?? $d->kode_unit }}
                                </span>

                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border tabular-nums {{ $badgeColor }}">
                                    {{ $d->kategori_nilai }} ({{ number_format($d->nilai_akhir, 2) }}%)
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 mt-1 text-[11px] text-slate-500">
                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                    <i class="ti ti-book-2 text-slate-400"></i>
                                    <span>Semester {{ $d->semester }}</span>
                                    @if($d->tahunAjaran)
                                        <span class="text-slate-400 tabular-nums">({{ $d->tahunAjaran->tahun_ajaran }})</span>
                                    @endif
                                </span>

                                <span class="inline-flex items-center gap-1 text-slate-500 tabular-nums">
                                    <span class="text-slate-300">&bull;</span>
                                    <i class="ti ti-calendar text-slate-400"></i>
                                    <span>{{ \Carbon\Carbon::parse($d->tanggal_penilaian)->translatedFormat('l, d F Y') }}</span>
                                </span>

                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium tabular-nums">
                                    <span class="text-slate-300">&bull;</span>
                                    <i class="ti ti-sum text-slate-400"></i>
                                    <span>Skor: <strong class="text-slate-800">{{ $d->total_skor }}</strong> / {{ $d->skor_maksimal }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        <a href="{{ route('penilaiankepalaunit.show', Crypt::encrypt($d->id)) }}"
                           class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold inline-flex items-center gap-1.5 transition"
                           title="Lihat Detail Angket">
                            <i class="ti ti-eye text-sm text-blue-600"></i>
                            <span class="hidden sm:inline">Detail</span>
                        </a>

                        <a href="{{ route('penilaiankepalaunit.cetak', Crypt::encrypt($d->id)) }}"
                           target="_blank"
                           class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-200 text-xs font-semibold inline-flex items-center gap-1.5 transition"
                           title="Cetak Format Resmi">
                            <i class="ti ti-printer text-sm text-indigo-600"></i>
                            <span class="hidden sm:inline">Cetak</span>
                        </a>

                        @can('penilaiankepalaunit.edit')
                            <a href="{{ route('penilaiankepalaunit.edit', Crypt::encrypt($d->id)) }}"
                               class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold inline-flex items-center gap-1.5 transition"
                               title="Edit Penilaian">
                                <i class="ti ti-edit text-sm text-emerald-600"></i>
                                <span class="hidden sm:inline">Edit</span>
                            </a>
                        @endcan

                        @can('penilaiankepalaunit.delete')
                            <form method="POST" action="{{ route('penilaiankepalaunit.delete', Crypt::encrypt($d->id)) }}" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btn-delete-pku w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 text-xs font-semibold inline-flex items-center justify-center transition cursor-pointer"
                                        data-name="{{ $d->nama_kepala }}"
                                        title="Hapus Penilaian">
                                    <i class="ti ti-trash text-sm"></i>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/90 rounded-xl p-10 text-center shadow-xs">
                <div class="w-14 h-14 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center mx-auto mb-3 text-2xl border border-slate-200/80">
                    <i class="ti ti-clipboard-off"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Data Penilaian Kepala Unit</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                    Silakan isi angket penilaian administrasi kepala sekolah / madrasah untuk mulai merekap nilai.
                </p>
                @can('penilaiankepalaunit.create')
                    <a href="{{ route('penilaiankepalaunit.create') }}"
                       class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition"
                       style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Isi Angket Pertama</span>
                    </a>
                @endcan
            </div>
        @endforelse

        <div class="pt-2">
            {{ $penilaian->links('vendor.pagination.custom-tailwind') }}
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function () {
        $(document).on('click', '.btn-delete-pku', function (e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const name = $(this).data('name') || 'penilaian ini';
            Swal.fire({
                title: 'Hapus Penilaian?',
                text: `Data penilaian administrasi "${name}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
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
