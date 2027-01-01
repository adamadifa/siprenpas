@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form id="formPembiayaan" action="{{ route('pembiayaan.store') }}" method="POST" class="space-y-4 v2-validate" novalidate>
    @csrf

    <!-- Top Banner Info -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-lg flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm font-bold shadow-2xs shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-cash-banknote"></i>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-slate-800">Formulir Akad Pembiayaan Koperasi</div>
                <div class="text-[11px] text-slate-500">Pilih anggota terlebih dahulu, kemudian tentukan jenis pembiayaan dan jangka waktu cicilan.</div>
            </div>
        </div>
        <span class="hidden sm:inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white shrink-0"
              style="background-color: {{ $themeColor1 }};">
            Akad Baru
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <!-- ================= LEFT COLUMN: DATA ANGGOTA & AKAD ================= -->
        <div class="bg-slate-50/60 border border-slate-200/80 rounded-xl p-4 space-y-3">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-200/80">
                <i class="ti ti-user-check text-sm" style="color: {{ $themeColor1 }};"></i>
                <h3 class="text-xs font-bold text-slate-700">1. Identitas Akad & Anggota</h3>
            </div>

            <!-- No. Akad & Tanggal Akad -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="field-group">
                    <label for="no_akad" class="block text-[11px] font-bold text-slate-700 mb-1">No. Akad</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-barcode text-sm"></i>
                        </div>
                        <input type="text" name="no_akad" id="no_akad" value="(Otomatis Sistem)" readonly
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-bold tabular-nums text-slate-500 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed focus:outline-hidden">
                    </div>
                </div>

                <div class="field-group">
                    <label for="tanggal" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Tanggal Akad <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-calendar text-sm"></i>
                        </div>
                        <input type="text" name="tanggal" id="tanggal" value="{{ date('Y-m-d') }}" readonly placeholder="Pilih Tanggal Akad"
                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Cari Anggota -->
            <div class="field-group">
                <label for="no_anggota" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Anggota Koperasi <span class="text-rose-500">*</span>
                </label>
                <div class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-id text-sm"></i>
                        </div>
                        <input type="text" name="no_anggota" id="no_anggota" readonly placeholder="Klik tombol cari anggota..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-bold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                    <button type="button" id="no_anggota_search"
                            style="background-color: {{ $themeColor1 }};"
                            class="h-[36px] px-3.5 text-white font-bold rounded-lg text-xs hover:opacity-90 transition inline-flex items-center gap-1.5 shrink-0 shadow-xs cursor-pointer active:scale-95">
                        <i class="ti ti-search text-sm"></i>
                        <span>Cari Anggota</span>
                    </button>
                </div>
            </div>

            <!-- NIK & Nama Lengkap -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="field-group">
                    <label for="nik" class="block text-[11px] font-bold text-slate-700 mb-1">
                        NIK <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-credit-card text-sm"></i>
                        </div>
                        <input type="text" name="nik" id="nik" placeholder="NIK Anggota..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>

                <div class="field-group">
                    <label for="nama_lengkap" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-user text-sm"></i>
                        </div>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Nama lengkap anggota..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>
            </div>

            <!-- Tempat & Tanggal Lahir -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="field-group">
                    <label for="tempat_lahir" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Tempat Lahir <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-map-pin text-sm"></i>
                        </div>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" placeholder="Tempat lahir..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>

                <div class="field-group">
                    <label for="tanggal_lahir" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Tanggal Lahir <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-calendar text-sm"></i>
                        </div>
                        <input type="text" name="tanggal_lahir" id="tanggal_lahir" readonly placeholder="Pilih Tanggal Lahir"
                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Jenis Kelamin & Pendidikan Terakhir -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="field-group">
                    <label for="jenis_kelamin" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-gender-intergender text-sm"></i>
                        </div>
                        <select name="jenis_kelamin" id="jenis_kelamin"
                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki - Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <div class="field-group">
                    <label for="pendidikan_terakhir" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Pendidikan Terakhir <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-school text-sm"></i>
                        </div>
                        <select name="pendidikan_terakhir" id="pendidikan_terakhir"
                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                            <option value="">-- Pilih Pendidikan --</option>
                            @foreach ($pendidikan ?? ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $p)
                                <option value="{{ $p }}">{{ $p }}</option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <!-- Status Pernikahan & Jumlah Tanggungan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="field-group">
                    <label for="status_pernikahan" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Status Pernikahan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-heart-handshake text-sm"></i>
                        </div>
                        <select name="status_pernikahan" id="status_pernikahan"
                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                            <option value="">-- Status Pernikahan --</option>
                            <option value="M">Menikah</option>
                            <option value="BM">Belum Menikah</option>
                            <option value="JD">Janda / Duda</option>
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <div class="field-group">
                    <label for="jml_tanggungan" class="block text-[11px] font-bold text-slate-700 mb-1">Jumlah Tanggungan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-users-group text-sm"></i>
                        </div>
                        <input type="number" name="jml_tanggungan" id="jml_tanggungan" value="0" min="0"
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>
            </div>

            <!-- Pasangan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="field-group">
                    <label for="nama_pasangan" class="block text-[11px] font-bold text-slate-700 mb-1">Nama Pasangan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-user text-sm"></i>
                        </div>
                        <input type="text" name="nama_pasangan" id="nama_pasangan" placeholder="Nama suami / istri..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>

                <div class="field-group">
                    <label for="pekerjaan_pasangan" class="block text-[11px] font-bold text-slate-700 mb-1">Pekerjaan Pasangan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-briefcase text-sm"></i>
                        </div>
                        <input type="text" name="pekerjaan_pasangan" id="pekerjaan_pasangan" placeholder="Pekerjaan pasangan..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>
            </div>

            <!-- Nama Ibu, Saudara, No. HP -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <div class="field-group">
                    <label for="nama_ibu" class="block text-[11px] font-bold text-slate-700 mb-1">Nama Ibu Kandung</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-user text-sm"></i>
                        </div>
                        <input type="text" name="nama_ibu" id="nama_ibu" placeholder="Nama ibu..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>

                <div class="field-group">
                    <label for="nama_saudara" class="block text-[11px] font-bold text-slate-700 mb-1">Nama Saudara</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-user text-sm"></i>
                        </div>
                        <input type="text" name="nama_saudara" id="nama_saudara" placeholder="Nama saudara..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>

                <div class="field-group">
                    <label for="no_hp" class="block text-[11px] font-bold text-slate-700 mb-1">
                        No. Handphone <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-phone text-sm"></i>
                        </div>
                        <input type="text" name="no_hp" id="no_hp" placeholder="08xxxxxxxxxx"
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= RIGHT COLUMN: ALAMAT & AJUAN PEMBIAYAAN ================= -->
        <div class="space-y-4">

            <!-- Section Alamat & Wilayah -->
            <div class="bg-slate-50/60 border border-slate-200/80 rounded-xl p-4 space-y-3">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-200/80">
                    <i class="ti ti-map-pin text-sm" style="color: {{ $themeColor1 }};"></i>
                    <h3 class="text-xs font-bold text-slate-700">2. Alamat & Tempat Tinggal</h3>
                </div>

                <div class="field-group">
                    <label for="alamat" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Alamat Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-map-pin text-sm"></i>
                        </div>
                        <textarea name="alamat" id="alamat" rows="2" placeholder="Nama jalan, RT/RW, nomor rumah..."
                                  class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-none"></textarea>
                    </div>
                </div>

                <!-- Provinsi & Kabupaten/Kota -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="field-group">
                        <label for="id_province" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Provinsi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-map text-sm"></i>
                            </div>
                            <select name="id_province" id="id_province"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach ($provinsi as $p)
                                    <option value="{{ $p->id }}">{{ strtoupper($p->name) }}</option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="id_regency" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Kabupaten / Kota <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-map-2 text-sm"></i>
                            </div>
                            <select name="id_regency" id="id_regency"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <option value="">-- Pilih Kabupaten / Kota --</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <!-- Kecamatan & Desa/Kelurahan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="field-group">
                        <label for="id_district" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Kecamatan <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-building text-sm"></i>
                            </div>
                            <select name="id_district" id="id_district"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="id_village" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Desa / Kelurahan <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-home text-sm"></i>
                            </div>
                            <select name="id_village" id="id_village"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <option value="">-- Pilih Desa / Kelurahan --</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <!-- Kode Pos & Status Tinggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="field-group">
                        <label for="kode_pos" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Kode Pos <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-mailbox text-sm"></i>
                            </div>
                            <input type="text" name="kode_pos" id="kode_pos" placeholder="Contoh: 46268" maxlength="6"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold tabular-nums text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 placeholder:font-normal focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="status_tinggal" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Status Tempat Tinggal <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-home-check text-sm"></i>
                            </div>
                            <select name="status_tinggal" id="status_tinggal"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <option value="">-- Status Tinggal --</option>
                                <option value="MS">Milik Sendiri</option>
                                <option value="MK">Milik Keluarga</option>
                                <option value="SK">Sewa / Kontrak</option>
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Detail Ajuan Pembiayaan -->
            <div class="bg-slate-50/60 border border-slate-200/80 rounded-xl p-4 space-y-3">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-200/80">
                    <i class="ti ti-calculator text-sm" style="color: {{ $themeColor1 }};"></i>
                    <h3 class="text-xs font-bold text-slate-700">3. Parameter Pembiayaan</h3>
                </div>

                <!-- Jenis Pembiayaan -->
                <div class="field-group">
                    <label for="kode_pembiayaan" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Jenis Pembiayaan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-category text-sm"></i>
                        </div>
                        <select name="kode_pembiayaan" id="kode_pembiayaan"
                                class="w-full h-[36px] pl-9 pr-8 text-xs font-bold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                            <option value="">-- Pilih Jenis Pembiayaan --</option>
                            @foreach ($jenis_pembiayaan as $d)
                                <option value="{{ $d->kode_pembiayaan }}" data-persentase="{{ $d->persentase }}" persentase="{{ $d->persentase }}">
                                    {{ $d->kode_pembiayaan }} - {{ $d->jenis_pembiayaan }} (Jasa: {{ $d->persentase }}%)
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Persentase & Jangka Waktu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="field-group">
                        <label for="persentase" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Jasa / Margin (%)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-percentage text-sm"></i>
                            </div>
                            <input type="number" name="persentase" id="persentase" value="0" readonly
                                   class="w-full h-[36px] pl-9 pr-8 text-xs font-bold tabular-nums text-slate-700 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed text-center focus:outline-hidden">
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 font-bold text-xs">%</div>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="jangka_waktu" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Jangka Waktu (Tenor) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                                <i class="ti ti-clock text-sm"></i>
                            </div>
                            <select name="jangka_waktu" id="jangka_waktu"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-bold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <option value="">-- Pilih Jangka Waktu --</option>
                                @for ($i = 1; $i <= 30; $i++)
                                    <option value="{{ $i }}">{{ $i }} Bulan</option>
                                @endfor
                            </select>
                            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <!-- Jumlah Pokok & Total Pengembalian -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="field-group">
                        <label for="jumlah" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Nominal Pembiayaan (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-500 font-bold text-xs z-10 transition-colors">Rp</div>
                            <input type="text" name="jumlah" id="jumlah" placeholder="0"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-bold tabular-nums text-slate-900 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition text-right">
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="jumlah_pengembalian" class="block text-[11px] font-bold text-slate-700 mb-1">
                            Total Pengembalian (Rp)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-emerald-700 font-bold text-xs z-10">Rp</div>
                            <input type="text" name="jumlah_pengembalian" id="jumlah_pengembalian" readonly value="0"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-extrabold tabular-nums text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg cursor-not-allowed text-right focus:outline-hidden">
                        </div>
                    </div>
                </div>

                <!-- Keperluan -->
                <div class="field-group">
                    <label for="keperluan" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Keperluan Pembiayaan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-file-text text-sm"></i>
                        </div>
                        <textarea name="keperluan" id="keperluan" rows="2" placeholder="Jelaskan tujuan atau keperluan penggunaan dana..."
                                  class="w-full pl-9 pr-3 py-2 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-none"></textarea>
                    </div>
                </div>

                <!-- Jaminan -->
                <div class="field-group">
                    <label for="jaminan" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Jaminan / Agunan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i class="ti ti-shield-check text-sm"></i>
                        </div>
                        <input type="text" name="jaminan" id="jaminan" placeholder="Contoh: BPKB Motor / Sertifikat / SK Pegawai..."
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-lg placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Actions -->
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button"
                data-bs-dismiss="modal"
                class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer active:scale-95">
            Batal
        </button>
        <button type="submit"
                id="btnSimpan"
                style="background-color: {{ $themeColor1 }};"
                class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Akad Pembiayaan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formPembiayaan");

        $form.find("#tanggal, #tanggal_lahir").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        if ($.fn.maskMoney) {
            $form.find("#jumlah").maskMoney({
                thousands: '.',
                decimal: ',',
                precision: 0,
                allowZero: false
            });
        }

        function formatRupiahNumber(number) {
            if (number) {
                var rupiah = "";
                var numberrev = number.toString().split("").reverse().join("");
                for (var i = 0; i < numberrev.length; i++)
                    if (i % 3 == 0) rupiah += numberrev.substr(i, 3) + ".";
                return rupiah.split("", rupiah.length - 1).reverse().join("");
            }
            return "0";
        }

        function hitungPengembalian() {
            let persentase = parseFloat($form.find("#persentase").val()) || 0;
            let rawJml = $form.find("#jumlah").val() || "0";
            let jumlah = parseInt(rawJml.replace(/\./g, '')) || 0;
            let total = jumlah + (jumlah * (persentase / 100));
            $form.find("#jumlah_pengembalian").val(formatRupiahNumber(Math.round(total)));
        }

        function clearErr(el) {
            $(el).removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('div').first().removeClass('text-rose-500').addClass('text-slate-400');
            $(el).closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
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

        $form.on('change', '#kode_pembiayaan', function() {
            let persentase = $('option:selected', this).attr('data-persentase') || $('option:selected', this).attr('persentase') || 0;
            $form.find("#persentase").val(persentase);
            hitungPengembalian();
            clearErr(this);
        });

        $form.on('keyup keydown input change blur', '#jumlah', function() {
            hitungPengembalian();
            clearErr(this);
        });

        $form.on('input change', 'input, select, textarea', function() {
            clearErr(this);
        });

        $form.find('#no_anggota').on('click', function() {
            $('#no_anggota_search').trigger('click');
        });

        $form.on('submit', function(e) {
            let $firstErr = null;
            const requiredFields = [
                { sel: '#tanggal', msg: 'Tanggal akad wajib diisi.' },
                { sel: '#no_anggota', msg: 'Silakan pilih anggota koperasi terlebih dahulu.' },
                { sel: '#nik', msg: 'NIK anggota wajib diisi.' },
                { sel: '#nama_lengkap', msg: 'Nama lengkap wajib diisi.' },
                { sel: '#tempat_lahir', msg: 'Tempat lahir wajib diisi.' },
                { sel: '#tanggal_lahir', msg: 'Tanggal lahir wajib diisi.' },
                { sel: '#jenis_kelamin', msg: 'Jenis kelamin wajib dipilih.' },
                { sel: '#pendidikan_terakhir', msg: 'Pendidikan terakhir wajib dipilih.' },
                { sel: '#status_pernikahan', msg: 'Status pernikahan wajib dipilih.' },
                { sel: '#no_hp', msg: 'No. handphone wajib diisi.' },
                { sel: '#alamat', msg: 'Alamat lengkap wajib diisi.' },
                { sel: '#id_province', msg: 'Provinsi wajib dipilih.' },
                { sel: '#id_regency', msg: 'Kabupaten / Kota wajib dipilih.' },
                { sel: '#id_district', msg: 'Kecamatan wajib dipilih.' },
                { sel: '#id_village', msg: 'Desa / Kelurahan wajib dipilih.' },
                { sel: '#kode_pos', msg: 'Kode pos wajib diisi.' },
                { sel: '#status_tinggal', msg: 'Status tempat tinggal wajib dipilih.' },
                { sel: '#kode_pembiayaan', msg: 'Jenis pembiayaan wajib dipilih.' },
                { sel: '#jangka_waktu', msg: 'Jangka waktu cicilan wajib dipilih.' },
                { sel: '#keperluan', msg: 'Keperluan pembiayaan wajib diisi.' },
                { sel: '#jaminan', msg: 'Jaminan / agunan wajib diisi.' }
            ];

            requiredFields.forEach(function(item) {
                const $el = $form.find(item.sel);
                clearErr($el);
                if (!($el.val() || '').toString().trim()) {
                    setErr($el, item.msg);
                    if (!$firstErr) $firstErr = $el;
                }
            });

            const $jumlah = $form.find('#jumlah');
            clearErr($jumlah);
            const jumlahNum = parseInt(($jumlah.val() || '0').replace(/\./g, '')) || 0;
            if (jumlahNum <= 0) {
                setErr($jumlah, 'Nominal pembiayaan wajib diisi (> Rp 0).');
                if (!$firstErr) $firstErr = $jumlah;
            }

            if ($firstErr) {
                e.preventDefault();
                if ($firstErr.is('#no_anggota')) {
                    $('#no_anggota_search').trigger('click');
                } else {
                    $firstErr.focus();
                }
                return false;
            }

            const $btn = $form.find('#btnSimpan');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan Akad...</span>
            `);
        });
    });
</script>
