@extends('layouts.app')
@section('titlepage', 'Pembayaran Pendidikan')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $hasFilter = Request('nama_lengkap') || Request('kode_unit') || Request('tingkat') || Request('asrama') !== null && Request('asrama') !== '' || Request('kode_ta');
    @endphp

    <div class="w-full space-y-3">
        {{-- 1. Header --}}
        <div>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Pembayaran Pendidikan</h1>
            <p class="text-[11px] font-medium text-slate-400 mt-1">
                Manajemen tagihan, pembayaran SPP, kenaikan kelas, &amp; administrasi keuangan siswa.
            </p>
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Total Data Siswa</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ number_format($pendaftaran->total(), 0, ',', '.') }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-users text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">TA Aktif</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $tahun_ajaran->tahun_ajaran ?? '-' }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-calendar-event text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">TA Siswa Baru (PPDB)</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ optional($ta_ppdb)->tahun_ajaran ?? '-' }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-user-plus text-sm text-white"></i>
                    </div>
                </div>
                <div class="p-2.5 sm:px-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Unit Terdaftar</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ count($unit) }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-building-community text-sm text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('pembayaranpendidikan.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center gap-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2 flex-1 min-w-0">
                    <div class="relative">
                        <i class="ti ti-search text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" name="nama_lengkap" value="{{ Request('nama_lengkap') }}" placeholder="Cari Siswa / NIS..."
                            class="w-full h-[34px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                    </div>

                    <div class="relative">
                        <select name="kode_unit" id="kode_unit_search"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Unit</option>
                            @foreach ($unit as $d)
                                <option value="{{ $d->kode_unit }}" {{ Request('kode_unit') == $d->kode_unit ? 'selected' : '' }}>
                                    {{ $d->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="tingkat" id="tingkat"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Tingkat</option>
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="asrama" id="asrama"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Tipe</option>
                            <option value="1" {{ Request('asrama') == '1' ? 'selected' : '' }}>Asrama</option>
                            <option value="0" {{ Request('asrama') == '0' ? 'selected' : '' }}>Reguler / Non-Asrama</option>
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="kode_ta" id="kode_ta_search"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua TA</option>
                            @foreach ($tahunajaran as $d)
                                <option value="{{ $d->kode_ta }}"
                                    @if (!empty(Request('kode_ta'))) @if (Request('kode_ta') == $d->kode_ta) selected @endif
                                    @else @if ($kode_ta == $d->kode_ta) selected @endif
                                    @endif>
                                    {{ $d->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="submit"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-search text-xs"></i>
                        <span>Cari</span>
                    </button>
                    <a href="{{ route('pembayaranpendidikan.index') }}" title="Reset Filter"
                        class="h-[34px] w-[34px] rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                        <i class="ti ti-refresh text-xs"></i>
                    </a>
                </div>
            </form>
        </div>

        {{-- 4. Main Data Table --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-3.5 py-2 text-white flex flex-wrap items-center justify-between gap-2" style="background-color: {{ $themeColor1 }};">
                <div class="flex items-center gap-2">
                    <i class="ti ti-list-check text-sm text-white/90"></i>
                    <span class="text-xs font-extrabold tracking-wide">Data Siswa &amp; Status Pembayaran</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/15 text-white">TA: {{ $tahun_ajaran->tahun_ajaran ?? '-' }}</span>
                </div>

                @php
                    $anyCanPromote = false;
                    foreach ($pendaftaran as $d) {
                        if ($d->kode_ta != optional($ta_ppdb)->kode_ta && $d->status_naik_kelas != 1 && $d->status_siswa == 1) {
                            $anyCanPromote = true;
                            break;
                        }
                    }
                @endphp
                @if ($anyCanPromote)
                    <button type="button" id="btnBulkNaikKelas"
                        class="h-7 px-3 rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-[11px] inline-flex items-center gap-1 transition-colors cursor-pointer">
                        <i class="ti ti-arrow-up text-xs"></i>
                        <span>Naik Kelas Massal</span>
                    </button>
                @endif
            </div>

            <style>
                .table-sticky { border-collapse: separate; border-spacing: 0; }
                .table-sticky thead tr, .table-sticky thead th { background-color: {{ $themeColor1 }} !important; color: #ffffff !important; }
                .table-sticky td.sticky-col-left-1, .table-sticky td.sticky-col-left-2, .table-sticky td.sticky-col-left-3, .table-sticky td.sticky-col-left-4, .table-sticky td.sticky-col-left-5, .table-sticky td.sticky-col-left-6, .table-sticky td.sticky-col-right { background-color: #ffffff; }
                .table-sticky tbody tr:hover td, .table-sticky tbody tr:hover td.sticky-col-left-1, .table-sticky tbody tr:hover td.sticky-col-left-2, .table-sticky tbody tr:hover td.sticky-col-left-3, .table-sticky tbody tr:hover td.sticky-col-left-4, .table-sticky tbody tr:hover td.sticky-col-left-5, .table-sticky tbody tr:hover td.sticky-col-left-6, .table-sticky tbody tr:hover td.sticky-col-right { background-color: #f8fafc !important; }
                .table-sticky tr.row-danger td, .table-sticky tr.row-danger td.sticky-col-left-1, .table-sticky tr.row-danger td.sticky-col-left-2, .table-sticky tr.row-danger td.sticky-col-left-3, .table-sticky tr.row-danger td.sticky-col-left-4, .table-sticky tr.row-danger td.sticky-col-left-5, .table-sticky tr.row-danger td.sticky-col-left-6, .table-sticky tr.row-danger td.sticky-col-right { background-color: #fff1f2 !important; }
                .sticky-col-left-1 { position: sticky; left: 0; z-index: 2; width: 38px; min-width: 38px; max-width: 38px; }
                .sticky-col-left-2 { position: sticky; left: 38px; z-index: 2; width: 40px; min-width: 40px; max-width: 40px; }
                .sticky-col-left-3 { position: sticky; left: 78px; z-index: 2; width: 125px; min-width: 125px; max-width: 125px; }
                .sticky-col-left-4 { position: sticky; left: 203px; z-index: 2; width: 80px; min-width: 80px; max-width: 80px; }
                .sticky-col-left-5 { position: sticky; left: 283px; z-index: 2; width: 85px; min-width: 85px; max-width: 85px; }
                .sticky-col-left-6 { position: sticky; left: 368px; z-index: 2; width: 200px; min-width: 200px; max-width: 200px; box-shadow: 2px 0 5px -2px rgba(0,0,0,0.06); }
                .sticky-col-right { position: sticky; right: 0; z-index: 2; width: 100px; min-width: 100px; max-width: 100px; box-shadow: -2px 0 5px -2px rgba(0,0,0,0.06); }
                .table-sticky thead th.sticky-col-left-1, .table-sticky thead th.sticky-col-left-2, .table-sticky thead th.sticky-col-left-3, .table-sticky thead th.sticky-col-left-4, .table-sticky thead th.sticky-col-left-5, .table-sticky thead th.sticky-col-left-6, .table-sticky thead th.sticky-col-right { z-index: 3; }
            </style>

            <div class="overflow-x-auto">
                <form action="{{ route('pembayaranpendidikan.bulknaikkelas') }}" method="POST" id="formBulkNaikKelas">
                    @csrf
                    <table class="w-full text-left text-[11px] border-0 table-sticky">
                        <thead class="text-[10px] font-bold uppercase tracking-wider border-b border-white/15">
                            <tr>
                                <th class="py-1.5 px-2 text-center sticky-col-left-1"><input type="checkbox" id="checkAll" class="w-3.5 h-3.5 rounded cursor-pointer accent-emerald-600"></th>
                                <th class="py-1.5 px-2 text-center sticky-col-left-2">No</th>
                                <th class="py-1.5 px-2.5 sticky-col-left-3">No. Daftar</th>
                                <th class="py-1.5 px-2.5 sticky-col-left-4">ID Siswa</th>
                                <th class="py-1.5 px-2.5 sticky-col-left-5">NIS</th>
                                <th class="py-1.5 px-2.5 sticky-col-left-6">Nama Lengkap</th>
                                <th class="py-1.5 px-2.5">Tipe Biaya</th>
                                <th class="py-1.5 px-2.5">Unit</th>
                                <th class="py-1.5 px-2 text-center">Tngkt</th>
                                <th class="py-1.5 px-2.5">Kelas</th>
                                <th class="py-1.5 px-2.5 text-center">Status</th>
                                <th class="py-1.5 px-2.5 text-center sticky-col-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white text-slate-700 font-medium">
                            @forelse ($pendaftaran as $d)
                                <tr class="transition-colors @if(in_array($d->status_siswa, [3, 4, 5])) row-danger @endif">
                                    <td class="py-1.5 px-2 text-center sticky-col-left-1">
                                        @if ($d->kode_ta != optional($ta_ppdb)->kode_ta && $d->status_naik_kelas != 1 && $d->status_siswa == 1)
                                            <input type="checkbox" name="no_pendaftaran[]" value="{{ $d->no_pendaftaran }}" class="checkItem w-3.5 h-3.5 rounded cursor-pointer accent-emerald-600">
                                        @elseif($d->status_naik_kelas == 1)
                                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold" title="Sudah Naik Kelas">
                                                <i class="ti ti-arrow-up"></i>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-2 text-center text-slate-400 font-semibold sticky-col-left-2">
                                        {{ $loop->iteration + ($pendaftaran->currentPage() - 1) * $pendaftaran->perPage() }}
                                    </td>
                                    <td class="py-1.5 px-2.5 font-mono font-bold text-slate-800 sticky-col-left-3 whitespace-nowrap">{{ $d->no_pendaftaran }}</td>
                                    <td class="py-1.5 px-2.5 font-mono text-slate-500 sticky-col-left-4 whitespace-nowrap">{{ $d->id_siswa }}</td>
                                    <td class="py-1.5 px-2.5 font-mono font-bold text-slate-700 sticky-col-left-5 whitespace-nowrap">{{ $d->nis ?? '-' }}</td>
                                    <td class="py-1.5 px-2.5 sticky-col-left-6">
                                        <span class="font-bold text-slate-800 block truncate max-w-[185px]" title="{{ $d->nama_lengkap }}">{{ $d->nama_lengkap }}</span>
                                    </td>
                                    <td class="py-1.5 px-2.5 whitespace-nowrap">
                                        @if($d->asrama == 1)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">Asrama{{ $d->is_pindahan == 1 ? ' (Pindahan)' : '' }}</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Reguler{{ $d->is_pindahan == 1 ? ' (Pindahan)' : '' }}</span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-2.5 whitespace-nowrap text-slate-600">{{ $d->nama_unit }}</td>
                                    <td class="py-1.5 px-2 text-center whitespace-nowrap">
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200/80 text-[10px] font-bold">{{ $d->tingkat }}</span>
                                    </td>
                                    <td class="py-1.5 px-2.5 whitespace-nowrap">
                                        @if (!empty($d->nama_kelas))
                                            <span class="font-semibold text-slate-800">{{ $d->nama_kelas }}</span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">Belum diploting</span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-2.5 text-center whitespace-nowrap">
                                        @if($d->status_siswa == 1)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Aktif</span>
                                        @elseif($d->status_siswa == 2)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200/70">Lulus / Naik</span>
                                        @elseif($d->status_siswa == 3)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70" title="{{ $d->alasan_keluar }}">Mengundurkan Diri</span>
                                        @elseif($d->status_siswa == 4)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70" title="{{ $d->alasan_keluar }}">Pindah</span>
                                        @elseif($d->status_siswa == 5)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70" title="{{ $d->alasan_keluar }}">Dikeluarkan</span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-2.5 text-center sticky-col-right">
                                        <div class="inline-flex items-center gap-1 justify-center">
                                            @can('pembayaranpdd.show')
                                                <a href="#" class="btnShow w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}" title="Pembayaran SPP & Tagihan">
                                                    <i class="ti ti-wallet text-xs"></i>
                                                </a>
                                            @endcan
                                            @if ($d->kode_ta != optional($ta_ppdb)->kode_ta)
                                                @if ($d->status_naik_kelas == 1)
                                                    <a href="{{ route('pembayaranpendidikan.batalkannaikkelas', Crypt::encrypt($d->no_pendaftaran)) }}"
                                                        class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors"
                                                        onclick="return confirm('Apakah Anda yakin ingin membatalkan kenaikan kelas ini?')" title="Batalkan Kenaikan Kelas">
                                                        <i class="ti ti-arrow-back-up text-xs"></i>
                                                    </a>
                                                @else
                                                    <a href="#" class="btnNaikKelasTrigger w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                        no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}" title="Proses Naik Kelas">
                                                        <i class="ti ti-arrow-up text-xs"></i>
                                                    </a>
                                                @endif
                                            @endif
                                            @if($d->status_siswa == 1)
                                                <a href="#" class="btnProsesKeluarTabel w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                    no_pendaftaran="{{ Crypt::encrypt($d->no_pendaftaran) }}" title="Proses Siswa Keluar">
                                                    <i class="ti ti-user-x text-xs"></i>
                                                </a>
                                            @elseif(in_array($d->status_siswa, [3, 4, 5]))
                                                <form action="{{ route('pembayaranpendidikan.batalkankeluar', Crypt::encrypt($d->no_pendaftaran)) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan status keluar siswa ini?')">
                                                    @csrf
                                                    <button type="submit" class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors cursor-pointer" title="Batalkan Keluar">
                                                        <i class="ti ti-rotate-clockwise text-xs"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="py-8 text-center text-slate-400">
                                        <i class="ti ti-receipt-off text-2xl block mb-1"></i>
                                        <span class="text-xs font-medium">Tidak ada data siswa ditemukan.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>
            </div>

            <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <span class="text-[11px] text-slate-500 font-medium">
                    Menampilkan <strong>{{ $pendaftaran->firstItem() ?? 0 }}</strong> - <strong>{{ $pendaftaran->lastItem() ?? 0 }}</strong> dari <strong>{{ $pendaftaran->total() }}</strong> siswa
                </span>
                <div>{{ $pendaftaran->appends(request()->all())->links('vendor.pagination.custom-tailwind') }}</div>
            </div>
        </div>
    </div>

    <x-modal-form id="modal" size="modal-xl" show="loadmodal" title="" />
    <x-modal-form id="modalpotongan" size="" show="loadmodalpotongan" title="" />
    <x-modal-form id="modalmutasi" size="" show="loadmodalmutasi" title="" />
    <x-modal-form id="modalrencanaspp" size="modal-lg" show="loadmodalrencanaspp" title="" />
    <x-modal-form id="modaleditrencanaspp" size="modal-lg" show="loadeditrencanaspp" title="" />
    <x-modal-form id="modalpembayaran" size="modal-xl" show="loadmodalpembayaran" title="" />
    <x-modal-form id="modalDetailbayar" size="modal-xl" show="loaddetailbayar" title="" />
    <x-modal-form id="modaleditbiaya" size="modal-lg" show="loadeditbiaya" title="" />

    {{-- Modal Proses Keluar Tabel --}}
    <div class="modal fade" id="modalProsesKeluarTabel" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border border-slate-200/90 shadow-2xl rounded-2xl bg-white overflow-hidden">
                <div class="px-5 py-3.5 bg-white border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center">
                            <i class="ti ti-user-x text-base"></i>
                        </div>
                        <h5 class="modal-title text-sm font-bold text-slate-800 mb-0">Proses Siswa Keluar</h5>
                    </div>
                    <button type="button" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer" data-bs-dismiss="modal">
                        <i class="ti ti-x text-base"></i>
                    </button>
                </div>

                <form action="" method="POST" id="formProsesKeluarTabel" autocomplete="off">
                    @csrf
                    <div class="p-4 space-y-3">
                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Status Siswa Baru <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-user-exclamation text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <select name="status_siswa" required
                                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-rose-500 transition-colors cursor-pointer">
                                    <option value="3">Mengundurkan Diri</option>
                                    <option value="4">Pindah Sekolah</option>
                                    <option value="5">Dikeluarkan</option>
                                </select>
                                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Tanggal Keluar <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ti ti-calendar text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text" name="tanggal_keluar" id="tanggal_keluar" value="{{ date('Y-m-d') }}" required placeholder="Pilih Tanggal..."
                                    class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:border-rose-500 transition-colors cursor-pointer">
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Alasan Keluar <span class="text-rose-500">*</span></label>
                            <textarea name="alasan_keluar" rows="3" required placeholder="Tuliskan alasan detail siswa keluar..."
                                class="w-full p-2.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-rose-500 transition-colors resize-none"></textarea>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                            <i class="ti ti-device-floppy text-sm"></i><span>Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Pilihan Biaya Naik Kelas --}}
    <div class="modal fade" id="modalPilihanBiayaNaikKelas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-2xl border border-slate-200 shadow-xl overflow-hidden bg-white">
                <div class="px-5 py-3.5 text-white flex items-center justify-between" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-arrow-up text-base"></i>
                        <h5 class="modal-title font-bold text-sm text-white mb-0">Pilih Konfigurasi Biaya Tingkat Baru</h5>
                    </div>
                    <button type="button" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white flex items-center justify-center cursor-pointer" data-bs-dismiss="modal">
                        <i class="ti ti-x text-sm"></i>
                    </button>
                </div>
                <div class="p-4 space-y-3">
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-900 flex items-start gap-2">
                        <i class="ti ti-info-circle text-emerald-600 text-base shrink-0"></i>
                        <div>
                            Siswa <strong id="naik-kelas-nama-siswa">Siswa</strong> akan dinaikkan ke <strong>Tingkat <span id="naik-kelas-tingkat-baru">X</span></strong>.
                            Silakan pilih salah satu opsi konfigurasi biaya di bawah.
                        </div>
                    </div>
                    <div class="row g-3" id="container-pilihan-biaya"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('myscript')
<script>
    $(function() {
        let currentNaikKelasNoPendaftaran = '';

        // Handle Klik Tombol Naik Kelas (Cek Biaya)
        $(document).on('click', '.btnNaikKelasTrigger', function(e) {
            e.preventDefault();
            var no_pendaftaran = $(this).attr('no_pendaftaran');
            currentNaikKelasNoPendaftaran = no_pendaftaran;

            Swal.fire({
                html: `
                    <div class="flex flex-col items-center text-center py-2">
                        <div class="w-10 h-10 rounded-full border-3 border-slate-200 border-t-emerald-700 animate-spin mb-3"></div>
                        <p class="text-xs font-bold text-slate-700">Memeriksa konfigurasi biaya...</p>
                    </div>
                `,
                showConfirmButton: false,
                allowOutsideClick: false,
                backdrop: 'rgba(15, 23, 42, 0.45)',
                customClass: { popup: 'v2-delete-modal' }
            });

            $.ajax({
                url: `/pembayaranpendidikan/${no_pendaftaran}/cekbiayanext`,
                type: 'GET',
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        if (response.count === 1) {
                            // If only 1 biaya exists, ask for simple confirmation and process
                            window.showDeleteConfirm({
                                title: 'Konfirmasi Naik Kelas',
                                message: `Yakin ingin menaikkan ${response.nama_siswa} ke tingkat ${response.tingkat_baru}?`,
                                itemName: response.nama_siswa,
                                itemSub: `Tingkat Baru: ${response.tingkat_baru}`,
                                warningNote: 'Tagihan biaya tingkat baru akan diterapkan.',
                                confirmText: 'Ya, Proses!',
                                variant: 'primary',
                                onConfirm: () => {
                                    window.location.href = `/pembayaranpendidikan/${no_pendaftaran}/prosesnaikkelas`;
                                }
                            });
                        } else {
                            // If multiple biaya exist, show the modal with cards
                            $('#naik-kelas-nama-siswa').text(response.nama_siswa);
                            $('#naik-kelas-tingkat-baru').text(response.tingkat_baru);
                            $('#container-pilihan-biaya').html(response.html);
                            $('#modalPilihanBiayaNaikKelas').modal('show');
                        }
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    window.showErrorAlert(xhr.responseJSON ? xhr.responseJSON.message : 'Gagal memproses data.', 'Error');
                }
            });
        });

        // Handle Pemilihan Biaya pada Card
        $(document).on('click', '.btnPilihBiayaNaikKelas', function(e) {
            e.preventDefault();
            var kode_biaya = $(this).data('kode-biaya');

            Swal.fire({
                html: `
                    <div class="flex flex-col items-center text-center py-2">
                        <div class="w-10 h-10 rounded-full border-3 border-slate-200 border-t-emerald-700 animate-spin mb-3"></div>
                        <p class="text-xs font-bold text-slate-700">Sedang memproses...</p>
                    </div>
                `,
                showConfirmButton: false,
                allowOutsideClick: false,
                backdrop: 'rgba(15, 23, 42, 0.45)',
                customClass: { popup: 'v2-delete-modal' }
            });

            $.ajax({
                url: `/pembayaranpendidikan/${currentNaikKelasNoPendaftaran}/simpannaikkelas`,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_biaya: kode_biaya
                },
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        window.showSuccessAlert(response.message, 'Berhasil!');
                        $('#modalPilihanBiayaNaikKelas').modal('hide');
                        setTimeout(() => window.location.reload(), 900);
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    window.showErrorAlert(xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.', 'Gagal!');
                }
            });
        });

        // Initialize flatpickr on date field
        $(".flatpickr-date").flatpickr({
            altInput: true,
            altFormat: "d F Y",
            dateFormat: "Y-m-d",
            defaultDate: "today"
        });

        $(document).on('click', '.btnProsesKeluarTabel', function(e) {
            e.preventDefault();
            var no_pendaftaran = $(this).attr('no_pendaftaran');
            $('#formProsesKeluarTabel').attr('action', `/pembayaranpendidikan/${no_pendaftaran}/proses-keluar`);
            $('#modalProsesKeluarTabel').modal('show');
        });

        // Multi-modal stacking & backdrop handler
        $(document).on('show.bs.modal', '.modal', function() {
            const numOpen = $('.modal.show').not(this).length;
            const modalZIndex = 1060 + (20 * numOpen);
            $(this).css('z-index', modalZIndex);
        });

        $(document).on('shown.bs.modal', '.modal', function() {
            // Re-assign z-index so backdrops layer precisely between modals
            $('.modal-backdrop').each(function(index) {
                $(this).css('z-index', 1050 + (20 * index));
            });
            $('.modal.show').each(function(index) {
                $(this).css('z-index', 1060 + (20 * index));
            });
        });

        $(document).on('hidden.bs.modal', '.modal', function() {
            if ($('.modal.show').length > 0) {
                $('body').addClass('modal-open');
                $('.modal-backdrop').each(function(index) {
                    $(this).css('z-index', 1050 + (20 * index));
                });
                $('.modal.show').each(function(index) {
                    $(this).css('z-index', 1060 + (20 * index));
                });
            }
        });

        const loading = `<div class="sk-wave sk-primary" style="margin:auto">
            <div class="sk-wave-rect"></div>
            <div class="sk-wave-rect"></div>
            <div class="sk-wave-rect"></div>
            <div class="sk-wave-rect"></div>
            <div class="sk-wave-rect"></div>
            </div>`;


        $('.btnShow').click(function(e) {
            e.preventDefault();
            var no_pendaftaran = $(this).attr('no_pendaftaran');
            $("#modal").modal("show");
            $("#modal").find("#loadmodal").html(loading);
            $.ajax({
                url: `/pembayaranpendidikan/${no_pendaftaran}/show`,
                type: 'GET',
                success: function(response) {
                    $('#loadmodal').html(response);
                    getbiaya(no_pendaftaran);
                    getrencanaspp(no_pendaftaran);
                    gethistoribayar(no_pendaftaran);
                },
                error: function(error) {
                    console.error('Error loading modal content', error);
                }
            });
        });

        // Tab Switching Delegation for Modal
        $(document).on('click', '.custom-pembayaran-tabs .tab-btn, .custom-pembayaran-tabs .nav-link', function(e) {
            e.preventDefault();
            var target = $(this).attr('data-target') || $(this).attr('data-bs-target');
            if (!target) return;

            // Activate current tab button
            $(this).closest('.custom-pembayaran-tabs').find('.tab-btn, .nav-link').removeClass('active').attr('aria-selected', 'false');
            $(this).addClass('active').attr('aria-selected', 'true');

            // Switch active pane
            var container = $(this).closest('.nav-pembayaran-container');
            if (container.length) {
                container.find('.custom-tab-content > .tab-pane').removeClass('active').css('display', 'none');
                container.find('.custom-tab-content > ' + target).addClass('active').css('display', 'block');
            } else {
                $('.tab-content .tab-pane').removeClass('show active').css('display', 'none');
                $(target).addClass('show active').css('display', 'block');
            }
        });



        function getbiaya(no_pendaftaran) {
            // $(document).find(".tabelbiaya").html(`<tr>
            //     <td colspan="12" class="text-center">
            //         Loading...
            //     </td>
            // </tr>`);
            $.ajax({
                type: 'GET',
                url: `/pembayaranpendidikan/${no_pendaftaran}/getbiaya`,
                cache: false,
                success: function(res) {
                    $(document).find(".tabelbiaya").html(res);
                }
            });
        }

        $(document).on('click', '.inputpotongan', function(e) {
            const no_pendaftaran = $(this).attr('no_pendaftaran');
            const kode_biaya = $(this).attr('kode_biaya');
            const kode_jenis_biaya = $(this).attr('kode_jenis_biaya');
            const jenis_biaya = $(this).attr('jenis_biaya');
            // alert(no_pendaftaran);
            $("#modalpotongan").modal("show");
            $("#modalpotongan").find("#loadmodalpotongan").html(loading);
            $("#modalpotongan").find(".modal-title").text("Input Potongan Biaya " + jenis_biaya);
            $("#loadmodalpotongan").load(
                `/pembayaranpendidikan/${no_pendaftaran}/${kode_jenis_biaya}/${kode_biaya}/inputpotongan`
            );
        });


        $(document).on('submit', '#formPotongan', function(e) {
            e.preventDefault();
            const $form = $(this);
            clearFormErr($form);

            const potongan = $form.find("#potongan").val();
            const keterangan = $form.find("#keterangan").val();
            let valid = true;

            if (!potongan) {
                setFieldErr($form.find("#potongan"), 'Nominal potongan tidak boleh kosong.');
                valid = false;
            }
            if (!keterangan) {
                setFieldErr($form.find("#keterangan"), 'Keterangan tidak boleh kosong.');
                valid = false;
            }

            if (!valid) {
                $form.find('.border-rose-500').first().focus();
                return false;
            }

            const $btn = $form.find('button[type="submit"]');
            const origHtml = $btn.html();
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Menyimpan...</span>'
            );

            $.ajax({
                url: "{{ route('pembayaranpendidikan.storepotongan') }}",
                type: "POST",
                data: $form.serialize(),
                cache: false,
                success: function(response) {
                    window.showSuccessAlert(response.message, 'Berhasil!');
                    getbiaya(response.no_pendaftaran);
                    $("#modalpotongan").modal("hide");
                },
                error: function(xhr) {
                    window.showErrorAlert(xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan.', 'Gagal!');
                    $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html(origHtml);
                }
            });
        });


        $(document).on('click', '.inputmutasi', function(e) {
            const no_pendaftaran = $(this).attr('no_pendaftaran');
            const kode_jenis_biaya = $(this).attr('kode_jenis_biaya');
            const jenis_biaya = $(this).attr('jenis_biaya');
            const kode_biaya = $(this).attr('kode_biaya');
            // alert(no_pendaftaran);
            $("#modalmutasi").modal("show");
            $("#modalmutasi").find("#loadmodalmutasi").html(loading);
            $("#modalmutasi").find(".modal-title").text("Input Mutasi Biaya " + jenis_biaya);
            $("#loadmodalmutasi").load(
                `/pembayaranpendidikan/${no_pendaftaran}/${kode_jenis_biaya}/${kode_biaya}/inputmutasi`
            );
        });


        $(document).on('submit', '#formMutasi', function(e) {
            e.preventDefault();
            const $form = $(this);
            clearFormErr($form);

            const jumlah = $form.find("#jumlah").val();
            const keterangan = $form.find("#keterangan").val();
            let valid = true;

            if (!jumlah) {
                setFieldErr($form.find("#jumlah"), 'Jumlah mutasi tidak boleh kosong.');
                valid = false;
            }
            if (!keterangan) {
                setFieldErr($form.find("#keterangan"), 'Keterangan tidak boleh kosong.');
                valid = false;
            }

            if (!valid) {
                $form.find('.border-rose-500').first().focus();
                return false;
            }

            const $btn = $form.find('button[type="submit"]');
            const origHtml = $btn.html();
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Menyimpan...</span>'
            );

            $.ajax({
                url: "{{ route('pembayaranpendidikan.storemutasi') }}",
                type: "POST",
                data: $form.serialize(),
                cache: false,
                success: function(response) {
                    window.showSuccessAlert(response.message, 'Berhasil!');
                    getbiaya(response.no_pendaftaran);
                    $("#modalmutasi").modal("hide");
                },
                error: function(xhr) {
                    window.showErrorAlert(xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan.', 'Gagal!');
                    $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html(origHtml);
                }
            });
        });


        $(document).on('click', '#buatrencanaspp', function(e) {
            e.preventDefault();
            const no_pendaftaran = $(this).attr('no_pendaftaran');
            $("#modalrencanaspp").modal("show");
            $("#modalrencanaspp").find("#loadmodalrencanaspp").html(loading);
            $("#modalrencanaspp").find(".modal-title").text("Buat Rencana SPP");
            $("#loadmodalrencanaspp").load(`/rencanaspp/${no_pendaftaran}/create`);
        });


        $(document).on('click', '#btnBayar', function(e) {
            e.preventDefault();
            const no_pendaftaran = $(this).attr('no_pendaftaran');
            $("#modalpembayaran").modal("show");
            $("#modalpembayaran").find("#loadmodalpembayaran").html(loading);
            $("#modalpembayaran").find(".modal-title").text("Pembayaran");
            $("#loadmodalpembayaran").load(`/pembayaranpendidikan/${no_pendaftaran}/create`);

        });

        function toNumber(value) {
            let cleanValue = value.replace(/\./g, '');
            return cleanValue;
        }


        function setFieldErr($el, msg) {
            const $group = $el.closest('.field-group');
            $el.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.next('.select2-container').find('.select2-selection').addClass('!border-rose-500 !ring-1 !ring-rose-500');
            }
            $el.closest('.relative').find('i, svg, span').first().removeClass('text-slate-400 text-emerald-700').addClass('text-rose-500');
            if ($group.length) {
                $group.find('.field-error-msg').remove();
                $group.append(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1 mb-0">
                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>${msg}</span>
                    </p>
                `);
            }
        }

        function clearFormErr($form) {
            $form.find('.field-error-msg').remove();
            $form.find('#detailbayar-error-slot').empty();
            $form.find('.border-rose-500').removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $form.find('.select2-selection').removeClass('!border-rose-500 !ring-1 !ring-rose-500');
            $form.find('.relative').find('i.text-rose-500, svg.text-rose-500, span.text-rose-500').removeClass('text-rose-500').addClass('text-slate-400');
        }

        $(document).on('input change select2:select', '#formBuatrencanaspp input, #formBuatrencanaspp select, #formDetailbayar input, #formDetailbayar select, #formPotongan input, #formMutasi input', function() {
            const $el = $(this);
            $el.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $el.next('.select2-container').find('.select2-selection').removeClass('!border-rose-500 !ring-1 !ring-rose-500');
            $el.closest('.relative').find('i.text-rose-500, svg.text-rose-500, span.text-rose-500').removeClass('text-rose-500').addClass('text-slate-400');
            $el.closest('.field-group').find('.field-error-msg').remove();
        });

        $(document).on('submit', '#formBuatrencanaspp', function(e) {
            e.preventDefault();
            const $form = $(this);
            clearFormErr($form);

            let kode_biaya = $form.find("#kode_biaya").val();
            let mulai_pembayaran = $form.find("#mulai_pembayaran").val();
            let jumlah_spp_perbulan = $form.find("#jumlah_spp_perbulan").val();
            let valid = true;

            if (!kode_biaya) {
                setFieldErr($form.find("#kode_biaya"), 'Tahun Ajaran harus dipilih.');
                valid = false;
            }
            if (!mulai_pembayaran) {
                setFieldErr($form.find("#mulai_pembayaran"), 'Bulan mulai tidak boleh kosong.');
                valid = false;
            }
            if (!jumlah_spp_perbulan || jumlah_spp_perbulan === '0') {
                setFieldErr($form.find("#jumlah_spp_perbulan"), 'Jumlah SPP per bulan tidak boleh kosong.');
                valid = false;
            }

            if (!valid) {
                $form.find('.border-rose-500').first().focus();
                return false;
            }

            const $btn = $form.find('button[type="submit"]');
            const origHtml = $btn.html();
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Memproses...</span>'
            );

            $.ajax({
                type: 'POST',
                url: "{{ route('rencanaspp.store') }}",
                data: $form.serialize(),
                cache: false,
                success: function(response) {
                    window.showSuccessAlert(response.message, 'Berhasil!');
                    $("#modalrencanaspp").modal("hide");
                    getrencanaspp(response.no_pendaftaran);
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html(origHtml);
                    window.showErrorAlert(xhr.responseJSON ? xhr.responseJSON.message : 'Gagal membuat rencana SPP.', 'Gagal!');
                }
            });
        });

        function getrencanaspp(no_pendaftaran) {
            $.ajax({
                type: 'GET',
                url: `/rencanaspp/${no_pendaftaran}/getrencanaspp`,
                cache: false,
                success: function(res) {
                    $(document).find("#tabelrencanaspp").html(res);
                }
            })
        }

        $(document).on('click', '.editrencanaspp', function(e) {
            e.preventDefault();
            let kode_rencana_spp = $(this).attr('kode_rencana_spp');
            $("#modalrencanaspp").modal("show");
            $("#modalrencanaspp").find("#loadmodalrencanaspp").html(loading);
            $("#modalrencanaspp").find(".modal-title").text("Edit Rencana SPP");
            $("#loadmodalrencanaspp").load(`/rencanaspp/${kode_rencana_spp}/edit`);
        });

        $(document).on('submit', '#formEditrencanaspp', function(e) {
            e.preventDefault();
            let tagihanspppertahun = $(this).find("#tagihanspppertahun").text().replace(/[^0-9]/g, '');
            let totalspppertahun = $(this).find("#totalspppertahun").text().replace(/[^0-9]/g, '');
            if (parseInt(tagihanspppertahun) != parseInt(totalspppertahun)) {
                window.showWarningAlert('Total Rencana SPP harus sama dengan target tagihan SPP tahun ajaran ini!', 'Nominal Tidak Sesuai');
                return false;
            } else {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('rencanaspp.update') }}",
                    data: $(this).serialize(),
                    cache: false,
                    success: function(response) {
                        window.showSuccessAlert(response.message, 'Berhasil!');
                        $("#modalrencanaspp").modal("hide");
                        getrencanaspp(response.no_pendaftaran);
                    },
                    error: function(xhr) {
                        window.showErrorAlert(xhr.responseJSON ? xhr.responseJSON.message : 'Gagal memperbarui rencana SPP.', 'Gagal!');
                    }
                });
            }
        });
        let no = 1;
        $(document).on('click', '#btnTambahdetailbayar', function(e) {
            const $form = $(document).find("#formDetailbayar");
            clearFormErr($form);

            let biaya = $form.find("#kode_biaya").val();
            let databiaya = biaya ? biaya.split("|") : [];
            let kode_biaya = databiaya[1];
            let kode_jenis_biaya = databiaya[0];
            let jenis_biaya = $form.find("#kode_biaya option:selected").text();
            let jumlah = $form.find("#jumlah").val().replace(/[^0-9]/g, '');
            let keterangan = $form.find("#keterangan").val();
            let sisa_tagihan = $form.find("#sisa_tagihan").val().replace(/[^0-9]/g, '');

            if (!biaya) {
                setFieldErr($form.find("#kode_biaya"), 'Pilih komponen biaya terlebih dahulu.');
                $form.find("#kode_biaya").focus();
                return false;
            } else if (!jumlah || parseInt(jumlah) <= 0) {
                setFieldErr($form.find("#jumlah"), 'Nominal bayar tidak boleh kosong.');
                $form.find("#jumlah").focus();
                return false;
            } else if (parseInt(jumlah) > parseInt(sisa_tagihan || 0)) {
                setFieldErr($form.find("#jumlah"), 'Jumlah melebihi sisa tagihan.');
                $form.find("#jumlah").focus();
                return false;
            } else if ($(document).find(`#index_${kode_biaya+kode_jenis_biaya}`).length > 0) {
                setFieldErr($form.find("#kode_biaya"), 'Komponen biaya ini sudah ada di keranjang.');
                $form.find("#kode_biaya").focus();
                return false;
            } else {
                $form.find('#detailbayar-error-slot').empty();
                let data = `<tr id="index_${kode_biaya+kode_jenis_biaya}" class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-2 px-3.5 font-bold text-slate-800">${jenis_biaya}</td>
                    <td class='text-end py-2 px-3.5 font-mono font-bold text-emerald-700 jmlbayar'>${convertToRupiah(jumlah)}</td>
                    <td class="py-2 px-3.5 text-slate-600 text-xs">${keterangan || '-'}</td>
                    <td class="py-2 px-3.5 text-center">
                        <input type="hidden" name="kode_biaya[]" value="${kode_biaya}" />
                        <input type="hidden" name="kode_jenis_biaya[]" value="${kode_jenis_biaya}" />
                        <input type="hidden" name="keterangan[]" value="${keterangan}" />
                        <input type="hidden" name="jumlah[]" value="${jumlah}" />
                        <a href="#" key="${kode_biaya+kode_jenis_biaya}" class="delete w-6 h-6 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 inline-flex items-center justify-center transition active:scale-95 cursor-pointer shadow-2xs" title="Hapus Item">
                            <i class="ti ti-trash text-xs"></i>
                        </a>
                    </td>
                </tr>`;

                $(document).find("#detailbayar").append(data);
                no++;

                $(document).find("#formDetailbayar").find("#kode_biaya").val("").trigger("change");
                $(document).find("#formDetailbayar").find("#jumlah").val("");
                $(document).find("#formDetailbayar").find("#keterangan").val("");
                $(document).find("#formDetailbayar").find("#sisa_tagihan").val("");

                hitungTotalBayar();
            }
        });


        $(document).on('click', '.delete', function(e) {
            e.preventDefault();
            let key = $(this).attr("key");
            window.showDeleteConfirm({
                title: 'Hapus Item Pembayaran?',
                message: 'Item ini akan dikeluarkan dari daftar rincian pembayaran.',
                warningNote: 'Anda dapat menambahkannya kembali sebelum transaksi disimpan.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => {
                    $(document).find(`#index_${key}`).remove();
                    hitungTotalBayar();
                }
            });
        });


        $(document).on('click', '.btnDeletebayar', function(e) {
            e.preventDefault();
            let key = $(this).attr("key");
            window.showDeleteConfirm({
                title: 'Hapus Transaksi Pembayaran?',
                message: 'Apakah Anda yakin ingin menghapus transaksi pembayaran terakhir ini?',
                warningNote: 'Data transaksi yang dihapus tidak dapat dipulihkan kembali.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('pembayaranpendidikan.delete') }}",
                        data: {
                            '_token': "{{ csrf_token() }}",
                            'no_bukti': key
                        },
                        success: function(response) {
                            window.showSuccessAlert('Data pembayaran berhasil dihapus.', 'Berhasil!');
                            gethistoribayar(response.no_pendaftaran);
                            getbiaya(response.no_pendaftaran);
                            getrencanaspp(response.no_pendaftaran);
                        },
                        error: function(response) {
                            window.showErrorAlert(response.responseJSON ? response.responseJSON.message : 'Gagal menghapus data.', 'Gagal!');
                        }
                    });
                }
            });
        });
        $(document).on('click', '.btnDetailbayar', function(e) {
            let no_bukti = $(this).attr('no_bukti');
            $("#modalDetailbayar").modal('show');
            $("#loaddetailbayar").html(loading);
            $("#modalDetailbayar").find(".modal-title").text("Detail Pembayaran");
            $("#loaddetailbayar").load(`/pembayaranpendidikan/${no_bukti}/showdetailbayar`);

        });

        function convertToRupiah(number) {
            if (number) {
                var rupiah = "";
                var numberrev = number
                    .toString()
                    .split("")
                    .reverse()
                    .join("");
                for (var i = 0; i < numberrev.length; i++)
                    if (i % 3 == 0) rupiah += numberrev.substr(i, 3) + ".";
                return (
                    rupiah
                    .split("", rupiah.length - 1)
                    .reverse()
                    .join("")
                );
            } else {
                return number;
            }
        }

        function hitungTotalBayar() {
            let totalBayar = 0;
            $(document).find(".jmlbayar").each(function() {
                totalBayar += parseInt($(this).text().replace(/[^0-9]/g, ''));
            });
            $("#totalbayar").text(convertToRupiah(totalBayar));
        }

        $(document).on('submit', '#formDetailbayar', function(e) {
            e.preventDefault();
            const $form = $(this);
            clearFormErr($form);

            let tanggal = $form.find("#tanggal").val();
            let cekdetail = $form.find('#tableDetailbayar').find('#detailbayar tr').length;
            let metode_pembayaran = $form.find("#metode_pembayaran").val();
            let valid = true;

            if (!tanggal) {
                setFieldErr($form.find("#tanggal"), 'Tanggal transaksi tidak boleh kosong.');
                valid = false;
            }
            if (cekdetail == 0) {
                $form.find('#detailbayar-error-slot').html(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1.5 pl-1 flex items-center gap-1 mb-0">
                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>Tambahkan minimal 1 item biaya ke keranjang pembayaran.</span>
                    </p>
                `);
                valid = false;
            }
            if (!metode_pembayaran) {
                setFieldErr($form.find("#metode_pembayaran"), 'Pilih metode pembayaran terlebih dahulu.');
                valid = false;
            }

            if (!valid) {
                const $firstErr = $form.find('.border-rose-500').first();
                if ($firstErr.length) $firstErr.focus();
                else $form.find("#kode_biaya").focus();
                return false;
            } else {
                const $btnSimpan = $form.find("#btnSimpan");
                const origHtml = $btnSimpan.html();
                $btnSimpan.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(
                    '<svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Menyimpan...</span>'
                );
                $.ajax({
                    type: "POST",
                    url: "{{ route('pembayaranpendidikan.store') }}",
                    cache: false,
                    data: $form.serialize(),
                    success: function(respond) {
                        window.showSuccessAlert(respond.message, 'Berhasil!');
                        $("#modalpembayaran").modal("hide");
                        gethistoribayar(respond.no_pendaftaran);
                        getrencanaspp(respond.no_pendaftaran);
                        getbiaya(respond.no_pendaftaran);
                    },
                    error: function(respond) {
                        $btnSimpan.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html(origHtml);
                        window.showErrorAlert(respond.responseJSON ? respond.responseJSON.message : 'Gagal menyimpan pembayaran.', 'Gagal!');
                    }
                });
            }
        });

        function gethistoribayar(no_pendaftaran) {
            $.ajax({
                type: 'GET',
                url: `/pembayaranpendidikan/${no_pendaftaran}/gethistoribayar`,
                cache: false,
                success: function(res) {
                    $(document).find("#tabelhistoribayar").html(res);
                }
            });
        }

        function getTingkatByUnit(kode_unit, selected = '') {
            selected = "{{ Request('tingkat') }}"
            $.ajax({
                type: "POST",
                url: "{{ route('unit.gettingkatbyunit') }}",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    kode_unit: kode_unit,
                    selected: selected
                },
                success: function(respond) {
                    $(document).find("#tingkat").html(respond);
                }
            });

        }
        $(document).on('change', '#kode_unit_search', function() {
            const kode_unit = $(this).val();
            getTingkatByUnit(kode_unit);
        });

        if ("{{ Request('kode_unit') }}") {
            getTingkatByUnit("{{ Request('kode_unit') }}");
        }

        // Bulk Naik Kelas Logic
        $("#checkAll").click(function() {
            $(".checkItem").prop('checked', $(this).prop('checked'));
        });

        $("#btnBulkNaikKelas").click(function() {
            const checkedCount = $(".checkItem:checked").length;
            if (checkedCount === 0) {
                window.showWarningAlert('Silakan pilih siswa terlebih dahulu!', 'Perhatian');
                return false;
            }

            window.showDeleteConfirm({
                title: 'Konfirmasi Naik Kelas Massal',
                message: `Apakah Anda yakin ingin menaikkan ${checkedCount} siswa yang dipilih?`,
                itemName: `${checkedCount} Siswa Terpilih`,
                warningNote: 'Status tingkat dan tagihan baru akan diproses.',
                confirmText: 'Ya, Proses!',
                variant: 'primary',
                onConfirm: () => {
                    $("#formBulkNaikKelas").submit();
                }
            });
        });

        // Handle click Ubah Biaya
        $(document).on('click', '.btnEditBiaya', function(e) {
            e.preventDefault();
            const no_pendaftaran = $(this).attr('no_pendaftaran');
            const kode_biaya = $(this).attr('kode_biaya');
            $("#modaleditbiaya").modal("show");
            $("#modaleditbiaya").find("#loadeditbiaya").html(loading);
            $("#modaleditbiaya").find(".modal-title").text("Ubah Konfigurasi Biaya");
            $("#loadeditbiaya").load(`/pembayaranpendidikan/${no_pendaftaran}/${kode_biaya}/editbiaya`);
        });

        // Handle submit Form Ubah Biaya
        $(document).on('submit', '#formEditBiaya', function(e) {
            e.preventDefault();
            const data = $(this).serialize();
            $(this).find('button[type="submit"]').prop('disabled', true);
            $(this).find('button[type="submit"]').html(
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Loading...'
            );

            $.ajax({
                url: "{{ route('pembayaranpendidikan.updatebiaya') }}",
                type: "POST",
                data: data,
                cache: false,
                success: function(response) {
                    window.showSuccessAlert(response.message, 'Berhasil!');
                    $("#modaleditbiaya").modal("hide");
                    getbiaya(response.no_pendaftaran);
                    getrencanaspp(response.no_pendaftaran);
                    gethistoribayar(response.no_pendaftaran);
                },
                error: function(xhr) {
                    window.showErrorAlert(xhr.responseJSON ? xhr.responseJSON.message : 'Gagal memperbarui biaya.', 'Gagal!');
                    $(document).find('#formEditBiaya').find('button[type="submit"]').prop('disabled', false).html('Simpan Perubahan');
                }
            });
        });
    });
</script>
@endpush
