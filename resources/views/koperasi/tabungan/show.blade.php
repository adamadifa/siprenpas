@extends('layouts.app')
@section('titlepage', 'Buku Tabungan Anggota')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-wallet text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Buku Tabungan Anggota</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Informasi saldo rekening tabungan, mutasi setoran & penarikan, serta histori transaksi nasabah
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-[11px] text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-xs"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <a href="{{ route('tabungan.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-wallet text-xs"></i>
                    <span>Tabungan</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="font-bold text-slate-700">Detail Tabungan</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('tabungan.index') }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-arrow-left text-sm"></i>
                    <span>Kembali</span>
                </a>
                <a href="{{ route('anggota.show', Crypt::encrypt($anggota->no_anggota)) }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs border border-slate-200 shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-user text-sm"></i>
                    <span>Profil Anggota</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= 2. MEMBER HERO CARD ================= -->
    <div class="rounded-xl p-4 text-white shadow-xs" style="background-color: {{ $themeColor1 }};">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="relative shrink-0">
                    @if ($anggota->foto && Storage::disk('public')->exists('/anggota/' . $anggota->foto))
                        <img src="{{ getfotoKaryawan($anggota->foto) }}" alt="{{ $anggota->nama_lengkap }}"
                             class="w-12 h-12 rounded-xl object-cover shadow-xs border-2 border-white/80">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-white text-slate-900 flex items-center justify-center font-black text-lg border-2 border-white/80 shadow-xs">
                            {{ mb_strtoupper(mb_substr($anggota->nama_lengkap, 0, 1)) }}
                        </div>
                    @endif
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-400 border-2 border-white flex items-center justify-center text-emerald-950 text-[8px] font-black">
                        <i class="ti ti-check"></i>
                    </span>
                </div>

                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ route('anggota.show', Crypt::encrypt($anggota->no_anggota)) }}"
                           class="text-base font-black text-white uppercase tracking-tight hover:underline truncate">
                            {{ $anggota->nama_lengkap }}
                        </a>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-white/15 text-white border border-white/25 tabular-nums">
                            {{ $anggota->no_anggota }}
                        </span>
                    </div>

                    <div class="flex items-center gap-x-3 gap-y-1 flex-wrap text-[11px] text-white/80 mt-1">
                        <span class="inline-flex items-center gap-1"><i class="ti ti-id text-xs text-white/65"></i> NIK: <strong class="text-white tabular-nums">{{ $anggota->nik ?: '-' }}</strong></span>
                        @if ($anggota->no_hp)
                            <span class="text-white/40">&bull;</span>
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $anggota->no_hp)) }}"
                               target="_blank"
                               class="hover:text-white inline-flex items-center gap-1">
                                <i class="ti ti-brand-whatsapp text-xs"></i>
                                <span class="tabular-nums">{{ $anggota->no_hp }}</span>
                            </a>
                        @endif
                        @if ($anggota->regency_name || $anggota->alamat)
                            <span class="text-white/40">&bull;</span>
                            <span class="inline-flex items-center gap-1 truncate max-w-[260px]"><i class="ti ti-map-pin text-xs text-white/65"></i> {{ $anggota->regency_name ?: $anggota->alamat }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Quick Transaction Actions -->
            <div class="flex items-center gap-2 shrink-0">
                <button type="button"
                        id="createSetoran"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-plus text-sm"></i>
                    <span>Setoran</span>
                </button>
                <button type="button"
                        id="createPenarikan"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 bg-white/15 hover:bg-white/25 text-white font-bold rounded-lg text-xs border border-white/25 transition active:scale-95 cursor-pointer">
                    <i class="ti ti-minus text-sm"></i>
                    <span>Penarikan</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= 3. ATM DEBIT CARDS (TABUNGAN ACCOUNTS) ================= -->
    <div class="space-y-2.5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md text-white flex items-center justify-center text-xs"
                     style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-credit-card"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-800">Kartu Rekening Tabungan</h3>
            </div>
            <div class="px-3 py-1 rounded-lg bg-white border border-slate-200 text-xs font-semibold text-slate-600 flex items-center gap-2 self-start sm:self-auto shadow-2xs tabular-nums">
                <span>Saldo Rekening Terpilih:</span>
                <span class="font-extrabold text-sm" style="color: {{ $themeColor1 }};">Rp {{ formatRupiah($tabungan->saldo ?? 0) }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
            @forelse ($all_tabungan as $l)
                @php
                    $isActive = ($l->no_rekening == $tabungan->no_rekening);
                @endphp
                @if ($isActive)
                    <div class="rounded-xl p-3.5 text-white shadow-xs relative overflow-hidden flex flex-col justify-between gap-2.5 select-none border border-black/10"
                         style="background-color: {{ $themeColor1 }};">
                        <div class="absolute -right-5 -bottom-5 w-20 h-20 rounded-full border border-white/10 pointer-events-none"></div>

                        <!-- Top Row -->
                        <div class="flex items-center justify-between gap-2 relative z-10">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <div class="w-6 h-6 rounded-md bg-white/15 flex items-center justify-center border border-white/25 text-white shrink-0">
                                    <i class="ti ti-building-bank text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[11px] font-bold text-white truncate block leading-tight" title="{{ $l->jenis_tabungan }}">{{ $l->jenis_tabungan }}</span>
                                    <span class="text-[9px] font-semibold text-white/70 tabular-nums block">{{ $l->no_rekening }}</span>
                                </div>
                            </div>
                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-extrabold bg-white text-slate-800 flex items-center gap-1 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Aktif
                            </span>
                        </div>

                        <!-- Balance + Chip -->
                        <div class="flex items-center justify-between gap-2 relative z-10">
                            <div>
                                <div class="text-[9px] uppercase font-bold tracking-wider text-white/70">Saldo Rekening</div>
                                <div class="text-base sm:text-lg font-extrabold text-white tracking-tight tabular-nums leading-tight mt-0.5">
                                    Rp {{ formatRupiah($l->saldo) }}
                                </div>
                            </div>
                            <div class="relative w-7 h-5 rounded bg-amber-300 border border-amber-200/80 overflow-hidden shrink-0 flex items-center justify-center">
                                <div class="w-full h-[1px] bg-amber-900/35 absolute top-1/2 -translate-y-1/2"></div>
                                <div class="h-full w-[1px] bg-amber-900/35 absolute left-[35%]"></div>
                                <div class="h-full w-[1px] bg-amber-900/35 absolute right-[35%]"></div>
                                <div class="w-2.5 h-2 rounded-[2px] border border-amber-900/35 bg-amber-200/60 z-10"></div>
                            </div>
                        </div>

                        <!-- Bottom Row -->
                        <div class="pt-2 border-t border-white/15 flex items-center justify-between gap-2 text-white/80 text-[10px] relative z-10">
                            <span class="font-semibold truncate uppercase">{{ $anggota->nama_lengkap }}</span>
                            <i class="ti ti-nfc text-xs text-white/75 shrink-0" title="NFC Contactless"></i>
                        </div>
                    </div>
                @else
                    <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 text-slate-800 shadow-2xs hover:border-slate-300 transition flex flex-col justify-between gap-2.5 select-none">
                        <!-- Top Row -->
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-600 flex items-center justify-center border border-slate-200 shrink-0">
                                    <i class="ti ti-building-bank text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[11px] font-bold text-slate-800 truncate block leading-tight" title="{{ $l->jenis_tabungan }}">{{ $l->jenis_tabungan }}</span>
                                    <span class="text-[9px] font-semibold text-slate-400 tabular-nums block">{{ $l->no_rekening }}</span>
                                </div>
                            </div>
                            <a href="{{ route('tabungan.show', Crypt::encrypt($l->no_rekening)) }}"
                               class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition shrink-0">
                                Pilih &rarr;
                            </a>
                        </div>

                        <!-- Balance + Chip -->
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <div class="text-[9px] uppercase font-bold tracking-wider text-slate-400">Saldo Rekening</div>
                                <div class="text-base sm:text-lg font-extrabold text-slate-800 tracking-tight tabular-nums leading-tight mt-0.5">
                                    Rp {{ formatRupiah($l->saldo) }}
                                </div>
                            </div>
                            <div class="relative w-7 h-5 rounded bg-slate-200 border border-slate-300 overflow-hidden shrink-0 flex items-center justify-center">
                                <div class="w-full h-[1px] bg-slate-400/40 absolute top-1/2 -translate-y-1/2"></div>
                                <div class="h-full w-[1px] bg-slate-400/40 absolute left-[35%]"></div>
                                <div class="h-full w-[1px] bg-slate-400/40 absolute right-[35%]"></div>
                                <div class="w-2.5 h-2 rounded-[2px] border border-slate-400/40 bg-slate-100 z-10"></div>
                            </div>
                        </div>

                        <!-- Bottom Row -->
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2 text-slate-400 text-[10px]">
                            <span class="font-semibold truncate uppercase">{{ $anggota->nama_lengkap }}</span>
                            <i class="ti ti-nfc text-xs text-slate-300 shrink-0"></i>
                        </div>
                    </div>
                @endif
            @empty
                <div class="col-span-full p-8 bg-white border border-dashed border-slate-200 rounded-xl text-center text-slate-400 text-xs font-medium flex flex-col items-center justify-center gap-2">
                    <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center text-lg">
                        <i class="ti ti-credit-card-off"></i>
                    </div>
                    <span>Belum ada rekening tabungan yang tercatat untuk anggota ini.</span>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ================= 4. PERIOD FILTER TOOLBAR ================= -->
    <form action="{{ URL::current() }}" method="GET" class="w-full bg-white border border-slate-200/90 rounded-xl p-2 shadow-2xs">
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['dari' => ['Dari Tanggal', date('Y-m-d', strtotime('-60 days'))], 'sampai' => ['Sampai Tanggal', date('Y-m-d')]] as $key => [$label, $defaultDate])
                <div class="relative flex-1 min-w-[160px]">
                    <i class="ti ti-calendar text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                    <input type="text"
                           name="{{ $key }}"
                           aria-label="{{ $label }}"
                           value="{{ Request($key, $defaultDate) }}"
                           readonly
                           placeholder="{{ $label }}"
                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/60 border border-slate-200 rounded-lg tabular-nums focus:outline-hidden focus:border-slate-400 transition cursor-pointer">
                </div>
            @endforeach
            <button type="submit"
                    style="background-color: {{ $themeColor1 }};"
                    class="h-[36px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center gap-1.5 cursor-pointer active:scale-95">
                <i class="ti ti-search text-sm"></i>
                <span>Tampilkan</span>
            </button>
            @if(Request('dari') || Request('sampai'))
                <a href="{{ URL::current() }}"
                   class="h-[36px] px-3 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center"
                   title="Reset Rentang Tanggal">
                    <i class="ti ti-refresh text-sm"></i>
                </a>
            @endif
        </div>
    </form>

    <!-- ================= 5. MUTASI TABLE ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
            <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
                 style="background-color: {{ $themeColor1 }};">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                        <i class="ti ti-history"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Riwayat Mutasi Saldo Tabungan</h3>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                        {{ count($transaksitabungan) }} data
                    </span>
                </div>
                <div class="text-[11px] text-white/80 font-medium tabular-nums">
                    No. Rek: <strong class="text-white">{{ $tabungan->no_rekening }}</strong> ({{ $tabungan->jenis_tabungan }})
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                    <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                           style="background-color: {{ $themeColor1 }};">
                        <tr>
                            <th class="py-2 px-3 w-32 text-white/85">No. Transaksi</th>
                            <th class="py-2 px-3 w-28 text-white/85">Tanggal</th>
                            <th class="py-2 px-3 text-white/85">Keterangan / Berita</th>
                            <th class="py-2 px-3 text-white/85">Petugas</th>
                            <th class="py-2 px-3 text-right text-white/85">Setor (Rp)</th>
                            <th class="py-2 px-3 text-right text-white/85">Tarik (Rp)</th>
                            <th class="py-2 px-3 text-right text-white/85">Saldo Akhir (Rp)</th>
                            <th class="py-2 px-3 text-center w-24 text-white/85">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">

                        <!-- Saldo Awal Row -->
                        <tr class="bg-slate-50/90 font-bold text-slate-800">
                            <td colspan="6" class="py-2 px-3 text-[11px] uppercase tracking-wider text-slate-600">
                                Saldo Awal Periode
                            </td>
                            <td class="py-2 px-3 text-right font-extrabold text-slate-900 tabular-nums">
                                {{ formatRupiah($saldo_awal) }}
                            </td>
                            <td class="py-2 px-3"></td>
                        </tr>

                        @forelse ($transaksitabungan as $d)
                            @php
                                $setor = $d->jenis_transaksi == 'S' ? $d->jumlah : 0;
                                $tarik = $d->jenis_transaksi == 'T' ? $d->jumlah : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3">
                                    <span class="px-1.5 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200 tabular-nums">
                                        {{ $d->no_transaksi }}
                                    </span>
                                </td>

                                <td class="py-1.5 px-3 text-slate-600 tabular-nums">
                                    {{ DateToIndo($d->tanggal) }}
                                </td>

                                <td class="py-1.5 px-3 text-slate-800">
                                    {{ $d->berita }}
                                </td>

                                <td class="py-1.5 px-3 text-slate-500">
                                    {{ $d->name ?: '-' }}
                                </td>

                                <td class="py-1.5 px-3 text-right font-bold tabular-nums">
                                    @if($setor > 0)
                                        <span class="text-emerald-700">+{{ formatRupiah($setor) }}</span>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>

                                <td class="py-1.5 px-3 text-right font-bold tabular-nums">
                                    @if($tarik > 0)
                                        <span class="text-rose-600">-{{ formatRupiah($tarik) }}</span>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>

                                <td class="py-1.5 px-3 text-right font-bold text-slate-900 tabular-nums">
                                    Rp {{ formatRupiah($d->saldo) }}
                                </td>

                                <td class="py-1.5 px-3 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('simpanan.cetakkwitansi', Crypt::encrypt($d->no_transaksi)) }}"
                                           target="_blank"
                                           class="w-[26px] h-[26px] rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200/70 flex items-center justify-center transition active:scale-95"
                                           title="Cetak Kwitansi">
                                            <i class="ti ti-printer text-xs"></i>
                                        </a>

                                        <button type="button"
                                                class="btnShowberita w-[26px] h-[26px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                berita="{{ $d->berita }}"
                                                title="Detail Keterangan">
                                            <i class="ti ti-file-text text-xs"></i>
                                        </button>

                                        @can('tabungan.delete')
                                            @if ($lasttransaksi && $d->no_transaksi == $lasttransaksi->no_transaksi && $d->tanggal == date('Y-m-d'))
                                                <form method="POST" class="inline-flex m-0 p-0 deleteform"
                                                      action="{{ route('tabungan.delete', Crypt::encrypt($d->no_transaksi)) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            class="delete-confirm w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                            data-kode="{{ $d->no_transaksi }}"
                                                            title="Hapus Transaksi">
                                                        <i class="ti ti-trash text-xs"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-lg">
                                            <i class="ti ti-receipt-off"></i>
                                        </div>
                                        <span class="text-xs font-bold text-slate-700">Tidak ada riwayat mutasi transaksi</span>
                                        <span class="text-[11px] text-slate-400">Silakan pilih rentang tanggal lain atau input transaksi baru</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-2.5 bg-slate-50/60 border-t border-slate-100 flex items-center justify-between text-slate-500 text-[11px]">
                <span class="font-medium">* Mutasi yang ditampilkan adalah rekam jejak transaksi pada periode yang dipilih.</span>
            </div>
        </div>

</div>

<!-- Modals -->
<x-modal-form id="mdlBerita" size="" show="loadmodalberita" title="" icon="ti ti-file-text" />
<x-modal-form id="mdlSetoran" size="" show="loadmodalSetoran" title="" icon="ti ti-wallet" />
@endsection

@push('myscript')
<script>
    $(function() {
        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-8 h-8 border-2 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-semibold text-slate-600">Memuat Form...</div>
            </div>
        `;

        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: true
        });

        $(document).on('click', '.btnShowberita', function(e) {
            e.preventDefault();
            var berita = $(this).attr("berita");
            $("#mdlBerita").modal("show");
            $("#mdlBerita").find(".modal-title").text("Keterangan Transaksi");
            $("#loadmodalberita").html(`
                <div class="p-3.5 text-slate-800 text-xs leading-relaxed bg-slate-50 rounded-lg border border-slate-200/80">
                    <div class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider mb-1">Isi Berita / Catatan:</div>
                    <div class="font-medium text-slate-700">${berita || 'Tidak ada keterangan tambahan.'}</div>
                </div>
            `);
        });

        $(document).on('click', '#createSetoran', function(e) {
            e.preventDefault();
            let no_rekening = "{{ Crypt::encrypt($tabungan->no_rekening) }}";
            let jenis_transaksi = "S";
            $('#mdlSetoran').modal("show");
            $("#loadmodalSetoran").html(loading);
            $("#mdlSetoran").find(".modal-title").text("Pencatatan Setoran Tabungan");
            $("#loadmodalSetoran").load("/tabungan/" + no_rekening + "/" + jenis_transaksi + "/create");
        });

        $(document).on('click', '#createPenarikan', function(e) {
            e.preventDefault();
            let no_rekening = "{{ Crypt::encrypt($tabungan->no_rekening) }}";
            let jenis_transaksi = "T";
            $('#mdlSetoran').modal("show");
            $("#loadmodalSetoran").html(loading);
            $("#mdlSetoran").find(".modal-title").text("Pencatatan Penarikan Tabungan");
            $("#loadmodalSetoran").load("/tabungan/" + no_rekening + "/" + jenis_transaksi + "/create");
        });

        // Delete Confirm (V2)
        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const kode = $(this).data('kode') || '';

            window.showDeleteConfirm({
                title: 'Hapus Transaksi Tabungan?',
                message: 'Anda akan menghapus transaksi terakhir ini. Saldo tabungan akan otomatis disesuaikan.',
                itemName: kode ? `Transaksi ${kode}` : 'Transaksi Terakhir',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
