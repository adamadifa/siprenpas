<form id="formPembiayaan" action="{{ route('pembiayaan.store') }}" method="POST" class="space-y-5" novalidate>
    @csrf

    <!-- Top Banner Info -->
    <div class="p-3.5 sm:p-4 bg-emerald-50/90 border border-emerald-200 text-emerald-900 rounded-xl flex items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-base font-bold shadow-2xs shrink-0">
                <i class="ti ti-cash-banknote"></i>
            </div>
            <div>
                <div class="text-xs sm:text-sm font-bold text-emerald-950">Formulir Akad Pembiayaan Koperasi</div>
                <div class="text-[11px] text-emerald-700">Pilih anggota terlebih dahulu, kemudian tentukan jenis pembiayaan dan jangka waktu cicilan.</div>
            </div>
        </div>
        <span class="hidden sm:inline-flex px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-emerald-600 text-white shadow-2xs">
            Akad Baru
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        
        <!-- ================= LEFT COLUMN: DATA ANGGOTA & AKAD ================= -->
        <div class="space-y-4">
            
            <!-- Section Akad & Anggota -->
            <div class="bg-slate-50/80 border border-slate-200/90 rounded-xl p-4 sm:p-5 space-y-3.5">
                <div class="flex items-center gap-2.5 pb-2.5 border-b border-slate-200/80">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold shadow-2xs">
                        <i class="ti ti-user-check"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 leading-tight">1. Identitas Akad & Anggota</h3>
                        <p class="text-[11px] text-slate-500">Pilih anggota dan periksa data identitas pemohon</p>
                    </div>
                </div>

                <!-- No. Akad & Tanggal Akad -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-barcode text-sm text-slate-400"></i>
                            <span>No. Akad</span>
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="ti ti-barcode text-base"></i>
                            </div>
                            <input type="text" 
                                   name="no_akad" 
                                   id="no_akad" 
                                   value="(Otomatis Dibuat Sistem)" 
                                   readonly 
                                   class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm font-bold font-mono text-slate-500 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="tanggal" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-calendar text-sm text-slate-400"></i>
                            <span>Tanggal Akad <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 z-10">
                                <i class="ti ti-calendar text-base"></i>
                            </div>
                            <input type="text" 
                                   name="tanggal" 
                                   id="tanggal" 
                                   value="{{ date('Y-m-d') }}" 
                                   placeholder="Pilih Tanggal Akad..."
                                   class="flatpickr-date w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" 
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Cari Anggota -->
                <div class="space-y-1">
                    <label for="no_anggota" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                        <i class="ti ti-users text-sm text-slate-400"></i>
                        <span>Anggota Koperasi <span class="text-rose-500 font-bold">*</span></span>
                    </label>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="ti ti-id text-base"></i>
                            </div>
                            <input type="text" 
                                   name="no_anggota" 
                                   id="no_anggota" 
                                   readonly 
                                   placeholder="Klik tombol cari untuk memilih anggota..." 
                                   class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm font-bold font-mono text-slate-800 bg-slate-50 border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs cursor-pointer focus:outline-hidden"
                                   required>
                        </div>
                        <button type="button" 
                                id="no_anggota_search" 
                                class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs transition inline-flex items-center gap-1.5 shrink-0 shadow-xs cursor-pointer active:scale-95">
                            <i class="ti ti-search text-sm"></i>
                            <span>Cari Anggota</span>
                        </button>
                    </div>
                </div>

                <!-- NIK & Nama Lengkap -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="nik" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-credit-card text-sm text-slate-400"></i>
                            <span>Nomor Identitas (NIK) <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <input type="text" 
                               name="nik" 
                               id="nik" 
                               placeholder="NIK Anggota..." 
                               class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" 
                               required>
                    </div>

                    <div class="space-y-1">
                        <label for="nama_lengkap" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-user text-sm text-slate-400"></i>
                            <span>Nama Lengkap <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <input type="text" 
                               name="nama_lengkap" 
                               id="nama_lengkap" 
                               placeholder="Nama lengkap anggota..." 
                               class="w-full px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" 
                               required>
                    </div>
                </div>

                <!-- Tempat & Tanggal Lahir -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="tempat_lahir" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-map-pin text-sm text-slate-400"></i>
                            <span>Tempat Lahir <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <input type="text" 
                               name="tempat_lahir" 
                               id="tempat_lahir" 
                               placeholder="Tempat lahir..." 
                               class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" 
                               required>
                    </div>

                    <div class="space-y-1">
                        <label for="tanggal_lahir" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-calendar text-sm text-slate-400"></i>
                            <span>Tanggal Lahir <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <input type="text" 
                               name="tanggal_lahir" 
                               id="tanggal_lahir" 
                               placeholder="YYYY-MM-DD" 
                               class="flatpickr-date w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" 
                               required>
                    </div>
                </div>

                <!-- Jenis Kelamin & Pendidikan Terakhir -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="jenis_kelamin" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-gender-intergender text-sm text-slate-400"></i>
                            <span>Jenis Kelamin <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki - Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label for="pendidikan_terakhir" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-school text-sm text-slate-400"></i>
                            <span>Pendidikan Terakhir <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <select name="pendidikan_terakhir" id="pendidikan_terakhir" class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Pilih Pendidikan --</option>
                            @foreach ($pendidikan ?? ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $p)
                                <option value="{{ $p }}">{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Status Pernikahan & Jumlah Tanggungan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="status_pernikahan" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-heart-handshake text-sm text-slate-400"></i>
                            <span>Status Pernikahan <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <select name="status_pernikahan" id="status_pernikahan" class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Status Pernikahan --</option>
                            <option value="M">Menikah</option>
                            <option value="BM">Belum Menikah</option>
                            <option value="JD">Janda / Duda</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label for="jml_tanggungan" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-users-group text-sm text-slate-400"></i>
                            <span>Jumlah Tanggungan</span>
                        </label>
                        <input type="number" 
                               name="jml_tanggungan" 
                               id="jml_tanggungan" 
                               value="0" 
                               min="0"
                               class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    </div>
                </div>

                <!-- Pasangan (Nama & Pekerjaan) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="nama_pasangan" class="block text-xs font-semibold text-slate-600">Nama Pasangan</label>
                        <input type="text" name="nama_pasangan" id="nama_pasangan" placeholder="Nama suami / istri..." class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    </div>

                    <div class="space-y-1">
                        <label for="pekerjaan_pasangan" class="block text-xs font-semibold text-slate-600">Pekerjaan Pasangan</label>
                        <input type="text" name="pekerjaan_pasangan" id="pekerjaan_pasangan" placeholder="Pekerjaan pasangan..." class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    </div>
                </div>

                <!-- Nama Ibu, Saudara, No. HP -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div class="space-y-1">
                        <label for="nama_ibu" class="block text-xs font-semibold text-slate-600">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu" id="nama_ibu" placeholder="Nama ibu kandung..." class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    </div>

                    <div class="space-y-1">
                        <label for="nama_saudara" class="block text-xs font-semibold text-slate-600">Nama Saudara</label>
                        <input type="text" name="nama_saudara" id="nama_saudara" placeholder="Nama saudara tidak serumah..." class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                    </div>

                    <div class="space-y-1">
                        <label for="no_hp" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-phone text-sm text-slate-400"></i>
                            <span>No. Handphone <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <input type="text" name="no_hp" id="no_hp" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" required>
                    </div>
                </div>

            </div>

        </div>

        <!-- ================= RIGHT COLUMN: ALAMAT & AJUAN PEMBIAYAAN ================= -->
        <div class="space-y-4">
            
            <!-- Section Alamat & Wilayah -->
            <div class="bg-slate-50/80 border border-slate-200/90 rounded-xl p-4 sm:p-5 space-y-3.5">
                <div class="flex items-center gap-2.5 pb-2.5 border-b border-slate-200/80">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold shadow-2xs">
                        <i class="ti ti-map-pin"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 leading-tight">2. Alamat & Tempat Tinggal</h3>
                        <p class="text-[11px] text-slate-500">Informasi domisili tempat tinggal pemohon pembiayaan</p>
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="alamat" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                        <i class="ti ti-map-pin text-sm text-slate-400"></i>
                        <span>Alamat Lengkap <span class="text-rose-500 font-bold">*</span></span>
                    </label>
                    <textarea name="alamat" id="alamat" rows="2" placeholder="Nama jalan, RT/RW, nomor rumah..." class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition resize-none" required></textarea>
                </div>

                <!-- Provinsi & Kabupaten/Kota -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="id_province" class="block text-xs font-semibold text-slate-600">Provinsi <span class="text-rose-500 font-bold">*</span></label>
                        <select name="id_province" id="id_province" class="select2Provinsi w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach ($provinsi as $p)
                                <option value="{{ $p->id }}">{{ strtoupper($p->name) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label for="id_regency" class="block text-xs font-semibold text-slate-600">Kabupaten / Kota <span class="text-rose-500 font-bold">*</span></label>
                        <select name="id_regency" id="id_regency" class="select2Regency w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Pilih Kabupaten / Kota --</option>
                        </select>
                    </div>
                </div>

                <!-- Kecamatan & Desa/Kelurahan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="id_district" class="block text-xs font-semibold text-slate-600">Kecamatan <span class="text-rose-500 font-bold">*</span></label>
                        <select name="id_district" id="id_district" class="select2District w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Pilih Kecamatan --</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label for="id_village" class="block text-xs font-semibold text-slate-600">Desa / Kelurahan <span class="text-rose-500 font-bold">*</span></label>
                        <select name="id_village" id="id_village" class="select2Village w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Pilih Desa / Kelurahan --</option>
                        </select>
                    </div>
                </div>

                <!-- Kode Pos & Status Tinggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="kode_pos" class="block text-xs font-semibold text-slate-600">Kode Pos <span class="text-rose-500 font-bold">*</span></label>
                        <input type="text" name="kode_pos" id="kode_pos" placeholder="Contoh: 46268" maxlength="6" class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" required>
                    </div>

                    <div class="space-y-1">
                        <label for="status_tinggal" class="block text-xs font-semibold text-slate-600">Status Tempat Tinggal <span class="text-rose-500 font-bold">*</span></label>
                        <select name="status_tinggal" id="status_tinggal" class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Status Tinggal --</option>
                            <option value="MS">Milik Sendiri</option>
                            <option value="MK">Milik Keluarga</option>
                            <option value="SK">Sewa / Kontrak</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section Detail Ajuan Pembiayaan -->
            <div class="bg-slate-50/80 border border-slate-200/90 rounded-xl p-4 sm:p-5 space-y-3.5">
                <div class="flex items-center gap-2.5 pb-2.5 border-b border-slate-200/80">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold shadow-2xs">
                        <i class="ti ti-calculator"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 leading-tight">3. Parameter Pembiayaan</h3>
                        <p class="text-[11px] text-slate-500">Tentukan nominal pinjaman, jasa bagi hasil, dan jangka waktu</p>
                    </div>
                </div>

                <!-- Jenis Pembiayaan -->
                <div class="space-y-1">
                    <label for="kode_pembiayaan" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                        <i class="ti ti-category text-sm text-slate-400"></i>
                        <span>Jenis Pembiayaan <span class="text-rose-500 font-bold">*</span></span>
                    </label>
                    <select name="kode_pembiayaan" id="kode_pembiayaan" class="w-full px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                        <option value="">-- Pilih Jenis Pembiayaan --</option>
                        @foreach ($jenis_pembiayaan as $d)
                            <option value="{{ $d->kode_pembiayaan }}" data-persentase="{{ $d->persentase }}" persentase="{{ $d->persentase }}">
                                {{ $d->kode_pembiayaan }} - {{ $d->jenis_pembiayaan }} (Jasa: {{ $d->persentase }}%)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Persentase & Jangka Waktu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="persentase" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-percentage text-sm text-slate-400"></i>
                            <span>Jasa / Margin (%) <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="persentase" 
                                   id="persentase" 
                                   value="0" 
                                   readonly 
                                   class="w-full px-3.5 py-2 text-xs sm:text-sm font-bold font-mono text-slate-700 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed text-center">
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 font-bold text-xs">%</div>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="jangka_waktu" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-clock text-sm text-slate-400"></i>
                            <span>Jangka Waktu (Tenor) <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <select name="jangka_waktu" id="jangka_waktu" class="w-full px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-800 bg-white border border-slate-300 rounded-lg shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition cursor-pointer" required>
                            <option value="">-- Pilih Jangka Waktu --</option>
                            @for ($i = 1; $i <= 30; $i++)
                                <option value="{{ $i }}">{{ $i }} Bulan</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <!-- Jumlah Pokok & Total Pengembalian -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="jumlah" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-cash text-sm text-slate-400"></i>
                            <span>Nominal Pembiayaan (Rp) <span class="text-rose-500 font-bold">*</span></span>
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-emerald-700 font-bold text-xs sm:text-sm">Rp</div>
                            <input type="text" 
                                   name="jumlah" 
                                   id="jumlah" 
                                   placeholder="0" 
                                   class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm font-bold font-mono text-slate-900 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-right" 
                                   required>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="jumlah_pengembalian" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                            <i class="ti ti-receipt text-sm text-slate-400"></i>
                            <span>Total Pengembalian (Rp)</span>
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-emerald-800 font-bold text-xs sm:text-sm">Rp</div>
                            <input type="text" 
                                   name="jumlah_pengembalian" 
                                   id="jumlah_pengembalian" 
                                   readonly 
                                   value="0" 
                                   placeholder="0" 
                                   class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm font-black font-mono text-emerald-800 bg-emerald-50/70 border border-emerald-200 rounded-lg cursor-not-allowed text-right">
                        </div>
                    </div>
                </div>

                <!-- Keperluan -->
                <div class="space-y-1">
                    <label for="keperluan" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                        <i class="ti ti-file-text text-sm text-slate-400"></i>
                        <span>Keperluan Pembiayaan <span class="text-rose-500 font-bold">*</span></span>
                    </label>
                    <textarea name="keperluan" id="keperluan" rows="2" placeholder="Jelaskan tujuan atau keperluan penggunaan dana pembiayaan..." class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition resize-none" required></textarea>
                </div>

                <!-- Jaminan (Collateral text input, NOT datepicker) -->
                <div class="space-y-1">
                    <label for="jaminan" class="block text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                        <i class="ti ti-shield-check text-sm text-slate-400"></i>
                        <span>Jaminan / Agunan <span class="text-rose-500 font-bold">*</span></span>
                    </label>
                    <input type="text" 
                           name="jaminan" 
                           id="jaminan" 
                           placeholder="Contoh: BPKB Motor Honda Beat 2022 / Sertifikat Tanah AJB / SK Pegawai..." 
                           class="w-full px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-white border border-slate-300 rounded-lg placeholder-slate-400 shadow-2xs focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition" 
                           required>
                </div>

            </div>

            <!-- Submit Button Card -->
            <div class="pt-2">
                <button type="submit" 
                        id="btnSimpan" 
                        class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs sm:text-sm shadow-md hover:shadow-lg transition-all active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer">
                    <i class="ti ti-device-floppy text-base"></i>
                    <span>Simpan Akad Pembiayaan</span>
                </button>
            </div>

        </div>

    </div>
</form>

<script>
    $(function() {
        // Flatpickr init for dates
        $("#formPembiayaan #tanggal").flatpickr({
            dateFormat: "Y-m-d"
        });
        $("#formPembiayaan #tanggal_lahir").flatpickr({
            dateFormat: "Y-m-d"
        });

        // Mask money init
        if ($.fn.maskMoney) {
            $("#formPembiayaan #jumlah").maskMoney({
                thousands: '.',
                decimal: ',',
                precision: 0,
                allowZero: false
            });
        }

        // Calculation of pengembalian
        function hitungPengembalian() {
            const form = $("#formPembiayaan");
            let persentase = parseFloat(form.find("#persentase").val()) || 0;
            let rawJml = form.find("#jumlah").val() || "0";
            let jumlah = parseInt(rawJml.replace(/\./g, '')) || 0;
            let total = jumlah + (jumlah * (persentase / 100));
            form.find("#jumlah_pengembalian").val(formatRupiahNumber(Math.round(total)));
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

        // Event listener for kode_pembiayaan
        $("#formPembiayaan").on('change', '#kode_pembiayaan', function() {
            let persentase = $('option:selected', this).attr('data-persentase') || $('option:selected', this).attr('persentase') || 0;
            $("#formPembiayaan #persentase").val(persentase);
            hitungPengembalian();
        });

        // Event listener for nominal jumlah input
        $("#formPembiayaan").on('keyup keydown input change blur', '#jumlah', function() {
            hitungPengembalian();
        });

        // Form Submit Validation
        $("#formPembiayaan").on('submit', function(e) {
            const form = $(this);
            const no_anggota = form.find('#no_anggota').val();
            
            if (!no_anggota) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Anggota Terlebih Dahulu',
                    text: 'Silakan klik tombol "Cari Anggota" untuk memilih anggota pemohon pembiayaan.',
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            const kode_pembiayaan = form.find('#kode_pembiayaan').val();
            if (!kode_pembiayaan) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Jenis Pembiayaan Belum Dipilih',
                    text: 'Silakan pilih Jenis Pembiayaan.',
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'OK'
                });
                form.find('#kode_pembiayaan').focus();
                return false;
            }

            const jangka_waktu = form.find('#jangka_waktu').val();
            if (!jangka_waktu) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Jangka Waktu Belum Dipilih',
                    text: 'Silakan pilih Jangka Waktu (tenor cicilan).',
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'OK'
                });
                form.find('#jangka_waktu').focus();
                return false;
            }

            const rawJml = form.find('#jumlah').val() || "0";
            const jumlah = parseInt(rawJml.replace(/\./g, '')) || 0;
            if (jumlah <= 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Nominal Pembiayaan Kosong',
                    text: 'Silakan masukkan nominal jumlah pembiayaan yang valid.',
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'OK'
                });
                form.find('#jumlah').focus();
                return false;
            }

            const jaminan = form.find('#jaminan').val();
            if (!jaminan || !jaminan.trim()) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Jaminan / Agunan Belum Diisi',
                    text: 'Silakan isi jaminan atau agunan pembiayaan.',
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'OK'
                });
                form.find('#jaminan').focus();
                return false;
            }

            const keperluan = form.find('#keperluan').val();
            if (!keperluan || !keperluan.trim()) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Keperluan Pembiayaan Belum Diisi',
                    text: 'Silakan isi tujuan atau keperluan pembiayaan.',
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'OK'
                });
                form.find('#keperluan').focus();
                return false;
            }

            // Show submit spinner
            const btn = form.find('#btnSimpan');
            btn.prop('disabled', true).html(`
                <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>Menyimpan Akad...</span>
            `);
        });
    });
</script>
