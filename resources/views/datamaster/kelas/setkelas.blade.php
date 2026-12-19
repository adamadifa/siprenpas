@extends('layouts.app')
@section('titlepage', 'Set Anggota Kelas ' . $kelas->nama_kelas)

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    @endphp

    <div class="w-full space-y-3.5">
        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('kelas.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                    <i class="ti ti-arrow-left text-xs"></i>
                    <span>Kembali ke Data Kelas</span>
                </a>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Anggota Kelas: {{ $kelas->nama_kelas }}</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">Atur dan kelola penempatan siswa pada rombongan belajar Kelas {{ $kelas->nama_kelas }} ({{ $kelas->nama_unit }}).</p>
            </div>

            @can('kelas.create')
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="btnAddsiswa"
                        class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer shrink-0"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-user-plus text-sm"></i>
                        <span>Tambah Siswa ke Kelas</span>
                    </button>
                </div>
            @endcan
        </div>

        {{-- 2. Class Summary Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Nama Kelas</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">Kelas {{ $kelas->nama_kelas }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-door-enter text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Tingkat Jenjang</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">Tingkat {{ $kelas->tingkat }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-chart-bar text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Unit Pendidikan</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5 truncate">{{ $kelas->nama_unit }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-school text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Kode Kelas</p>
                        <p class="text-base font-mono font-extrabold leading-tight mt-0.5">{{ $kelas->kode_kelas }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-hash text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Daftar Anggota Siswa --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="4" class="px-3.5 py-2 border-b border-white/15">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-users text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Anggota Siswa</span>
                                    </div>
                                    <span id="badgeCountSiswa" class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">Memuat...</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3 w-36">NIS</th>
                            <th class="py-1.5 px-3">Nama Siswa</th>
                            <th class="py-1.5 px-3 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="loadkelassiswa" class="divide-y divide-slate-100 text-xs">
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">
                                <div class="w-6 h-6 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mx-auto mb-1.5"></div>
                                <span class="text-xs font-medium">Memuat daftar siswa...</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Siswa --}}
    <div class="modal fade" id="modalTambahSiswa" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border border-slate-200/90 shadow-2xl rounded-2xl overflow-hidden bg-white">
                <div class="px-5 py-3.5 text-white flex items-center justify-between" style="background-color: {{ $themeColor1 }};">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-white/15 text-white flex items-center justify-center text-base">
                            <i class="ti ti-user-plus"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-extrabold text-white mb-0">Tambah Siswa ke Kelas</h4>
                            <p class="text-[11px] text-white/75 mb-0">Cari dan masukkan siswa yang belum memiliki kelas</p>
                        </div>
                    </div>
                    <button type="button" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition cursor-pointer" data-bs-dismiss="modal">
                        <i class="ti ti-x text-sm"></i>
                    </button>
                </div>

                <div class="p-4 space-y-3">
                    <div class="relative">
                        <i class="ti ti-search text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" id="nama_siswa" placeholder="Ketik Nama Siswa atau NIS untuk mencari..." autocomplete="off"
                            class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-hidden max-h-96 overflow-y-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-slate-50 sticky top-0 z-10 text-slate-600 font-bold uppercase text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="py-2 px-3 text-center w-12">No</th>
                                    <th class="py-2 px-3 w-28">ID Siswa</th>
                                    <th class="py-2 px-3 w-28">NIS</th>
                                    <th class="py-2 px-3">Nama Lengkap</th>
                                    <th class="py-2 px-3 text-center w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="loadsiswa" class="divide-y divide-slate-100">
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        <div class="w-6 h-6 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mx-auto mb-1.5"></div>
                                        <span class="text-xs">Memuat data siswa...</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
                    <button type="button" class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('myscript')
<script>
    $(function() {
        $("#btnAddsiswa").click(function(e) {
            e.preventDefault();
            $('#modalTambahSiswa').modal("show");
            getSiswa();
        });

        function getSiswa() {
            const kode_kelas = "{{ $kelas->kode_kelas }}";
            const nama_siswa = $("#nama_siswa").val();
            $("#loadsiswa").html(`
                <tr>
                    <td colspan="5" class="py-8 text-center text-slate-400">
                        <div class="w-6 h-6 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mx-auto mb-1.5"></div>
                        <span class="text-xs">Memuat data siswa...</span>
                    </td>
                </tr>
            `);

            $.ajax({
                type: 'POST',
                url: `/kelas/getsiswa`,
                data: { _token: "{{ csrf_token() }}", kode_kelas: kode_kelas, nama_siswa: nama_siswa },
                cache: false,
                success: function(respond) {
                    let no = 1;
                    $("#loadsiswa").html("");
                    if (respond.length === 0) {
                        $("#loadsiswa").html(`
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-user-x text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Tidak ada siswa yang sesuai.</span>
                                </td>
                            </tr>
                        `);
                        return;
                    }
                    respond.forEach(element => {
                        const avatarHtml = element.foto_pendaftaran
                            ? `<img src="/storage/photos/pendaftaran/${element.foto_pendaftaran}" alt="${element.nama_lengkap}" class="w-7 h-7 rounded-lg object-cover border border-slate-200 shrink-0">`
                            : `<div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-200/70 text-emerald-700 font-bold text-[11px] flex items-center justify-center shrink-0">${element.nama_lengkap.charAt(0).toUpperCase()}</div>`;

                        const isAlreadyMember = element.ceksiswa != null;
                        const actionBtn = isAlreadyMember
                            ? `<button type="button" class="h-6 px-2 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/70 font-bold text-[11px] inline-flex items-center gap-1 transition cursor-pointer hapussiswa" id_siswa="${element.id_siswa}"><i class="ti ti-minus text-xs"></i> Batal</button>`
                            : `<button type="button" class="h-6 px-2 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/70 font-bold text-[11px] inline-flex items-center gap-1 transition cursor-pointer tambahsiswa" id_siswa="${element.id_siswa}"><i class="ti ti-plus text-xs"></i> Pilih</button>`;

                        $("#loadsiswa").append(`
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-1.5 px-3 text-center text-slate-400 font-semibold">${no++}</td>
                                <td class="py-1.5 px-3"><span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200/80 font-mono text-[10px] font-bold">${element.id_siswa}</span></td>
                                <td class="py-1.5 px-3 font-mono text-slate-600">${element.nis ?? '-'}</td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center gap-2">
                                        ${avatarHtml}
                                        <span class="font-bold text-slate-800 capitalize">${element.nama_lengkap.toLowerCase()}</span>
                                    </div>
                                </td>
                                <td class="py-1.5 px-3 text-center">${actionBtn}</td>
                            </tr>
                        `);
                    });
                }
            });
        }

        function getkelassiswa() {
            const kode_kelas = "{{ $kelas->kode_kelas }}";
            $.ajax({
                type: 'POST',
                url: `/kelas/getkelassiswa`,
                data: { _token: "{{ csrf_token() }}", kode_kelas: kode_kelas },
                cache: false,
                success: function(respond) {
                    let no = 1;
                    $("#loadkelassiswa").html("");
                    $("#badgeCountSiswa").text(`${respond.length} Siswa`);

                    if (respond.length === 0) {
                        $("#loadkelassiswa").html(`
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-users-off text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada siswa di kelas ini.</span>
                                </td>
                            </tr>
                        `);
                        return;
                    }

                    respond.forEach(element => {
                        const avatarHtml = element.foto_pendaftaran
                            ? `<img src="/storage/photos/pendaftaran/${element.foto_pendaftaran}" alt="${element.nama_lengkap}" class="w-8 h-8 rounded-lg object-cover border border-slate-200 shrink-0">`
                            : `<div class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-200/70 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">${element.nama_lengkap.charAt(0).toUpperCase()}</div>`;

                        $("#loadkelassiswa").append(`
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">${no++}</td>
                                <td class="py-1.5 px-3 font-mono font-bold text-slate-700">${element.nis ?? '-'}</td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center gap-2.5">
                                        ${avatarHtml}
                                        <div>
                                            <span class="font-bold text-slate-800 capitalize block">${element.nama_lengkap.toLowerCase()}</span>
                                            <span class="text-[10px] text-slate-400 font-mono">ID: ${element.id_siswa}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <button type="button" title="Keluarkan Siswa"
                                        class="hapuskelassiswa w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                        id_siswa="${element.id_siswa}" data-nama="${element.nama_lengkap}">
                                        <i class="ti ti-trash text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                        `);
                    });
                }
            });
        }

        getkelassiswa();

        $(document).on("click", ".tambahsiswa", function(e) {
            e.preventDefault();
            const id_siswa = $(this).attr("id_siswa");
            const kode_kelas = "{{ $kelas->kode_kelas }}";
            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="ti ti-loader animate-spin text-xs"></i>');

            $.ajax({
                type: 'POST',
                url: `/kelas/storetambahsiswa`,
                data: { _token: "{{ csrf_token() }}", id_siswa: id_siswa, kode_kelas: kode_kelas },
                cache: false,
                success: function(respond) {
                    if (respond.success) {
                        getSiswa();
                        getkelassiswa();
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: respond.message });
                        $btn.prop('disabled', false);
                    }
                },
                error: function() { $btn.prop('disabled', false); }
            });
        });

        $(document).on("click", ".hapussiswa", function(e) {
            e.preventDefault();
            const id_siswa = $(this).attr("id_siswa");
            const kode_kelas = "{{ $kelas->kode_kelas }}";
            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="ti ti-loader animate-spin text-xs"></i>');

            $.ajax({
                type: 'POST',
                url: `/kelas/deletesiswa`,
                data: { _token: "{{ csrf_token() }}", id_siswa: id_siswa, kode_kelas: kode_kelas },
                cache: false,
                success: function(respond) {
                    if (respond.success) {
                        getSiswa();
                        getkelassiswa();
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: respond.message });
                        $btn.prop('disabled', false);
                    }
                },
                error: function() { $btn.prop('disabled', false); }
            });
        });

        $(document).on("click", ".hapuskelassiswa", function(e) {
            e.preventDefault();
            const id_siswa = $(this).attr("id_siswa");
            const nama = $(this).data("nama") || 'siswa ini';
            const kode_kelas = "{{ $kelas->kode_kelas }}";

            window.showDeleteConfirm({
                title: 'Keluarkan Siswa?',
                html: `Siswa <strong class="text-slate-800 capitalize">${nama.toLowerCase()}</strong> akan dikeluarkan dari kelas ini.`,
                confirmText: 'Ya, Keluarkan'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: `/kelas/deletekelassiswa`,
                        data: { _token: "{{ csrf_token() }}", id_siswa: id_siswa, kode_kelas: kode_kelas },
                        cache: false,
                        success: function(respond) {
                            if (respond.success) {
                                Swal.fire({ icon: 'success', title: 'Berhasil!', text: respond.message, timer: 1500, showConfirmButton: false });
                                getkelassiswa();
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal!', text: respond.message });
                            }
                        }
                    });
                }
            });
        });

        let typingTimer;
        $("#nama_siswa").on("keyup", function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(getSiswa, 300);
        }).on("keydown", function() {
            clearTimeout(typingTimer);
        });
    });
</script>
@endpush
