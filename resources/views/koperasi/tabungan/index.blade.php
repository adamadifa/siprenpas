@extends('layouts.app')
@section('titlepage', 'Data Tabungan Koperasi')

@section('content')
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="space-y-4">

    <!-- ================= 1. PAGE HEADER (NO CARD) WITH RIGHT BREADCRUMB ================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-0.5">
        <!-- Title & Subtitle -->
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-wallet text-xl" style="color: {{ $themeColor1 }};"></i>
                <span>Data Rekening Tabungan</span>
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen simpanan sukarela, rekening tabungan, mutasi saldo, serta registrasi kartu RFID anggota
            </p>
        </div>

        <!-- Right Side: Breadcrumb & Actions -->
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
                <span class="font-bold text-slate-700">Tabungan</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('tabungan.create')
                    <button type="button"
                            id="btncreateRekening"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 text-white font-semibold rounded-lg text-xs shadow-xs transition-all duration-150 hover:opacity-90 active:scale-95 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Buka Rekening Baru</span>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    <!-- ================= 2. FILTER & SEARCH TOOLBAR ================= -->
    <form action="{{ route('tabungan.index') }}" method="GET" class="w-full">
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full">
            <!-- Search Input -->
            <div class="flex-1 min-w-0 w-full relative">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ Request('nama_lengkap') }}"
                       placeholder="Cari Nama Anggota, No. Rekening, atau No. Anggota..."
                       class="w-full h-[38px] pl-9 pr-3 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition">
            </div>

            <!-- Select Jenis Tabungan -->
            <div class="w-full sm:w-64 relative">
                <i class="ti ti-wallet absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none z-20"></i>
                <select name="kode_tabungan"
                        id="kode_tabungan"
                        class="select2Kodetabungan w-full h-[38px] pl-9 pr-8 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 font-medium shadow-2xs focus:outline-hidden transition">
                    <option value="">Semua Jenis Tabungan</option>
                    @foreach ($jenis_tabungan as $item)
                        <option {{ Request('kode_tabungan') == $item->kode_tabungan ? 'selected' : '' }}
                            value="{{ $item->kode_tabungan }}">{{ $item->kode_tabungan }} - {{ $item->jenis_tabungan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                <button type="submit"
                        class="w-full sm:w-auto h-[38px] px-4 text-white font-semibold text-xs rounded-lg shadow-2xs transition inline-flex items-center justify-center gap-1.5 cursor-pointer hover:opacity-90 active:scale-95 whitespace-nowrap"
                        style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-search text-sm"></i>
                    <span>Cari</span>
                </button>
                @if(Request('nama_lengkap') || Request('kode_tabungan'))
                    <a href="{{ route('tabungan.index') }}"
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

        <!-- Card Header -->
        <div class="px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white"
             style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-white/15 text-white flex items-center justify-center text-xs border border-white/20">
                    <i class="ti ti-wallet"></i>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white tracking-tight">Daftar Rekening Tabungan Anggota</h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white border border-white/25 tabular-nums">
                    {{ $tabungan->total() }} data
                </span>
            </div>
            <div class="text-[11px] text-white/80 font-medium">
                Kelola mutasi transaksi dan integrasi kartu RFID
            </div>
        </div>

        <!-- Responsive Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                <thead class="text-white font-bold uppercase tracking-wider text-[10px] border-b border-black/15"
                       style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2 px-3 w-12 text-center text-white/85">No</th>
                        <th class="py-2 px-3 text-white/85">No. Rekening</th>
                        <th class="py-2 px-3 text-white/85">No. Anggota</th>
                        <th class="py-2 px-3 text-white/85">Nama Lengkap</th>
                        <th class="py-2 px-3 text-white/85">Jenis Tabungan</th>
                        <th class="py-2 px-3 text-right text-white/85">Saldo (Rp)</th>
                        <th class="py-2 px-3 text-center text-white/85">RFID Smart Card</th>
                        <th class="py-2 px-3 text-center w-24 text-white/85">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium bg-white text-xs">
                    @forelse ($tabungan as $d)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- No -->
                            <td class="py-1.5 px-3 text-center text-slate-400 font-semibold text-[11px] tabular-nums">
                                {{ $loop->iteration + $tabungan->firstItem() - 1 }}
                            </td>

                            <!-- No. Rekening -->
                            <td class="py-1.5 px-3 font-bold text-slate-800 tabular-nums">
                                {{ $d->no_rekening }}
                            </td>

                            <!-- No. Anggota -->
                            <td class="py-1.5 px-3 text-slate-600 tabular-nums">
                                {{ $d->no_anggota }}
                            </td>

                            <!-- Nama Lengkap -->
                            <td class="py-1.5 px-3 font-semibold text-slate-800">
                                {{ $d->nama_lengkap }}
                            </td>

                            <!-- Jenis Tabungan -->
                            <td class="py-1.5 px-3">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80 tabular-nums">
                                        {{ $d->kode_tabungan }}
                                    </span>
                                    <span class="text-slate-700 font-medium">{{ $d->jenis_tabungan }}</span>
                                </div>
                            </td>

                            <!-- Saldo -->
                            <td class="py-1.5 px-3 text-right font-bold tabular-nums" style="color: {{ $themeColor1 }};">
                                Rp {{ formatRupiah($d->saldo) }}
                            </td>

                            <!-- RFID -->
                            <td class="py-1.5 px-3 text-center">
                                @if($d->rfid)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                                        <i class="ti ti-nfc text-xs"></i>
                                        <span>{{ $d->rfid }}</span>
                                    </span>
                                @else
                                    <span class="text-slate-300 font-semibold">-</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <!-- Detail Tabungan -->
                                    @can('tabungan.index')
                                        <a href="{{ route('tabungan.show', Crypt::encrypt($d->no_rekening)) }}"
                                           class="w-[26px] h-[26px] rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                           title="Buku Tabungan / Mutasi">
                                            <i class="ti ti-book-2 text-xs"></i>
                                        </a>
                                    @endcan

                                    <!-- Edit RFID -->
                                    @can('tabungan.edit')
                                        <button type="button"
                                                class="btnEditRfid w-[26px] h-[26px] rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                data-no-rekening="{{ Crypt::encrypt($d->no_rekening) }}"
                                                title="Edit Kode RFID">
                                            <i class="ti ti-nfc text-xs"></i>
                                        </button>
                                    @endcan

                                    <!-- Delete Rekening -->
                                    @can('tabungan.delete')
                                        <form method="POST" class="inline-flex m-0 p-0 deleteform"
                                              action="{{ route('tabungan.deleterekening', Crypt::encrypt($d->no_rekening)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="delete-confirm w-[26px] h-[26px] rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 flex items-center justify-center transition active:scale-95 cursor-pointer"
                                                    data-nama="{{ $d->nama_lengkap }}"
                                                    data-rek="{{ $d->no_rekening }}"
                                                    title="Hapus Rekening">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-lg">
                                        <i class="ti ti-folder-off"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">Data rekening tabungan tidak ditemukan</span>
                                    <span class="text-[11px] text-slate-400">Silakan sesuaikan kata kunci pencarian atau jenis tabungan</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Card Footer & Pagination -->
        @if ($tabungan->hasPages() || $tabungan->total() > 0)
            <div class="px-4 py-2.5 bg-slate-50/60 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-500">
                <div class="font-medium tabular-nums">
                    Menampilkan <strong class="text-slate-800">{{ $tabungan->firstItem() ?? 0 }}</strong> - <strong class="text-slate-800">{{ $tabungan->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ $tabungan->total() }}</strong> rekening
                </div>
                <div>
                    {{ $tabungan->links('vendor.pagination.custom-tailwind') }}
                </div>
            </div>
        @endif

    </div>

</div>

<!-- ================= 4. MODALS ================= -->

<!-- Modal Buat Rekening -->
<x-modal-form id="mdlRekening" size="" show="loadmodalRekening" title="" icon="ti ti-wallet" />

<!-- Modal Cari Anggota (DataTables) -->
<div class="modal fade" id="mdlAnggota" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-xl border border-slate-200/80 shadow-2xl bg-white overflow-hidden">
            <!-- Modal Header (Clean White) -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center font-bold text-base shrink-0 shadow-2xs"
                         style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-users"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-0 truncate">Pilih Anggota Koperasi</h4>
                        <p class="text-[11px] text-slate-500 mb-0">Cari dan pilih anggota untuk pembukaan rekening tabungan</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>

            <!-- Modal Body with Table -->
            <div class="modal-body p-5 bg-white">
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left text-xs border-collapse" id="tabelanggota">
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

<!-- Modal Edit RFID -->
<div class="modal fade" id="mdlEditRfid" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-xl border border-slate-200/80 shadow-2xl bg-white overflow-hidden">
            <!-- Modal Header (Clean White) -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center font-bold text-base shrink-0 shadow-2xs"
                         style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-nfc"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-0 truncate">Edit Kartu RFID Tabungan</h4>
                        <p class="text-[11px] text-slate-500 mb-0">Tautkan kartu pintar / RFID untuk transaksi tabungan</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>

            <!-- Modal Form Body -->
            <div class="modal-body p-5 bg-white">
                <form id="formEditRfid" class="space-y-3 v2-validate" novalidate>
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_no_rekening" name="no_rekening">

                    <!-- Info Preview Box -->
                    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg space-y-0.5">
                        <div class="text-[10.5px] text-slate-500 font-semibold">Nasabah</div>
                        <div class="text-xs font-bold text-slate-900" id="edit_nama_lengkap_display">-</div>
                        <div class="text-[11px] text-slate-600 tabular-nums">No. Rek: <strong id="edit_no_rekening_display" style="color: {{ $themeColor1 }};">-</strong></div>
                    </div>

                    <!-- RFID Input -->
                    <div class="field-group">
                        <label for="edit_rfid" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Kode RFID Smart Card
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                                <i class="ti ti-nfc text-sm"></i>
                            </div>
                            <input type="text"
                                   id="edit_rfid"
                                   name="rfid"
                                   maxlength="20"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal placeholder:normal-case focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition"
                                   placeholder="Scan kartu RFID atau ketik kode...">
                        </div>
                        <p class="text-[10.5px] text-slate-400 mt-1 mb-0">
                            Kode RFID harus unik dan maksimal 20 karakter. Kosongkan jika tidak memakai kartu.
                        </p>
                    </div>

                    <!-- Modal Actions -->
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button"
                                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95"
                                data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="button"
                                id="btnUpdateRfid"
                                style="background-color: {{ $themeColor1 }};"
                                class="h-[34px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
                            <i class="ti ti-device-floppy text-sm"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        // Modal stacking z-index helper
        $(document).on('show.bs.modal', '.modal', function() {
            const zIndex = 1090 + 10 * $('.modal:visible').length;
            $(this).css('z-index', zIndex);
            setTimeout(() => $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack'));
        });

        const loading = `
            <div class="p-10 text-center bg-white">
                <div class="w-8 h-8 border-2 border-t-transparent rounded-full animate-spin mx-auto mb-2" style="border-color: {{ $themeColor1 }}; border-top-color: transparent;"></div>
                <div class="text-xs font-semibold text-slate-600">Memuat Form...</div>
            </div>
        `;

        // Select2 for filter
        if ($('.select2Kodetabungan').length) {
            $('.select2Kodetabungan').select2({
                placeholder: 'Semua Jenis Tabungan',
                allowClear: true,
                width: '100%'
            });
        }

        // Open Buat Rekening Modal
        $("#btncreateRekening").click(function(e) {
            e.preventDefault();
            $('#mdlRekening').modal("show");
            $("#loadmodalRekening").html(loading);
            $("#mdlRekening").find(".modal-title").text("Buka Rekening Tabungan Baru");
            $("#loadmodalRekening").load("{{ route('tabungan.createrekening') }}");
        });

        // Trigger Anggota Search Modal from Createrekening Form
        $(document).on('click', '#no_anggota_search', function() {
            $('#mdlAnggota').modal("show");
        });

        // DataTables Anggota
        $('#tabelanggota').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ url()->current() }}',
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

        // Fetch selected member info
        function getAnggota(no_anggota) {
            $.ajax({
                url: `/anggota/${no_anggota}/getanggota`,
                type: "GET",
                cache: false,
                success: function(response) {
                    const $form = $(document).find("#formTabungan");
                    const $input = $form.find("#no_anggota_create");
                    $input.val(response.no_anggota);
                    $form.find("#no_anggota_text").text(response.no_anggota);
                    $form.find("#nama_lengkap_text").text(response.nama_lengkap);
                    $form.find("#memberPreviewCard").removeClass('hidden');

                    // Clear error on no_anggota input
                    $input.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
                    $input.closest('.relative').find('div').first().removeClass('text-rose-500').addClass('text-slate-400');
                    $input.closest('.field-group').find('.field-error-msg').remove();

                    $("#mdlAnggota").modal("hide");
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Gagal memuat detail anggota. Silakan coba lagi.'
                    });
                }
            });
        }

        $('#tabelanggota tbody').on('click', '.pilihAnggota', function(e) {
            e.preventDefault();
            let no_anggota = $(this).attr('no_anggota');
            getAnggota(no_anggota);
        });

        // RFID Modal Validation helpers
        const $rfidForm = $('#formEditRfid');
        const $rfidInput = $rfidForm.find('#edit_rfid');

        function clearRfidErr(el) {
            $(el).removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('div').first().removeClass('text-rose-500').addClass('text-slate-400');
            $(el).closest('.field-group').find('.field-error-msg').remove();
        }

        function setRfidErr(el, msg) {
            $(el).addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('div').first().removeClass('text-slate-400').addClass('text-rose-500');
            const $g = $(el).closest('.field-group');
            $g.find('.field-error-msg').remove();
            $g.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>${msg}</span>
                </p>
            `);
        }

        $rfidInput.on('input', function() {
            this.value = this.value.toUpperCase();
            clearRfidErr(this);
        });

        // Handle Edit RFID Modal
        $(document).on('click', '.btnEditRfid', function(e) {
            e.preventDefault();
            let no_rekening = $(this).data('no-rekening');

            $rfidForm[0].reset();
            clearRfidErr($rfidInput);
            $('#edit_no_rekening').val(no_rekening);

            $.ajax({
                url: `{{ url('tabungan') }}/${no_rekening}/edit`,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        let data = response.data;
                        $('#edit_nama_lengkap_display').text(data.nama_lengkap || '-');
                        $('#edit_no_rekening_display').text(data.no_rekening + ' (' + (data.jenis_tabungan || '') + ')');
                        $rfidInput.val(data.rfid || '');
                        $('#mdlEditRfid').modal('show');
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: response.message });
                    }
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal memuat data tabungan' });
                }
            });
        });

        // Handle Update RFID
        $('#btnUpdateRfid').click(function() {
            let no_rekening = $('#edit_no_rekening').val();
            let rfid = $rfidInput.val().trim();

            clearRfidErr($rfidInput);

            if (rfid && rfid.length > 20) {
                setRfidErr($rfidInput, 'Kode RFID maksimal 20 karakter.');
                $rfidInput.focus();
                return;
            }

            const $btn = $(this);
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);

            $.ajax({
                url: `{{ url('tabungan') }}/${no_rekening}/update`,
                type: 'PUT',
                data: $rfidForm.serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#mdlEditRfid').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 1800,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: response.message });
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    if (errors && errors.rfid) {
                        setRfidErr($rfidInput, errors.rfid[0]);
                        $rfidInput.focus();
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal memperbarui data RFID' });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed pointer-events-none').html('<i class="ti ti-device-floppy text-sm"></i> <span>Simpan Perubahan</span>');
                }
            });
        });

        // Delete Confirm (V2)
        $(document).on('click', '.delete-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'anggota ini';
            const rek = $(this).data('rek') || '';

            window.showDeleteConfirm({
                title: 'Hapus Rekening Tabungan?',
                message: 'Apakah Anda yakin ingin menghapus rekening tabungan berikut?',
                itemName: nama,
                itemSub: rek ? `No. Rekening: ${rek}` : '',
                warningNote: 'Data rekening beserta histori mutasi akan dihapus secara permanen.',
                confirmText: 'Ya, Hapus',
                onConfirm: () => form.get(0).submit()
            });
        });
    });
</script>
@endpush
