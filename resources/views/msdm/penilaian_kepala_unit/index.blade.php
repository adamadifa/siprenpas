@extends('layouts.app')
@section('titlepage', 'Penilaian Kepala Unit')

@section('content')
<div class="space-y-6">

    <!-- ================= 1. PAGE HEADER & BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-1">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0 font-bold border border-emerald-200 shadow-2xs">
                <i class="ti ti-clipboard-check"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Penilaian Kepala Unit
                </h1>
                <p class="text-xs text-slate-500 font-medium">
                    Angket evaluasi administrasi kepala sekolah / madrasah (32 aspek × 5 opsi skor, maksimal 160)
                </p>
            </div>
        </div>

        <div class="flex flex-col md:items-end gap-2.5">
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-sm"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-500">MSDM & Layanan</span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="font-bold text-slate-800">Penilaian Kepala Unit</span>
            </nav>

            @can('penilaiankepalaunit.create')
                <a href="{{ route('penilaiankepalaunit.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-xs transition active:scale-95">
                    <i class="ti ti-plus text-base"></i>
                    <span>Isi Angket Penilaian</span>
                </a>
            @endcan
        </div>
    </div>

    <!-- ================= 2. EXECUTIVE STATISTICS SUMMARY ================= -->
    <div class="rounded-2xl shadow-sm bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-800 text-white p-5 sm:p-6 border border-emerald-950/30 relative overflow-hidden">
        <div class="absolute -right-8 -bottom-10 text-white/5 pointer-events-none">
            <i class="ti ti-clipboard-check text-[180px]"></i>
        </div>

        <div class="relative z-10 flex flex-wrap sm:flex-nowrap items-stretch justify-between gap-y-5">
            <div class="flex-1 min-w-[140px] px-3 sm:px-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-200">Total Penilaian</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/15 text-white border border-white/20">Angket</span>
                    </div>
                    <div class="text-3xl sm:text-4xl font-black text-white tracking-tight mt-1.5">{{ number_format($stats['total_penilaian']) }}</div>
                </div>
                <div class="mt-3 text-[11px] text-emerald-200/90 flex items-center gap-1">
                    <i class="ti ti-file-check text-xs opacity-75"></i>
                    <span>Dokumen tersimpan</span>
                </div>
            </div>

            <div class="hidden sm:block w-[1px] bg-gradient-to-b from-transparent via-white/30 to-transparent self-center h-16 shrink-0"></div>

            <div class="flex-1 min-w-[140px] px-3 sm:px-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-200">Rata-rata Nilai</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/15 text-emerald-100 border border-white/20">Skor / 160</span>
                    </div>
                    <div class="text-3xl sm:text-4xl font-black text-white tracking-tight mt-1.5">{{ number_format($stats['rata_nilai'], 1) }}%</div>
                </div>
                <div class="mt-3 text-[11px] text-emerald-200/90 flex items-center gap-1">
                    <i class="ti ti-chart-bar text-xs opacity-75"></i>
                    <span>Persentase akhir</span>
                </div>
            </div>

            <div class="hidden sm:block w-[1px] bg-gradient-to-b from-transparent via-white/30 to-transparent self-center h-16 shrink-0"></div>

            <div class="flex-1 min-w-[140px] px-3 sm:px-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-200">Nilai Tertinggi</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/15 text-emerald-100 border border-white/20">Top</span>
                    </div>
                    <div class="text-3xl sm:text-4xl font-black text-white tracking-tight mt-1.5">{{ number_format($stats['nilai_tertinggi'], 1) }}%</div>
                </div>
                <div class="mt-3 text-[11px] text-emerald-200/90 flex items-center gap-1">
                    <i class="ti ti-trophy text-xs opacity-75"></i>
                    <span>Capaian terbaik</span>
                </div>
            </div>

            <div class="hidden sm:block w-[1px] bg-gradient-to-b from-transparent via-white/30 to-transparent self-center h-16 shrink-0"></div>

            <div class="flex-1 min-w-[140px] px-3 sm:px-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-200">Unit Dinilai</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/15 text-emerald-100 border border-white/20">Unit</span>
                    </div>
                    <div class="text-3xl sm:text-4xl font-black text-white tracking-tight mt-1.5">{{ number_format($stats['jumlah_unit']) }}</div>
                </div>
                <div class="mt-3 text-[11px] text-emerald-200/90 flex items-center gap-1">
                    <i class="ti ti-building text-xs opacity-75"></i>
                    <span>Sekolah / Madrasah</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER TOOLBAR ================= -->
    <form action="{{ route('penilaiankepalaunit.index') }}" method="GET" class="w-full">
        <div class="flex flex-col md:flex-row items-center gap-2.5 sm:gap-3 w-full">
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                <input type="text"
                       name="nama_kepala"
                       value="{{ Request('nama_kepala') }}"
                       placeholder="Cari Nama Kepala Unit atau NPP..."
                       class="w-full pl-11 pr-4 py-2.5 text-sm bg-white border border-slate-300/90 rounded-lg text-slate-800 font-medium placeholder-slate-400 shadow-xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
            </div>

            <div class="w-full md:w-48 shrink-0">
                <select name="kode_unit" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300/90 rounded-lg text-slate-800 font-medium shadow-xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    <option value="">-- Semua Unit --</option>
                    @foreach ($units as $u)
                        <option value="{{ $u->kode_unit }}" {{ Request('kode_unit') == $u->kode_unit ? 'selected' : '' }}>
                            {{ $u->nama_unit }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-full md:w-40 shrink-0">
                <select name="semester" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300/90 rounded-lg text-slate-800 font-medium shadow-xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    <option value="">-- Semester --</option>
                    <option value="Ganjil" {{ Request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ Request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <div class="w-full md:w-44 shrink-0">
                <select name="kode_ta" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300/90 rounded-lg text-slate-800 font-medium shadow-xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    <option value="">-- Tahun Ajaran --</option>
                    @foreach ($tahunajaran as $ta)
                        <option value="{{ $ta->kode_ta }}" {{ Request('kode_ta') == $ta->kode_ta ? 'selected' : '' }}>
                            {{ $ta->tahun_ajaran }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 shrink-0 w-full md:w-auto">
                <button type="submit" class="w-full md:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-lg shadow-xs transition inline-flex items-center justify-center gap-2 cursor-pointer active:scale-95 whitespace-nowrap">
                    <i class="ti ti-search text-base"></i>
                    <span>Cari</span>
                </button>
                @if(Request('nama_kepala') || Request('kode_unit') || Request('semester') || Request('kode_ta'))
                    <a href="{{ route('penilaiankepalaunit.index') }}" class="py-2.5 px-3 bg-white hover:bg-slate-100 text-slate-600 border border-slate-300/90 rounded-lg font-semibold text-sm transition inline-flex items-center justify-center shrink-0 shadow-xs" title="Reset Filter">
                        <i class="ti ti-refresh text-base"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 4. COMPACT CARDS LIST ================= -->
    <div class="space-y-2 sm:space-y-2.5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <span class="font-bold text-slate-900 text-sm flex items-center gap-1.5">
                    <i class="ti ti-list-check text-emerald-600 text-base"></i>
                    <span>Daftar Hasil Penilaian</span>
                </span>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                <span>Menampilkan <strong class="text-slate-800 font-bold">{{ $penilaian->firstItem() ?? 0 }}-{{ $penilaian->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800 font-bold">{{ $penilaian->total() }}</strong> penilaian</span>
            </div>
            <div class="text-slate-400 font-medium">
                Rumus: <strong class="text-slate-700">Skor / (32 × 5) × 100%</strong>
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
            <div class="bg-white border border-slate-200/90 hover:border-emerald-300/90 rounded-xl px-3.5 py-3 sm:px-4 sm:py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    
                    <div class="flex items-center gap-3 sm:gap-3.5 flex-1 min-w-0">
                        <div class="hidden sm:flex w-6 h-6 rounded-md bg-slate-100 text-slate-400 text-[10px] font-bold items-center justify-center shrink-0 border border-slate-200/60">
                            {{ $loop->iteration + $penilaian->firstItem() - 1 }}
                        </div>

                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200/80 flex flex-col items-center justify-center text-emerald-800 shrink-0 shadow-2xs">
                            <span class="text-xs sm:text-sm font-black leading-none">{{ number_format($d->nilai_akhir, 0) }}%</span>
                            <span class="text-[9px] font-bold text-emerald-600 mt-0.5">{{ $d->total_skor }}/160</span>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                <h4 class="text-sm font-bold text-slate-800 group-hover:text-emerald-800 transition truncate max-w-[220px] sm:max-w-xs md:max-w-sm">
                                    {{ $d->nama_kepala }}
                                </h4>

                                @if(!empty($d->npp))
                                    <span class="px-1.5 py-0.5 rounded text-[10.5px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $d->npp }}
                                    </span>
                                @endif

                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->unit->nama_unit ?? $d->kode_unit }}
                                </span>

                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeColor }}">
                                    {{ $d->kategori_nilai }} ({{ number_format($d->nilai_akhir, 2) }}%)
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 mt-1 text-[11px] text-slate-500">
                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                    <i class="ti ti-book-2 text-slate-400"></i>
                                    <span>Semester {{ $d->semester }}</span>
                                    @if($d->tahunAjaran)
                                        <span class="text-slate-400">({{ $d->tahunAjaran->tahun_ajaran }})</span>
                                    @endif
                                </span>

                                <span class="inline-flex items-center gap-1 text-slate-500">
                                    <span class="text-slate-300">•</span>
                                    <i class="ti ti-calendar text-slate-400"></i>
                                    <span>{{ \Carbon\Carbon::parse($d->tanggal_penilaian)->translatedFormat('l, d F Y') }}</span>
                                </span>

                                <span class="inline-flex items-center gap-1 text-slate-600 font-medium">
                                    <span class="text-slate-300">•</span>
                                    <i class="ti ti-sum text-slate-400"></i>
                                    <span>Skor: <strong class="text-slate-800">{{ $d->total_skor }}</strong> / {{ $d->skor_maksimal }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        <a href="{{ route('penilaiankepalaunit.show', Crypt::encrypt($d->id)) }}"
                           class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 shadow-2xs"
                           title="Lihat Detail Angket">
                            <i class="ti ti-eye text-sm text-blue-600"></i>
                            <span class="hidden sm:inline">Detail</span>
                        </a>

                        <a href="{{ route('penilaiankepalaunit.cetak', Crypt::encrypt($d->id)) }}"
                           target="_blank"
                           class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 hover:border-indigo-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 shadow-2xs"
                           title="Cetak Format Resmi">
                            <i class="ti ti-printer text-sm text-indigo-600"></i>
                            <span class="hidden sm:inline">Cetak</span>
                        </a>

                        @can('penilaiankepalaunit.edit')
                            <a href="{{ route('penilaiankepalaunit.edit', Crypt::encrypt($d->id)) }}"
                               class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-xs font-semibold inline-flex items-center gap-1.5 transition active:scale-95 shadow-2xs"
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
                                        class="btn-delete-pku w-8 h-8 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 hover:border-rose-200 text-xs font-semibold inline-flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs"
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
            <div class="bg-white border border-slate-200/90 rounded-2xl p-12 text-center shadow-xs">
                <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3.5 text-2xl border border-slate-200/80">
                    <i class="ti ti-clipboard-off text-3xl"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Data Penilaian Kepala Unit</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-5">
                    Silakan isi angket penilaian administrasi kepala sekolah / madrasah untuk mulai merekap nilai.
                </p>
                @can('penilaiankepalaunit.create')
                    <a href="{{ route('penilaiankepalaunit.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95">
                        <i class="ti ti-plus text-base"></i>
                        <span>Isi Angket Pertama</span>
                    </a>
                @endcan
            </div>
        @endforelse

        <div class="pt-4">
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
