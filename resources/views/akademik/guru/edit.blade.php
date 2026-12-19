@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('guru.update', Crypt::encrypt($guru->id)) }}" method="POST" id="formeditGuru" enctype="multipart/form-data" class="space-y-3.5" novalidate>
    @csrf
    @method('PUT')

    <!-- Teacher Profile Card Banner (Solid Surface) -->
    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-xl flex items-center gap-3">
        <div class="relative shrink-0">
            @if (!empty($karyawan->foto) && Storage::disk('public')->exists('photos/karyawan/' . $karyawan->foto))
                <img src="{{ getfotoKaryawan($karyawan->foto) }}" alt="{{ $karyawan->nama_lengkap }}" class="w-11 h-13 rounded-lg object-cover border border-slate-200 shadow-2xs">
            @else
                <div class="w-11 h-13 rounded-lg text-white flex items-center justify-center font-bold text-base shadow-2xs"
                     style="background-color: {{ $themeColor1 }};">
                    {{ strtoupper(substr($guru->karyawan->nama_lengkap ?? 'G', 0, 1)) }}
                </div>
            @endif
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <h4 class="text-sm font-bold text-slate-900 truncate capitalize">
                    {{ textCamelCase($guru->karyawan->nama_lengkap ?? '-') }}
                </h4>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $guru->status_aktif_ajar == 1 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                    {{ $guru->status_aktif_ajar == 1 ? 'AKTIF' : 'NON-AKTIF' }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 mt-0.5 text-[11px] text-slate-500">
                <span>NPP: <strong class="text-slate-800 font-mono">{{ $guru->npp }}</strong></span>
                <span>&bull;</span>
                <span>Unit Asal: <strong class="text-slate-700">{{ $karyawan->unit->nama_unit ?? '-' }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Grid: Unit Homebase & Jabatan Akademik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- Unit Homebase (RDM) -->
        <div class="field-group">
            <label for="kode_unit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Unit Homebase (RDM) <span class="text-rose-500 font-bold">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="ti ti-building text-base"></i>
                </div>
                <select name="kode_unit" id="kode_unit_edit" class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">-- Pilih Unit --</option>
                    @foreach ($unit as $u)
                        <option value="{{ $u->kode_unit }}" {{ $guru->kode_unit == $u->kode_unit ? 'selected' : '' }}>
                            {{ $u->nama_unit }}
                        </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                    <i class="ti ti-chevron-down text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Jabatan Akademik -->
        <div class="field-group">
            <label for="kode_jabatan_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jabatan Akademik <span class="text-rose-500 font-bold">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="ti ti-award text-base"></i>
                </div>
                <select name="kode_jabatan" id="kode_jabatan_edit" class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach ($jabatan as $j)
                        <option value="{{ $j->kode_jabatan }}" {{ $guru->kode_jabatan == $j->kode_jabatan ? 'selected' : '' }}>
                            {{ $j->nama_jabatan }}
                        </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                    <i class="ti ti-chevron-down text-sm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid: NIP & Status Mengajar -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- NIP / NUPTK / PegID -->
        <div class="field-group">
            <label for="nomor_kemenag_dinas_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                NIP / NUPTK / PegID
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="ti ti-id text-base"></i>
                </div>
                <input type="text"
                       name="nomor_kemenag_dinas"
                       id="nomor_kemenag_dinas_edit"
                       value="{{ $guru->nomor_kemenag_dinas }}"
                       placeholder="Contoh: 198501012010011001"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition">
            </div>
        </div>

        <!-- Status Mengajar -->
        <div class="field-group">
            <label for="status_aktif_ajar" class="block text-[11px] font-bold text-slate-700 mb-1">
                Status Mengajar <span class="text-rose-500 font-bold">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="ti ti-activity text-base"></i>
                </div>
                <select name="status_aktif_ajar" id="status_aktif_ajar" class="w-full h-[36px] appearance-none pl-9 pr-8 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-900/20 focus:border-emerald-900 transition cursor-pointer">
                    <option value="1" {{ $guru->status_aktif_ajar == 1 ? 'selected' : '' }}>Aktif Mengajar</option>
                    <option value="0" {{ $guru->status_aktif_ajar == 0 ? 'selected' : '' }}>Tidak Aktif / Cuti</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                    <i class="ti ti-chevron-down text-sm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Tanda Tangan (Scan Digital) -->
    <div class="field-group">
        <div class="flex items-center justify-between mb-1">
            <label class="block text-[11px] font-bold text-slate-700">
                Scan Tanda Tangan Digital (TTD)
            </label>
            @if($guru->file_ttd)
                <span class="text-[11px] font-bold text-emerald-700 flex items-center gap-1">
                    <i class="ti ti-circle-check"></i> File TTD Tersedia
                </span>
            @endif
        </div>

        <div class="border-2 border-dashed border-slate-300 hover:border-[#064e3b] rounded-xl p-3.5 text-center bg-slate-50/50 transition cursor-pointer group" onclick="$('#file_ttd_edit').click()">
            <div class="flex flex-col items-center justify-center">
                <i class="ti ti-file-certificate text-2xl mb-1 group-hover:scale-105 transition-transform" style="color: {{ $themeColor1 }};"></i>
                <p class="text-xs font-bold text-slate-700" id="ttd_filename_edit">
                    {{ $guru->file_ttd ? 'Klik untuk mengganti file TTD yang ada' : 'Klik untuk memilih file gambar TTD' }}
                </p>
                <p class="text-[10px] text-slate-400 mt-0.5">Format: PNG / JPG / JPEG (Maks. 2MB). Disarankan background transparan.</p>
            </div>
            <input type="file"
                   name="file_ttd"
                   id="file_ttd_edit"
                   class="hidden"
                   accept="image/png, image/jpeg, image/jpg"
                   onchange="previewEditTTD(this)">
        </div>

        @if($guru->file_ttd)
            <div id="existing_ttd_container" class="mt-2 p-2.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('storage/uploads/ttd_guru/' . $guru->file_ttd) }}" alt="TTD Guru" class="h-10 object-contain border border-slate-200 rounded-lg p-1 bg-white">
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">TTD Digital Saat Ini</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $guru->file_ttd }}</span>
                    </div>
                </div>
                <a href="{{ asset('storage/uploads/ttd_guru/' . $guru->file_ttd) }}" target="_blank" class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg text-xs font-bold hover:bg-blue-100 transition shadow-2xs">
                    <i class="ti ti-eye"></i> Lihat Penuh
                </a>
            </div>
        @endif

        <div id="preview_ttd_container_edit" class="hidden mt-2 p-2.5 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <img id="preview_ttd_img_edit" src="" alt="Preview TTD Baru" class="h-10 object-contain border border-emerald-200 rounded-lg p-1 bg-white">
                <div>
                    <span class="text-xs font-bold text-emerald-800 block" id="preview_ttd_name_edit">ttd_baru.png</span>
                    <span class="text-[10px] text-emerald-700 font-medium">File baru akan menggantikan TTD sebelumnya</span>
                </div>
            </div>
            <button type="button" class="px-2.5 py-1 text-rose-600 hover:bg-rose-50 rounded-lg text-xs font-bold transition flex items-center gap-1" onclick="removeEditTTD()">
                <i class="ti ti-trash"></i> Batal
            </button>
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="pt-3 border-t border-slate-200/80 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
        <button type="button" class="w-full sm:w-auto h-[34px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSubmitEditGuru"
                class="w-full sm:w-auto h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    function previewEditTTD(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_ttd_img_edit').attr('src', e.target.result);
                $('#preview_ttd_name_edit').text(file.name);
                $('#preview_ttd_container_edit').removeClass('hidden');
                $('#existing_ttd_container').addClass('hidden');
                $('#ttd_filename_edit').text(file.name);
            }
            reader.readAsDataURL(file);
        }
    }

    function removeEditTTD() {
        $('#file_ttd_edit').val('');
        $('#preview_ttd_container_edit').addClass('hidden');
        $('#existing_ttd_container').removeClass('hidden');
        $('#ttd_filename_edit').text('Klik untuk mengganti file TTD yang ada');
    }

    $(function() {
        const form = $("#formeditGuru");

        const validationRules = {
            'kode_unit': {
                required: true,
                message: 'Unit Homebase wajib dipilih'
            },
            'kode_jabatan': {
                required: true,
                message: 'Jabatan Akademik wajib dipilih'
            },
            'status_aktif_ajar': {
                required: true,
                message: 'Status Mengajar wajib dipilih'
            }
        };

        function showError(element, message) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.addClass('border-rose-500 ring-1 ring-rose-500 bg-rose-50/20')
               .removeClass('border-slate-200 focus:ring-emerald-900/20 focus:border-emerald-900');

            $el.siblings('.pointer-events-none').find('i').addClass('text-rose-500').removeClass('text-slate-400');

            $container.find('.field-error-msg').remove();
            $container.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <i class="ti ti-alert-circle text-xs shrink-0"></i>
                    <span>${message}</span>
                </p>
            `);
        }

        function clearError(element) {
            const $el = $(element);
            const $container = $el.closest('.field-group');

            $el.removeClass('border-rose-500 ring-1 ring-rose-500 bg-rose-50/20')
               .addClass('border-slate-200 focus:ring-emerald-900/20 focus:border-emerald-900');

            $el.siblings('.pointer-events-none').find('i').removeClass('text-rose-500').addClass('text-slate-400');
            $container.find('.field-error-msg').remove();
        }

        function validateField(input) {
            const name = $(input).attr('name');
            const val = $(input).val() ? $(input).val().trim() : '';
            const rule = validationRules[name];

            if (!rule) return true;

            if (rule.required && !val) {
                showError(input, rule.message);
                return false;
            }

            clearError(input);
            return true;
        }

        form.find('select, input[type="text"]').on('change input blur', function() {
            validateField(this);
        });

        form.on('submit', function(e) {
            let isValid = true;
            let firstInvalid = null;

            $.each(validationRules, function(fieldName, rule) {
                const input = form.find(`[name="${fieldName}"]`);
                if (input.length && !validateField(input[0])) {
                    isValid = false;
                    if (!firstInvalid) firstInvalid = input;
                }
            });

            if (!isValid) {
                e.preventDefault();
                if (firstInvalid) firstInvalid.focus();
                return false;
            }

            $("#btnSubmitEditGuru").prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>Memperbarui...</span>
            `);
        });
    });
</script>
