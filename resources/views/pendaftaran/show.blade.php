@php
    $namaSekolah = optional($pengaturan)->nama_sekolah ?? 'PESANTREN PERSATUAN ISLAM 80 AL AMIN SINDANGKASIH';
    $alamatSekolah = optional($pengaturan)->alamat_sekolah ?? 'Jln. Raya Ancol No. 27 Ancol I Sindangkasih';
    $teleponSekolah = optional($pengaturan)->telepon ?? '(0265) 325285';
    $emailSekolah = optional($pengaturan)->email ?? 'peris.alamin80sinkas@gmail.com';
    $websiteSekolah = optional($pengaturan)->website ?? 'persisalamin.com';
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    $themeColor2 = $general_setting->theme_color_2 ?? '#0f766e';
@endphp

<div class="space-y-4">

    <!-- ================= 1. ACTION TOOLBAR ================= -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 p-3 bg-slate-50 border border-slate-200/80 rounded-xl">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold text-white"
                  style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-certificate text-xs"></i>
                <span>LEMBAR DOKUMEN RESMI</span>
            </span>
            <span class="text-xs text-slate-500 font-medium">Tahun Ajaran {{ $pendaftaran->tahun_ajaran }}</span>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('pendaftaran.cetakpdf', Crypt::encrypt($pendaftaran->no_pendaftaran)) }}"
               target="_blank"
               class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 font-bold rounded-lg text-xs shadow-2xs transition active:scale-95">
                <i class="ti ti-printer text-sm text-rose-600"></i>
                <span>Cetak PDF</span>
            </a>
            <a href="{{ route('pendaftaran.cetak-id-card', Crypt::encrypt($pendaftaran->no_pendaftaran)) }}"
               target="_blank"
               style="background-color: {{ $themeColor1 }};"
               class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 hover:opacity-90">
                <i class="ti ti-id-badge text-sm"></i>
                <span>Cetak ID Card</span>
            </a>
        </div>
    </div>

    <!-- ================= 2. KOP & RINGKASAN REGISTRASI ================= -->
    <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs p-4 sm:p-5 space-y-4">
        <div class="text-center pb-3 border-b-2 border-slate-800">
            <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-widest bg-slate-100 text-slate-700 border border-slate-200 mb-1">
                Panitia Penerimaan Santri Baru (PSB)
            </span>
            <h2 class="text-sm sm:text-lg font-black text-slate-900 uppercase tracking-tight leading-tight">
                {{ $namaSekolah }}
            </h2>
            <p class="text-xs font-bold mt-0.5" style="color: {{ $themeColor1 }};">
                TINGKAT {{ strtoupper($pendaftaran->nama_unit) }} &bull; TAHUN AJARAN {{ $pendaftaran->tahun_ajaran }}
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">
                {{ $alamatSekolah }}
                @if($teleponSekolah) &bull; Telp: {{ $teleponSekolah }} @endif
                @if($emailSekolah) &bull; Email: {{ $emailSekolah }} @endif
            </p>
        </div>

        <div class="border border-slate-200/80 rounded-xl overflow-hidden bg-slate-50/60">
            <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-y sm:divide-y-0 divide-slate-200 text-xs">
                <div class="p-2.5 sm:p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Nomor Pendaftaran</span>
                    <strong class="text-xs sm:text-sm font-bold text-slate-900 font-mono">{{ $pendaftaran->no_pendaftaran }}</strong>
                </div>
                <div class="p-2.5 sm:p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Tanggal Registrasi</span>
                    <strong class="text-xs font-semibold text-slate-800">{{ DateToIndo($pendaftaran->tanggal_pendaftaran) }}</strong>
                </div>
                <div class="p-2.5 sm:p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Jenjang Unit</span>
                    <strong class="text-xs font-bold" style="color: {{ $themeColor1 }};">{{ $pendaftaran->nama_unit }}</strong>
                </div>
                <div class="p-2.5 sm:p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Plot Kelas / RFID</span>
                    <strong class="text-xs font-semibold text-slate-800">
                        {{ $pendaftaran->nama_kelas ?: 'Belum Diplot' }}
                        @if($pendaftaran->rfid_code)
                            <span class="text-[10.5px] text-amber-700 font-mono block">(RFID: {{ $pendaftaran->rfid_code }})</span>
                        @endif
                    </strong>
                </div>
            </div>
        </div>

        <!-- ================= A. DATA PRIBADI CALON SANTRI ================= -->
        <div class="flex flex-col md:flex-row gap-4 items-start">
            <div class="flex-1 w-full rounded-xl border border-slate-200/80 overflow-hidden">
                <table class="w-full text-xs border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="4" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold flex items-center gap-1.5"><i class="ti ti-user text-sm"></i> A. Data Pribadi Calon Santri</span>
                                    <span class="text-[10px] text-white/75 font-semibold">Biodata Resmi</span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-400 font-bold w-8 text-center">1.</td>
                            <td class="py-1.5 px-2 text-slate-600 font-medium w-44">Nomor Pendaftaran</td>
                            <td class="py-1.5 px-1 text-slate-400 w-3 text-center">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-bold font-mono">{{ $pendaftaran->no_pendaftaran }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-400 font-bold text-center">2.</td>
                            <td class="py-1.5 px-2 text-slate-600 font-medium">NISN / NIS</td>
                            <td class="py-1.5 px-1 text-slate-400 text-center">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold font-mono">{{ $pendaftaran->nisn ?: '-' }} / {{ $pendaftaran->nis ?: '-' }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-400 font-bold text-center">3.</td>
                            <td class="py-1.5 px-2 text-slate-600 font-medium">Nama Lengkap</td>
                            <td class="py-1.5 px-1 text-slate-400 text-center">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-bold">{{ ucwords(strtolower($pendaftaran->nama_lengkap)) }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-400 font-bold text-center">4.</td>
                            <td class="py-1.5 px-2 text-slate-600 font-medium">Jenis Kelamin</td>
                            <td class="py-1.5 px-1 text-slate-400 text-center">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">
                                <span class="inline-flex items-center gap-1">
                                    <i class="ti {{ $pendaftaran->jenis_kelamin == 'L' ? 'ti-gender-male text-blue-600' : 'ti-gender-female text-rose-500' }}"></i>
                                    {{ $pendaftaran->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-400 font-bold text-center">5.</td>
                            <td class="py-1.5 px-2 text-slate-600 font-medium">Tempat &amp; Tanggal Lahir</td>
                            <td class="py-1.5 px-1 text-slate-400 text-center">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">{{ textCamelCase($pendaftaran->tempat_lahir) }}, {{ DateToIndo($pendaftaran->tanggal_lahir) }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-400 font-bold text-center">6.</td>
                            <td class="py-1.5 px-2 text-slate-600 font-medium">Urutan Anak / Saudara</td>
                            <td class="py-1.5 px-1 text-slate-400 text-center">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">Anak ke-{{ $pendaftaran->anak_ke ?: '-' }} ({{ $pendaftaran->jumlah_saudara ? $pendaftaran->jumlah_saudara . ' Bersaudara' : '-' }})</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pas Foto -->
            <div class="w-full md:w-32 shrink-0 flex flex-col items-center">
                <div class="w-28 h-36 border border-slate-200 rounded-xl overflow-hidden bg-slate-50 shadow-2xs flex items-center justify-center">
                    @if ($pendaftaran->foto_pendaftaran && Storage::disk('public')->exists('photos/pendaftaran/' . $pendaftaran->foto_pendaftaran))
                        <img src="{{ asset('storage/photos/pendaftaran/' . $pendaftaran->foto_pendaftaran) }}" alt="{{ $pendaftaran->nama_lengkap }}" class="w-full h-full object-cover">
                    @else
                        <div class="text-center p-2 text-slate-400">
                            <i class="ti ti-user text-3xl text-slate-300 block mb-1"></i>
                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block">Pas Foto 3x4</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ================= B & C. ASAL SEKOLAH & DOMISILI ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3.5 items-stretch">
            <div class="rounded-xl border border-slate-200/80 overflow-hidden bg-white flex flex-col">
                <table class="w-full text-xs border-collapse flex-1">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="3" class="px-3.5 py-2 font-bold">
                                <i class="ti ti-school text-sm mr-1"></i> B. Asal Sekolah
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-600 font-medium w-36">Nama Sekolah</td>
                            <td class="py-1.5 px-1 text-slate-400 w-3">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">{{ $pendaftaran->nama_asal_sekolah ?: '-' }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-600 font-medium">Kota / Kabupaten</td>
                            <td class="py-1.5 px-1 text-slate-400">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">{{ $pendaftaran->kota_asal_sekolah ?: '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="rounded-xl border border-slate-200/80 overflow-hidden bg-white flex flex-col">
                <table class="w-full text-xs border-collapse flex-1">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="3" class="px-3.5 py-2 font-bold">
                                <i class="ti ti-map-pin text-sm mr-1"></i> C. Alamat &amp; Domisili
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-600 font-medium w-32">Alamat</td>
                            <td class="py-1.5 px-1 text-slate-400 w-3">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">{{ textCamelCase($pendaftaran->alamat ?: '-') }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-600 font-medium">Desa / Kec.</td>
                            <td class="py-1.5 px-1 text-slate-400">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">{{ textCamelCase($pendaftaran->desa ?: '-') }}, {{ textCamelCase($pendaftaran->kecamatan ?: '-') }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-1.5 px-3 text-slate-600 font-medium">Kota / Prov.</td>
                            <td class="py-1.5 px-1 text-slate-400">:</td>
                            <td class="py-1.5 px-3 text-slate-900 font-semibold">{{ textCamelCase($pendaftaran->kota ?: '-') }}, {{ textCamelCase($pendaftaran->provinsi ?: '-') }} ({{ $pendaftaran->kode_pos ?: '-' }})</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= D. DATA ORANG TUA / WALI ================= -->
        <div class="space-y-3">
            <div class="border border-slate-200/80 rounded-xl overflow-hidden bg-slate-50/50">
                <div class="px-3.5 py-2 text-white text-xs font-bold flex items-center justify-between" style="background-color: {{ $themeColor1 }};">
                    <span><i class="ti ti-users text-sm mr-1"></i> D. Data Orang Tua / Wali</span>
                    <span class="text-[10px] text-white/75 font-semibold">KK: {{ $pendaftaran->no_kk ?: '-' }} &bull; WA: {{ $pendaftaran->no_hp_orang_tua ?: '-' }}</span>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-slate-200 bg-white">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr class="text-[11px] font-bold text-white" style="background-color: {{ $themeColor2 }};">
                                <th colspan="3" class="py-1.5 px-3">Data Ayah Kandung</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr><td class="py-1.5 px-3 text-slate-600 w-28">NIK Ayah</td><td class="w-3 text-slate-400">:</td><td class="py-1.5 px-3 font-mono font-semibold text-slate-800">{{ $pendaftaran->nik_ayah ?: '-' }}</td></tr>
                            <tr><td class="py-1.5 px-3 text-slate-600">Nama Ayah</td><td class="text-slate-400">:</td><td class="py-1.5 px-3 font-bold text-slate-900">{{ textCamelCase($pendaftaran->nama_ayah ?: '-') }}</td></tr>
                            <tr><td class="py-1.5 px-3 text-slate-600">Pendidikan</td><td class="text-slate-400">:</td><td class="py-1.5 px-3 font-semibold text-slate-800">{{ textCamelCase($pendaftaran->pendidikan_ayah ?: '-') }}</td></tr>
                            <tr><td class="py-1.5 px-3 text-slate-600">Pekerjaan</td><td class="text-slate-400">:</td><td class="py-1.5 px-3 font-semibold text-slate-800">{{ textCamelCase($pendaftaran->pekerjaan_ayah ?: '-') }}</td></tr>
                        </tbody>
                    </table>

                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr class="text-[11px] font-bold text-white" style="background-color: {{ $themeColor2 }};">
                                <th colspan="3" class="py-1.5 px-3">Data Ibu Kandung</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr><td class="py-1.5 px-3 text-slate-600 w-28">NIK Ibu</td><td class="w-3 text-slate-400">:</td><td class="py-1.5 px-3 font-mono font-semibold text-slate-800">{{ $pendaftaran->nik_ibu ?: '-' }}</td></tr>
                            <tr><td class="py-1.5 px-3 text-slate-600">Nama Ibu</td><td class="text-slate-400">:</td><td class="py-1.5 px-3 font-bold text-slate-900">{{ textCamelCase($pendaftaran->nama_ibu ?: '-') }}</td></tr>
                            <tr><td class="py-1.5 px-3 text-slate-600">Pendidikan</td><td class="text-slate-400">:</td><td class="py-1.5 px-3 font-semibold text-slate-800">{{ textCamelCase($pendaftaran->pendidikan_ibu ?: '-') }}</td></tr>
                            <tr><td class="py-1.5 px-3 text-slate-600">Pekerjaan</td><td class="text-slate-400">:</td><td class="py-1.5 px-3 font-semibold text-slate-800">{{ textCamelCase($pendaftaran->pekerjaan_ibu ?: '-') }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= E. BERKAS PERSYARATAN & LAMPIRAN ================= -->
        <div class="space-y-3">
            <form action="#" id="uploadDokumen" enctype="multipart/form-data" method="POST" class="bg-slate-50/80 border border-slate-200/80 rounded-xl p-3" novalidate>
                @csrf
                <input type="hidden" name="no_pendaftaran" value="{{ $pendaftaran->no_pendaftaran }}">

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-start">
                    <div class="sm:col-span-5 field-group relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 h-[34px]">
                            <i class="ti ti-file-description text-sm"></i>
                        </div>
                        <select name="kode_dokumen" id="kode_dokumen"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 cursor-pointer">
                            <option value="">-- Pilih Jenis Dokumen --</option>
                            @foreach ($jenisdokumenpendaftaran as $d)
                                <option value="{{ $d->kode_dokumen }}">{{ $d->jenis_dokumen }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400 h-[34px]">
                            <i class="ti ti-chevron-down text-xs"></i>
                        </div>
                    </div>

                    <div class="sm:col-span-5 field-group">
                        <input type="file" name="file" id="file"
                               class="w-full h-[34px] text-xs text-slate-500 bg-white border border-slate-200 rounded-lg px-2 py-1 file:mr-2 file:py-0.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" id="btnUploadDok"
                                style="background-color: {{ $themeColor1 }};"
                                class="w-full h-[34px] px-3 text-white rounded-lg text-xs font-bold shadow-2xs transition flex items-center justify-center gap-1 cursor-pointer hover:opacity-90 active:scale-95">
                            <i class="ti ti-upload text-sm"></i>
                            <span>Upload</span>
                        </button>
                    </div>
                </div>
            </form>

            <div class="rounded-xl border border-slate-200/80 overflow-hidden">
                <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="3" class="px-3.5 py-2 font-bold">
                                <i class="ti ti-folder text-sm mr-1"></i> E. Berkas Persyaratan &amp; Lampiran
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">Jenis Dokumen Persyaratan</th>
                            <th class="py-2 px-3">Status &amp; File Berkas</th>
                            <th class="py-2 px-3 text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="loaddokumen" class="divide-y divide-slate-100 bg-white"></tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ================= MODAL FOOTER ================= -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
        <div class="text-xs text-slate-400 font-medium">
            Dokumen Formulir Digital Sistem Informasi Pesantren (SIPREN)
        </div>
        <button type="button" data-bs-dismiss="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-bold text-xs transition cursor-pointer active:scale-95">
            Tutup
        </button>
    </div>

</div>

<script>
    $(function() {
        function loadDokumen() {
            const no_pendaftaran = '{{ Crypt::encrypt($pendaftaran->no_pendaftaran) }}';
            $("#loaddokumen").html(`
                <tr>
                    <td colspan="3" class="py-6 text-center text-slate-400 text-xs">
                        <div class="w-5 h-5 border-2 border-emerald-800 border-t-transparent rounded-full animate-spin mx-auto mb-1"></div>
                        Memuat berkas...
                    </td>
                </tr>
            `);
            $("#loaddokumen").load(`/pendaftaran/${no_pendaftaran}/getdokumen`);
        }

        function setDokErr(el, msg) {
            const $el = $(el);
            const $g = $el.closest('.field-group');
            $el.addClass('border-rose-500 ring-1 ring-rose-500');
            $g.find('.field-error-msg').remove();
            $g.append(`<p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 mb-0">${msg}</p>`);
        }

        function clearDokErr(el) {
            const $el = $(el);
            $el.removeClass('border-rose-500 ring-1 ring-rose-500');
            $el.closest('.field-group').find('.field-error-msg').remove();
        }

        $('#kode_dokumen, #file').on('change', function() {
            clearDokErr(this);
        });

        loadDokumen();

        $('#uploadDokumen').on('submit', function(event) {
            event.preventDefault();
            const kodeDok = $("#kode_dokumen").val();
            const file = $("#file").val();
            let hasError = false;

            if (!kodeDok) {
                setDokErr('#kode_dokumen', 'Pilih jenis dokumen!');
                hasError = true;
            }
            if (!file) {
                setDokErr('#file', 'Pilih file berkas!');
                hasError = true;
            }
            if (hasError) return false;

            let formData = new FormData(this);
            $("#btnUploadDok").prop('disabled', true).addClass('opacity-75 cursor-not-allowed').html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>');

            $.ajax({
                url: "{{ url('/pendaftaran/uploaddokumen') }}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function() {
                    $("#btnUploadDok").prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html('<i class="ti ti-upload text-sm"></i> <span>Upload</span>');
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Dokumen persyaratan berhasil diupload",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false,
                        customClass: { popup: 'rounded-xl shadow-2xl' },
                        didClose: () => {
                            $('#uploadDokumen')[0].reset();
                            loadDokumen();
                        },
                    });
                },
                error: function(xhr) {
                    $("#btnUploadDok").prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html('<i class="ti ti-upload text-sm"></i> <span>Upload</span>');
                    let errMsg = xhr.responseJSON?.message || "Gagal mengupload dokumen.";
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        errMsg = Object.values(xhr.responseJSON.errors).flat().join("<br>");
                    }
                    Swal.fire({
                        title: "Gagal!",
                        html: errMsg,
                        icon: "error",
                        buttonsStyling: false,
                        customClass: {
                            popup: 'rounded-xl shadow-2xl',
                            confirmButton: 'h-[34px] px-4 rounded-lg bg-emerald-900 text-white text-xs font-bold'
                        }
                    });
                }
            });
        });

        $('body').on('click', '.deletedokumen', function(e) {
            e.preventDefault();
            var no_pendaftaran = $(this).attr('no_pendaftaran');
            var kode_dokumen = $(this).attr('kode_dokumen');

            const executeDeleteDok = () => {
                $.ajax({
                    type: 'POST',
                    url: "/pendaftaran/deletedokumen",
                    data: {
                        _token: "{{ csrf_token() }}",
                        no_pendaftaran: no_pendaftaran,
                        kode_dokumen: kode_dokumen
                    },
                    cache: false,
                    success: function() {
                        if (typeof window.showSuccessToast === 'function') {
                            window.showSuccessToast("Dokumen berhasil dihapus");
                            loadDokumen();
                        } else {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Dokumen berhasil dihapus",
                                icon: "success",
                                timer: 1500,
                                showConfirmButton: false,
                                customClass: { popup: 'rounded-xl shadow-2xl' },
                                didClose: () => { loadDokumen(); }
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: "Error!",
                            text: xhr.responseJSON?.message || "Gagal menghapus dokumen",
                            icon: "error",
                            buttonsStyling: false,
                            customClass: {
                                popup: 'rounded-xl shadow-2xl',
                                confirmButton: 'h-[34px] px-4 rounded-lg bg-emerald-900 text-white text-xs font-bold'
                            }
                        });
                    }
                });
            };

            if (typeof window.showDeleteConfirm === 'function') {
                window.showDeleteConfirm({
                    title: 'Hapus Dokumen?',
                    message: 'Apakah Anda yakin ingin menghapus berkas dokumen persyaratan ini?',
                    itemName: 'Dokumen Persyaratan',
                    warningNote: 'Dokumen yang dihapus tidak dapat dipulihkan.',
                    confirmText: 'Ya, Hapus',
                    onConfirm: executeDeleteDok
                });
            } else {
                executeDeleteDok();
            }
        });
    });
</script>
