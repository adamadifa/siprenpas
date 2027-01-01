@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<form action="{{ route('pendaftarangottalent.update', Crypt::encrypt($pendaftaranGotTalent->id)) }}"
    id="formeditPendaftaranGotTalent" method="POST" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    {{-- Biodata Header Section --}}
    <div class="p-3 rounded-xl border flex items-center justify-between gap-3"
         style="background-color: {{ $themeColor1 }}10; border-color: {{ $themeColor1 }}25;">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm shrink-0"
                 style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-edit"></i>
            </div>
            <div>
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Perbarui Data Peserta</h4>
                <p class="text-[11px] text-slate-500">Edit biodata dan pilihan cabang perlombaan peserta</p>
            </div>
        </div>
        <span class="px-2.5 py-1 bg-white rounded-lg text-xs font-bold border border-slate-200 tabular-nums shrink-0"
              style="color: {{ $themeColor1 }};">
            {{ $pendaftaranGotTalent->nomor_register }}
        </span>
    </div>

    {{-- Nama Lengkap --}}
    <div class="field-group">
        <label for="nama_lengkap" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Lengkap <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-user text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required data-label="Nama Lengkap"
                   value="{{ $pendaftaranGotTalent->nama_lengkap }}"
                   placeholder="Masukkan nama lengkap peserta..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
        </div>
    </div>

    {{-- Tempat & Tanggal Lahir --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="tempat_lahir" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tempat Lahir <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-map-pin text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="tempat_lahir" name="tempat_lahir" required data-label="Tempat Lahir"
                       value="{{ $pendaftaranGotTalent->tempat_lahir }}"
                       placeholder="Kota kelahiran..."
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
        <div class="field-group">
            <label for="tanggal_lahir" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tanggal Lahir <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                <input type="text" id="tanggal_lahir" name="tanggal_lahir" required data-label="Tanggal Lahir"
                       value="{{ $pendaftaranGotTalent->tanggal_lahir }}"
                       placeholder="YYYY-MM-DD"
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg tabular-nums placeholder-slate-400 cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
    </div>

    {{-- Jenjang Pendidikan & Asal Sekolah --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="id_jenjang" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jenjang Pendidikan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-school text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select id="id_jenjang" name="id_jenjang" required data-label="Jenjang Pendidikan"
                        class="w-full h-[36px] pl-9 pr-8 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                    <option value="">Pilih Jenjang</option>
                    @foreach ($jenjangPendidikan as $d)
                        <option value="{{ $d->id }}" {{ $pendaftaranGotTalent->id_jenjang == $d->id ? 'selected' : '' }}>
                            {{ $d->jenjang_pendidikan }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
        <div class="field-group">
            <label for="asal_sekolah" class="block text-[11px] font-bold text-slate-700 mb-1">
                Asal Sekolah / Madrasah <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-building-community text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="asal_sekolah" name="asal_sekolah" required data-label="Asal Sekolah"
                       value="{{ $pendaftaranGotTalent->asal_sekolah }}"
                       placeholder="Nama sekolah asal..."
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
    </div>

    {{-- Kontak & Email --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="no_hp" class="block text-[11px] font-bold text-slate-700 mb-1">
                No. HP / WhatsApp <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-brand-whatsapp text-sm text-emerald-600 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="no_hp" name="no_hp" required data-label="No. HP / WhatsApp"
                       value="{{ $pendaftaranGotTalent->no_hp }}"
                       placeholder="081234567890"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg tabular-nums placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
        <div class="field-group">
            <label for="email" class="block text-[11px] font-bold text-slate-700 mb-1">
                Email Aktif <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-mail text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="email" id="email" name="email" required data-label="Email"
                       value="{{ $pendaftaranGotTalent->email }}"
                       placeholder="peserta@domain.com"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
    </div>

    {{-- Alamat Sekolah & Rumah --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="alamat_sekolah" class="block text-[11px] font-bold text-slate-700 mb-1">
                Alamat Sekolah <span class="text-rose-500">*</span>
            </label>
            <textarea id="alamat_sekolah" name="alamat_sekolah" rows="2" required data-label="Alamat Sekolah"
                      placeholder="Alamat lengkap asal sekolah..."
                      class="w-full p-2.5 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">{{ $pendaftaranGotTalent->alamat_sekolah }}</textarea>
        </div>
        <div class="field-group">
            <label for="alamat_rumah" class="block text-[11px] font-bold text-slate-700 mb-1">
                Alamat Rumah / Domisili <span class="text-rose-500">*</span>
            </label>
            <textarea id="alamat_rumah" name="alamat_rumah" rows="2" required data-label="Alamat Rumah"
                      placeholder="Alamat lengkap tempat tinggal..."
                      class="w-full p-2.5 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">{{ $pendaftaranGotTalent->alamat_rumah }}</textarea>
        </div>
    </div>

    {{-- Pilihan Cabang Perlombaan --}}
    <div class="p-3.5 bg-slate-50 border border-slate-200/90 rounded-xl space-y-2.5" id="container-perlombaan-edit">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="ti ti-trophy text-sm" style="color: {{ $themeColor1 }};"></i>
                <span>Pilihan Cabang Perlombaan <span class="text-rose-500">*</span></span>
            </span>
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-md"
                  style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                Pilih minimal 1 lomba
            </span>
        </div>

        @if ($perlombaan && $perlombaan->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto pr-1">
                @foreach ($perlombaan as $lomba)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-lg cursor-pointer transition group has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/50">
                        <input type="checkbox" name="perlombaan[]" value="{{ $lomba->id }}" id="perlombaan_{{ $lomba->id }}"
                               {{ in_array($lomba->id, $selectedPerlombaan ?? []) ? 'checked' : '' }}
                               class="w-4 h-4 accent-emerald-600 rounded border-slate-300 cursor-pointer shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-bold text-slate-800 truncate">
                                {{ $lomba->jenis_perlombaan }}
                            </div>
                            <div class="flex items-center gap-1.5 mt-0.5 text-[10px]">
                                <span class="text-indigo-600 font-semibold">
                                    {{ $lomba->jenjangPendidikan->jenjang_pendidikan ?? '-' }}
                                </span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="font-bold text-slate-700 tabular-nums">
                                    {{ !empty($lomba->biaya_pendaftaran) ? 'Rp ' . formatRupiah($lomba->biaya_pendaftaran) : 'Gratis' }}
                                </span>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Belum ada data cabang perlombaan yang tersedia.</p>
        @endif
    </div>

    {{-- Actions Footer --}}
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button"
                class="h-[36px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer"
                data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnUpdatePendaftaran"
                class="h-[36px] px-5 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formeditPendaftaranGotTalent");

        if (typeof flatpickr !== 'undefined') {
            form.find(".flatpickr-date").flatpickr({
                dateFormat: "Y-m-d",
                allowInput: false
            });
        }

        function setErr(el, msg) {
            const group = el.closest('.field-group');
            if (!group) return;
            el.classList.add('border-rose-400', 'focus:border-rose-500', 'focus:ring-rose-500/20');
            el.classList.remove('border-slate-200', 'focus:border-emerald-500', 'focus:ring-emerald-500/20');
            let err = group.querySelector('.field-error-msg');
            if (!err) {
                err = document.createElement('p');
                err.className = 'field-error-msg text-[11px] font-medium text-rose-500 mt-1 flex items-center gap-1';
                group.appendChild(err);
            }
            err.innerHTML = '<i class="ti ti-alert-circle text-xs shrink-0"></i><span>' + msg + '</span>';
        }

        function clearErr(el) {
            const group = el.closest('.field-group');
            if (!group) return;
            el.classList.remove('border-rose-400', 'focus:border-rose-500', 'focus:ring-rose-500/20');
            el.classList.add('border-slate-200', 'focus:border-emerald-500', 'focus:ring-emerald-500/20');
            const err = group.querySelector('.field-error-msg');
            if (err) err.remove();
        }

        const formEl = form[0];
        if (formEl) {
            formEl.querySelectorAll('[required]').forEach(el => {
                const evt = el.tagName === 'SELECT' ? 'change' : 'input';
                el.addEventListener(evt, () => {
                    if (el.value.trim()) clearErr(el);
                });
            });

            formEl.addEventListener('submit', function(e) {
                let firstInvalid = null;

                formEl.querySelectorAll('[required]').forEach(el => {
                    const val = el.value.trim();
                    const label = el.dataset.label || 'Field';
                    if (!val) {
                        setErr(el, label + ' wajib diisi.');
                        if (!firstInvalid) firstInvalid = el;
                    } else if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                        setErr(el, 'Format email tidak valid.');
                        if (!firstInvalid) firstInvalid = el;
                    } else {
                        clearErr(el);
                    }
                });

                const checkedLomba = form.find('input[name="perlombaan[]"]:checked').length;
                const $lombaContainer = form.find('#container-perlombaan-edit');
                $lombaContainer.find('.field-error-msg').remove();

                if (checkedLomba === 0) {
                    $lombaContainer.addClass('border-rose-400 ring-2 ring-rose-500/20').removeClass('border-slate-200/90');
                    $lombaContainer.append(`
                        <p class="field-error-msg text-[11px] font-medium text-rose-500 mt-2 flex items-center gap-1">
                            <i class="ti ti-alert-circle text-xs shrink-0"></i>
                            <span>Pilihan Cabang Perlombaan wajib dipilih minimal 1.</span>
                        </p>
                    `);
                    if (!firstInvalid) firstInvalid = $lombaContainer[0];
                } else {
                    $lombaContainer.removeClass('border-rose-400 ring-2 ring-rose-500/20').addClass('border-slate-200/90');
                }

                if (firstInvalid) {
                    e.preventDefault();
                    if (typeof firstInvalid.focus === 'function') firstInvalid.focus();
                    return;
                }

                const submitBtn = form.find('#btnUpdatePendaftaran');
                submitBtn.html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');
                setTimeout(() => submitBtn.prop('disabled', true), 50);
            });
        }

        form.on('change', 'input[name="perlombaan[]"]', function() {
            if (form.find('input[name="perlombaan[]"]:checked').length > 0) {
                const $lombaContainer = form.find('#container-perlombaan-edit');
                $lombaContainer.removeClass('border-rose-400 ring-2 ring-rose-500/20').addClass('border-slate-200/90');
                $lombaContainer.find('.field-error-msg').remove();
            }
        });
    });
</script>
