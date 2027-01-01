@extends('layouts.app')
@section('titlepage', 'Data Pembiayaan Koperasi')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-cash-banknote text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Pembiayaan Koperasi</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen akad pembiayaan, monitoring angsuran, serta histori cicilan anggota
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
            <nav class="flex items-center text-[11px] text-slate-400 font-medium">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-700 transition flex items-center gap-1">
                    <i class="ti ti-home text-xs"></i>
                    <span>Dashboard</span>
                </a>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="text-slate-500 flex items-center gap-1">
                    <i class="ti ti-building-bank text-xs"></i>
                    <span>Koperasi</span>
                </span>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="font-bold text-slate-700">Pembiayaan</span>
            </nav>

            <div>
                @can('pembiayaan.create')
                    <button type="button"
                            id="btncreatePembiayaan"
                            style="background-color: {{ $themeColor1 }};"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs hover:opacity-90 transition active:scale-95 cursor-pointer">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Input Pembiayaan Baru</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('pembiayaan.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full">
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                <input type="text"
                       name="nama_anggota"
                       value="{{ Request('nama_anggota') }}"
                       placeholder="Cari Nama Anggota, No. Akad, atau No. Anggota..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
            </div>

            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                        style="background-color: {{ $themeColor1 }};"
                        class="w-full sm:w-auto h-[38px] px-4 text-white font-semibold text-xs rounded-lg shadow-2xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer hover:opacity-90 active:scale-95 whitespace-nowrap">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('nama_anggota'))
                    <a href="{{ route('pembiayaan.index') }}"
                       class="h-[38px] w-[38px] bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-semibold text-xs transition inline-flex items-center justify-center shrink-0 shadow-2xs cursor-pointer"
                       title="Reset Pencarian">
                        <i class="ti ti-refresh text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- ================= 3. DATA TABLE CARD ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">

        <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
             style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                    <i class="ti ti-cash-banknote"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Akad Pembiayaan Anggota</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                    {{ $pembiayaan->total() }} data
                </span>
            </div>
            <div class="text-[11px] text-white/80 font-medium">
                Pilih akad untuk melihat jadwal cicilan dan input angsuran
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                       style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-12 text-center text-white/85">No</th>
                        <th class="py-2 px-3 text-white/85">No. Akad</th>
                        <th class="py-2 px-3 text-white/85">Tanggal</th>
                        <th class="py-2 px-3 text-white/85">No. Anggota</th>
                        <th class="py-2 px-3 text-white/85">Nama Anggota</th>
                        <th class="py-2 px-3 text-white/85">Jenis Pembiayaan</th>
                        <th class="py-2 px-3 text-right text-white/85">Pokok (Rp)</th>
                        <th class="py-2 px-3 text-right text-white/85">Total Tagihan (Rp)</th>
                        <th class="py-2 px-3 text-right text-white/85">Bayar (Rp)</th>
                        <th class="py-2 px-3 text-right text-white/85">Sisa (Rp)</th>
                        <th class="py-2 px-3 text-center text-white/85">Status</th>
                        <th class="py-2 px-3 text-center w-24 text-white/85">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                    @forelse ($pembiayaan as $d)
                        @php
                            $jumlah_pembiayaan = $d->jumlah + $d->jumlah * ($d->persentase / 100);
                            $total_bayar = $d->total_bayar ?: 0;
                            $sisa_tagihan = $jumlah_pembiayaan - $total_bayar;
                            $isLunas = ($total_bayar >= $jumlah_pembiayaan);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-1.5 px-3 text-center text-slate-400 font-semibold text-[11px] tabular-nums">
                                {{ $loop->iteration + $pembiayaan->firstItem() - 1 }}
                            </td>

                            <td class="py-1.5 px-3 font-bold text-slate-800 tabular-nums">
                                {{ $d->no_akad }}
                            </td>

                            <td class="py-1.5 px-3 text-slate-600 tabular-nums">
                                {{ DateToIndo($d->tanggal) }}
                            </td>

                            <td class="py-1.5 px-3 text-slate-600 tabular-nums">
                                {{ $d->no_anggota }}
                            </td>

                            <td class="py-1.5 px-3 font-semibold text-slate-800">
                                {{ $d->nama_lengkap }}
                            </td>

                            <td class="py-1.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                    {{ $d->jenis_pembiayaan }}
                                </span>
                            </td>

                            <td class="py-1.5 px-3 text-right font-bold text-slate-800 tabular-nums">
                                {{ formatRupiah($d->jumlah) }}
                            </td>

                            <td class="py-1.5 px-3 text-right font-bold tabular-nums" style="color: {{ $themeColor1 }};">
                                {{ formatRupiah($jumlah_pembiayaan) }}
                            </td>

                            <td class="py-1.5 px-3 text-right font-semibold text-slate-700 tabular-nums">
                                {{ $total_bayar > 0 ? formatRupiah($total_bayar) : '-' }}
                            </td>

                            <td class="py-1.5 px-3 text-right font-bold {{ $sisa_tagihan > 0 ? 'text-rose-600' : 'text-slate-400' }} tabular-nums">
                                {{ formatRupiah($sisa_tagihan) }}
                            </td>

                            <td class="py-1.5 px-3 text-center">
                                @if ($isLunas)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Belum Lunas
                                    </span>
                                @endif
                            </td>

                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('tabungan.index')
                                        <a href="{{ route('pembiayaan.show', Crypt::encrypt($d->no_akad)) }}"
                                           class="w-[26px] h-[26px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                           title="Detail Pembiayaan & Angsuran">
                                            <i class="ti ti-book-2 text-xs"></i>
                                        </a>
                                    @endcan

                                    @can('tabungan.delete')
                                        @if ($d->jmlbayar == 0)
                                            <form method="POST" class="inline-flex m-0 p-0 deleteform"
                                                  action="{{ route('pembiayaan.delete', Crypt::encrypt($d->no_akad)) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="delete-confirm w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                        data-nama="{{ $d->nama_lengkap }}"
                                                        data-akad="{{ $d->no_akad }}"
                                                        title="Hapus Akad Pembiayaan">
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
                            <td colspan="12" class="py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-lg">
                                        <i class="ti ti-history-off"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">Data pembiayaan tidak ditemukan</span>
                                    <span class="text-[11px] text-slate-400">Silakan sesuaikan kata kunci pencarian atau input akad baru</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pembiayaan->hasPages() || $pembiayaan->total() > 0)
            <div class="px-4 py-2.5 bg-slate-50/60 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-500">
                <div class="font-medium tabular-nums">
                    Menampilkan <strong class="text-slate-800">{{ $pembiayaan->firstItem() ?? 0 }}</strong> - <strong class="text-slate-800">{{ $pembiayaan->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ $pembiayaan->total() }}</strong> akad
                </div>
                <div>
                    {{ $pembiayaan->links('vendor.pagination.custom-tailwind') }}
                </div>
            </div>
        @endif

    </div>

</div>

<!-- Modals -->
<x-modal-form id="mdlPembiayaan" size="modal-xl" show="loadmodalPembiayaan" title="" icon="ti ti-cash-banknote" />

<!-- Modal Cari Anggota (DataTables) -->
<div class="modal fade" id="mdlAnggota" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-xl border border-slate-200/80 shadow-2xl bg-white overflow-hidden">
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center font-bold text-base shrink-0 shadow-2xs"
                         style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-users"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-0 truncate">Pilih Anggota Koperasi</h4>
                        <p class="text-[11px] text-slate-500 mb-0">Pilih anggota untuk pengajuan akad pembiayaan</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>
            <div class="modal-body p-5 bg-white">
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left text-xs border-collapse display" id="tabelanggota" style="width: 100% !important;">
                        <thead class="text-white font-bold uppercase text-[10px] tracking-wider"
                               style="background-color: {{ $themeColor1 }};">
                            <tr>
                                <th class="py-2 px-3">No. Anggota</th>
                                <th class="py-2 px-3">NIK</th>
                                <th class="py-2 px-3">Nama Lengkap</th>
                                <th class="py-2 px-3">No. HP</th>
                                <th class="py-2 px-3 text-center w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs bg-white"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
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

        $("#btncreatePembiayaan").click(function(e) {
            e.preventDefault();
            $('#mdlPembiayaan').modal("show");
            $("#mdlPembiayaan").find(".modal-title").text("Input Data Pembiayaan Baru");
            $("#loadmodalPembiayaan").html(loading);
            $("#loadmodalPembiayaan").load("{{ route('pembiayaan.create') }}");
        });

        $(document).on('click', '#no_anggota_search', function(e) {
            e.preventDefault();
            $('#mdlAnggota').modal("show");
        });

        const tableAnggota = $('#tabelanggota').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('pembiayaan.index') }}",
            columns: [
                { data: 'no_anggota', name: 'no_anggota', className: 'font-bold text-slate-800 tabular-nums' },
                { data: 'nik', name: 'nik', className: 'text-slate-600 tabular-nums' },
                { data: 'nama_lengkap', name: 'nama_lengkap', className: 'font-semibold text-slate-800' },
                { data: 'no_hp', name: 'no_hp', className: 'text-slate-600 tabular-nums' },
                {
                    data: 'action',
                    name: 'action',
                    className: 'text-center',
                    render: function(data, type, row) {
                        return `<a href="javascript:void(0)" style="background-color: {{ $themeColor1 }};" class="px-2.5 py-1 hover:opacity-90 text-white font-bold rounded-lg text-[11px] transition inline-flex items-center gap-1 pilihAnggota cursor-pointer shadow-2xs" no_anggota="${row.no_anggota}"><i class="ti ti-check text-xs"></i> Pilih</a>`;
                    }
                }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari Anggota...",
                lengthMenu: "Tampil _MENU_ data",
                info: "Menampilkan _START_ s/d _END_ dari _TOTAL_ anggota",
                paginate: {
                    first: "«",
                    last: "»",
                    next: "›",
                    previous: "‹"
                }
            }
        });

        $('#mdlAnggota').on('shown.bs.modal', function() {
            if ($.fn.DataTable.isDataTable('#tabelanggota')) {
                tableAnggota.columns.adjust().draw();
            }
        });

        function getRegency(id_province, id_regency = "", callback = null) {
            const form = $(document).find("#formPembiayaan");
            if (!id_province) {
                form.find("#id_regency").html('<option value="">-- Pilih Kabupaten / Kota --</option>');
                form.find("#id_district").html('<option value="">-- Pilih Kecamatan --</option>');
                form.find("#id_village").html('<option value="">-- Pilih Desa / Kelurahan --</option>');
                if (callback) callback();
                return;
            }
            $.ajax({
                type: 'POST',
                url: '/regency/getregencybyprovince',
                data: { _token: "{{ csrf_token() }}", id_province: id_province, id_regency: id_regency },
                cache: false,
                success: function(respond) {
                    form.find("#id_regency").html(respond);
                    if (callback) callback();
                }
            });
        }

        function getDistrict(id_regency, id_district = "", callback = null) {
            const form = $(document).find("#formPembiayaan");
            if (!id_regency) {
                form.find("#id_district").html('<option value="">-- Pilih Kecamatan --</option>');
                form.find("#id_village").html('<option value="">-- Pilih Desa / Kelurahan --</option>');
                if (callback) callback();
                return;
            }
            $.ajax({
                type: 'POST',
                url: '/district/getdistrictbyregency',
                data: { _token: "{{ csrf_token() }}", id_regency: id_regency, id_district: id_district },
                cache: false,
                success: function(respond) {
                    form.find("#id_district").html(respond);
                    if (callback) callback();
                }
            });
        }

        function getVillage(id_district, id_village = "", callback = null) {
            const form = $(document).find("#formPembiayaan");
            if (!id_district) {
                form.find("#id_village").html('<option value="">-- Pilih Desa / Kelurahan --</option>');
                if (callback) callback();
                return;
            }
            $.ajax({
                type: 'POST',
                url: '/village/getvillagebydistrict',
                data: { _token: "{{ csrf_token() }}", id_district: id_district, id_village: id_village },
                cache: false,
                success: function(respond) {
                    form.find("#id_village").html(respond);
                    if (callback) callback();
                }
            });
        }

        function getAnggota(no_anggota) {
            $.ajax({
                url: `/anggota/${no_anggota}/getanggota`,
                type: "GET",
                cache: false,
                success: function(response) {
                    if (!response) {
                        Swal.fire('Error', 'Data anggota tidak ditemukan', 'error');
                        return;
                    }
                    const form = $(document).find("#formPembiayaan");
                    form.find("#no_anggota").val(response.no_anggota).trigger('input');
                    form.find("#nik").val(response.nik).trigger('input');
                    form.find("#nama_lengkap").val(response.nama_lengkap).trigger('input');
                    form.find("#no_hp").val(response.no_hp).trigger('input');
                    form.find("#tempat_lahir").val(response.tempat_lahir).trigger('input');
                    form.find("#tanggal_lahir").val(response.tanggal_lahir).trigger('change');
                    form.find("#jenis_kelamin").val(response.jenis_kelamin).trigger('change');
                    form.find("#pendidikan_terakhir").val(response.pendidikan_terakhir).trigger('change');
                    form.find("#status_pernikahan").val(response.status_pernikahan).trigger('change');
                    form.find("#jml_tanggungan").val(response.jml_tanggungan || 0);
                    form.find("#nama_pasangan").val(response.nama_pasangan || '');
                    form.find("#pekerjaan_pasangan").val(response.pekerjaan_pasangan || '');
                    form.find("#nama_ibu").val(response.nama_ibu || '');
                    form.find("#nama_saudara").val(response.nama_saudara || '');
                    form.find("#alamat").val(response.alamat || '').trigger('input');
                    form.find("#kode_pos").val(response.kode_pos || '').trigger('input');
                    form.find("#status_tinggal").val(response.status_tinggal || '').trigger('change');

                    form.find("#id_province").val(response.id_province);
                    getRegency(response.id_province, response.id_regency, function() {
                        getDistrict(response.id_regency, response.id_district, function() {
                            getVillage(response.id_district, response.id_village);
                        });
                    });

                    $("#mdlAnggota").modal("hide");
                },
                error: function(xhr) {
                    Swal.fire('Error', 'Gagal memuat data anggota: ' + (xhr.responseJSON?.message || xhr.statusText), 'error');
                }
            });
        }

        $(document).on('change', '#formPembiayaan #id_province', function() {
            const val = $(this).val();
            getRegency(val, "", function() {
                const form = $(document).find("#formPembiayaan");
                form.find("#id_district").html('<option value="">-- Pilih Kecamatan --</option>');
                form.find("#id_village").html('<option value="">-- Pilih Desa / Kelurahan --</option>');
            });
        });

        $(document).on('change', '#formPembiayaan #id_regency', function() {
            const val = $(this).val();
            getDistrict(val, "", function() {
                const form = $(document).find("#formPembiayaan");
                form.find("#id_village").html('<option value="">-- Pilih Desa / Kelurahan --</option>');
            });
        });

        $(document).on('change', '#formPembiayaan #id_district', function() {
            const val = $(this).val();
            getVillage(val, "");
        });

        $('#tabelanggota tbody').on('click', '.pilihAnggota', function(e) {
            e.preventDefault();
            let no_anggota = $(this).attr('no_anggota');
            getAnggota(no_anggota);
        });

        // Delete Confirm (V2)
        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'anggota ini';
            const akad = $(this).data('akad') || '';

            window.showDeleteConfirm({
                title: 'Hapus Akad Pembiayaan?',
                message: 'Apakah Anda yakin ingin menghapus akad pembiayaan berikut?',
                itemName: nama,
                itemSub: akad ? `No. Akad: ${akad}` : '',
                warningNote: 'Data akad pembiayaan akan dihapus secara permanen.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
