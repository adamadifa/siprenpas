@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp
<div class="relative overflow-hidden rounded-xl p-3 mb-2.5 text-white shadow-sm" style="background-color: {{ $themeColor1 }};">
    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3">
        {{-- Student Avatar --}}
        <div class="relative shrink-0">
            <img src="{{ asset('assets/img/avatars/No_Image_Available.jpg') }}"
                alt="{{ $pendaftaran->nama_lengkap }}"
                class="w-14 h-14 rounded-xl object-cover shadow-sm border-2 border-white/80">
            <span class="absolute -bottom-1 -right-1 w-4.5 h-4.5 rounded-full bg-emerald-400 border-2 border-white flex items-center justify-center text-emerald-950 text-[9px] font-black" title="Siswa Aktif">
                <i class="ti ti-check"></i>
            </span>
        </div>

        {{-- Student Info --}}
        <div class="flex-1 text-center sm:text-left min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="min-w-0">
                    <h3 class="text-sm sm:text-base font-extrabold text-white tracking-tight uppercase truncate">{{ $pendaftaran->nama_lengkap }}</h3>
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mt-1">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-mono font-bold bg-white/15 text-white">
                            <i class="ti ti-barcode text-xs"></i> {{ $pendaftaran->no_pendaftaran }}
                        </span>
                        <span class="text-[11px] text-white/80">
                            NISN: <strong class="text-white font-mono">{{ $pendaftaran->nisn ?: '-' }}</strong>
                        </span>
                        @if(!empty($pendaftaran->nis))
                            <span class="text-white/40">&bull;</span>
                            <span class="text-[11px] text-white/80">
                                NIS: <strong class="text-white font-mono">{{ $pendaftaran->nis }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="shrink-0">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white/15 text-[11px] font-bold text-white">
                        <i class="ti ti-school text-xs"></i>
                        <span>TA: {{ $pendaftaran->tahun_ajaran }}</span>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mt-2 pt-2 border-t border-white/15 text-[11px]">
                <div class="flex items-center gap-2 text-white/85">
                    <div class="w-6 h-6 rounded-md bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-gender-femme text-xs text-white"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-white/65 block leading-tight">Jenis Kelamin</span>
                        <span class="font-bold text-white">{{ $pendaftaran->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-white/85">
                    <div class="w-6 h-6 rounded-md bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-calendar-event text-xs text-white"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] text-white/65 block leading-tight">Tempat, Tgl Lahir</span>
                        <span class="font-bold text-white truncate block max-w-[180px]" title="{{ textCamelCase($pendaftaran->tempat_lahir) }}, {{ DateToIndo($pendaftaran->tanggal_lahir) }}">
                            {{ textCamelCase($pendaftaran->tempat_lahir) }}, {{ DateToIndo($pendaftaran->tanggal_lahir) }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-white/85">
                    <div class="w-6 h-6 rounded-md bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-building-community text-xs text-white"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-white/65 block leading-tight">Jenjang / Unit</span>
                        <span class="font-bold text-white uppercase">{{ $pendaftaran->nama_unit }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-pembayaran-tabs .tab-btn {
        border: none !important;
        border-radius: 7px !important;
        padding: 5px 11px !important;
        font-weight: 700 !important;
        font-size: 0.72rem !important;
        color: #64748b !important;
        background: transparent !important;
        transition: all 0.15s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        cursor: pointer !important;
    }
    .custom-pembayaran-tabs .tab-btn:hover {
        color: {{ $themeColor1 }} !important;
        background-color: #f1f5f9 !important;
    }
    .custom-pembayaran-tabs .tab-btn.active {
        color: #ffffff !important;
        background-color: {{ $themeColor1 }} !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.08) !important;
    }
    .custom-tab-content > .tab-pane { display: none !important; }
    .custom-tab-content > .tab-pane.active { display: block !important; }
</style>

<div class="nav-pembayaran-container">
    <div class="custom-pembayaran-tabs bg-slate-100 p-1 rounded-xl inline-flex flex-wrap gap-1 mb-2 border border-slate-200/80" role="tablist">
        <button type="button" class="tab-btn active cursor-pointer" data-target="#tab-detail-biaya" role="tab" aria-selected="true">
            <i class="ti ti-report-money text-xs"></i>
            <span>Detail Biaya</span>
        </button>
        <button type="button" class="tab-btn cursor-pointer" data-target="#tab-rencana-spp" role="tab" aria-selected="false">
            <i class="ti ti-wallet text-xs"></i>
            <span>Rencana SPP</span>
        </button>
        <button type="button" class="tab-btn cursor-pointer" data-target="#tab-riwayat-pembayaran" role="tab" aria-selected="false">
            <i class="ti ti-history text-xs"></i>
            <span>Riwayat Pembayaran</span>
        </button>
    </div>

    <!-- Tab Contents -->
    <div class="custom-tab-content">
        <!-- ================= 1. DETAIL BIAYA TAB ================= -->
        <div class="tab-pane active" id="tab-detail-biaya" role="tabpanel">
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-1.5">
                        <i class="ti ti-list text-sm"></i>
                        <h6 class="text-xs font-extrabold text-white tracking-tight m-0">Rincian Komponen Biaya Pendidikan</h6>
                    </div>
                    <span class="text-[10px] font-medium text-white/80">
                        Tagihan &amp; Potongan
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[11px] border-collapse">
                        <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                            <tr>
                                <th class="py-1.5 px-2.5 text-emerald-100">Kode</th>
                                <th class="py-1.5 px-2.5 text-emerald-100">Jenis Biaya</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Jumlah</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Potongan</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Total Biaya</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Mutasi</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Bayar</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Sisa Tagihan</th>
                            </tr>
                        </thead>
                        <tbody class="tabelbiaya divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= 2. SPP TAB ================= -->
        <div class="tab-pane" id="tab-rencana-spp" role="tabpanel">
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-1.5">
                        <i class="ti ti-calendar-stats text-sm"></i>
                        <h6 class="text-xs font-extrabold text-white tracking-tight m-0">Jadwal &amp; Rencana Tagihan SPP Bulanan</h6>
                    </div>
                    @can('rencanaspp.create')
                        <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold rounded-md text-[11px] shadow-xs transition active:scale-95 cursor-pointer" id="buatrencanaspp"
                            no_pendaftaran="{{ Crypt::encrypt($pendaftaran->no_pendaftaran) }}">
                            <i class="ti ti-plus text-xs"></i>
                            <span>Buat Rencana SPP</span>
                        </button>
                    @endcan
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[11px] border-collapse">
                        <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                            <tr>
                                <th class="py-1.5 px-2.5 text-emerald-100">Bulan / Tahun</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Tagihan</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Bayar</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Sisa Tagihan</th>
                                <th class="py-1.5 px-2.5 text-center text-emerald-100">Jatuh Tempo</th>
                            </tr>
                        </thead>
                        <tbody id="tabelrencanaspp" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= 3. RIWAYAT PEMBAYARAN TAB ================= -->
        <div class="tab-pane" id="tab-riwayat-pembayaran" role="tabpanel">
            <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
                <div class="px-3.5 py-2 flex items-center justify-between text-white" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-1.5">
                        <i class="ti ti-history text-sm"></i>
                        <h6 class="text-xs font-extrabold text-white tracking-tight m-0">Log Riwayat Transaksi Pembayaran</h6>
                    </div>
                    @can('pembayaranpdd.create')
                        <a href="#" class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold rounded-md text-[11px] shadow-xs transition active:scale-95 cursor-pointer" id="btnBayar"
                            no_pendaftaran="{{ Crypt::encrypt($pendaftaran->no_pendaftaran) }}">
                            <i class="ti ti-plus text-xs"></i>
                            <span>Input Pembayaran Baru</span>
                        </a>
                    @endcan
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[11px] border-collapse">
                        <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-t border-white/15" style="background-color: {{ $themeColor1 }};">
                            <tr>
                                <th class="py-1.5 px-2.5 text-emerald-100">No. Bukti</th>
                                <th class="py-1.5 px-2.5 text-emerald-100">Tanggal</th>
                                <th class="py-1.5 px-2.5 text-end text-emerald-100">Jumlah Bayar</th>
                                <th class="py-1.5 px-2.5 text-emerald-100">Keterangan</th>
                                <th class="py-1.5 px-2.5 text-emerald-100">Petugas Kasir</th>
                                <th class="py-1.5 px-2.5 text-center text-emerald-100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelhistoribayar" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Proses Keluar -->
<div class="modal fade" id="modalProsesKeluar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border border-slate-200/90 shadow-2xl rounded-2xl bg-white overflow-hidden">
            <!-- Modal Header (Clean White / Rose Icon) -->
            <div class="px-6 py-4 bg-white border-b border-slate-200/90 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center text-base shrink-0 font-bold">
                        <i class="ti ti-user-x"></i>
                    </div>
                    <h5 class="modal-title text-base font-bold text-slate-900 tracking-tight truncate mb-0">Proses Siswa Keluar</h5>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>

            <form action="{{ route('pembayaranpendidikan.proseskeluar', Crypt::encrypt($pendaftaran->no_pendaftaran)) }}" method="POST" autocomplete="off">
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
                            <input type="date" name="tanggal_keluar" value="{{ date('Y-m-d') }}" required
                                class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:border-rose-500 transition-colors">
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

<script>
    $(function() {
        $('#btnProsesKeluar').click(function(e) {
            e.preventDefault();
            $('#modalProsesKeluar').modal('show');
        });

        // Tab Switching Handler
        $(document).off('click', '.custom-pembayaran-tabs .tab-btn').on('click', '.custom-pembayaran-tabs .tab-btn', function(e) {
            e.preventDefault();
            var target = $(this).attr('data-target');
            if (!target) return;

            // Toggle active state on tab buttons
            $(this).closest('.custom-pembayaran-tabs').find('.tab-btn').removeClass('active').attr('aria-selected', 'false');
            $(this).addClass('active').attr('aria-selected', 'true');

            // Switch active tab pane
            var container = $(this).closest('.nav-pembayaran-container');
            container.find('.custom-tab-content > .tab-pane').removeClass('active').css('display', 'none');
            container.find('.custom-tab-content > ' + target).addClass('active').css('display', 'block');
        });
    });
</script>
