@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('mata-pelajaran.update', Crypt::encrypt($matapelajaran->id)) }}" id="formeditMatpel" method="POST" autocomplete="off" novalidate>
    @csrf
    @method('PUT')
    <div class="space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="field-group">
                <label for="kode_unit_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Unit Pendidikan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ti ti-building text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <select name="kode_unit" id="kode_unit_edit"
                        class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                        <option value="">-- Pilih Unit Pendidikan --</option>
                        @foreach ($units as $u)
                            <option value="{{ $u->kode_unit }}" {{ $matapelajaran->kode_unit == $u->kode_unit ? 'selected' : '' }}>
                                {{ $u->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <div class="field-group">
                <label for="kode_matpel_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Kode Mata Pelajaran
                </label>
                <div class="relative">
                    <i class="ti ti-lock text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="kode_matpel_edit" name="kode_matpel" value="{{ $matapelajaran->kode_matpel }}" readonly
                        class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 bg-slate-100 text-xs font-mono font-bold uppercase text-slate-500 cursor-not-allowed focus:outline-none">
                </div>
            </div>
        </div>

        <div class="field-group">
            <label for="nama_matpel_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Nama Mata Pelajaran <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-book text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="nama_matpel_edit" name="nama_matpel" value="{{ $matapelajaran->nama_matpel }}"
                    placeholder="Contoh: Matematika / Bahasa Arab / Fiqih"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="field-group">
                <label for="kelompok_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Kelompok Kurikulum <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ti ti-category text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <select name="kelompok" id="kelompok_edit"
                        class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                        <option value="">-- Pilih Kelompok --</option>
                        <option value="A" {{ $matapelajaran->kelompok == 'A' ? 'selected' : '' }}>Kelompok A (Wajib Nasional / Umum)</option>
                        <option value="B" {{ $matapelajaran->kelompok == 'B' ? 'selected' : '' }}>Kelompok B (Muatan Lokal / Khas)</option>
                        <option value="C" {{ $matapelajaran->kelompok == 'C' ? 'selected' : '' }}>Kelompok C (Peminatan / Kepesantrenan)</option>
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <div class="field-group">
                <label for="urutan_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Urutan Tampil di Rapor <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ti ti-list-numbers text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="number" id="urutan_edit" name="urutan" value="{{ $matapelajaran->urutan }}" min="1"
                        class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
            </div>
        </div>

        <div class="field-group">
            <label for="parent_id_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Mata Pelajaran Induk (Parent)
            </label>
            <div class="relative">
                <i class="ti ti-corner-down-right text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="parent_id" id="parent_id_edit"
                    class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    <option value="">-- Tidak Ada (Jadikan Mapel Utama) --</option>
                    @foreach ($parents as $p)
                        <option value="{{ $p->id }}" {{ $matapelajaran->parent_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_matpel }} (Kelompok {{ $p->kelompok }} - {{ $p->unit->nama_unit ?? 'Semua Unit' }})
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="pt-1">
            <div class="p-2.5 bg-slate-50/80 border border-slate-200/80 rounded-lg flex items-center justify-between gap-3">
                <div>
                    <span class="block text-xs font-bold text-slate-700">Status Keaktifan Mapel</span>
                    <span class="block text-[11px] text-slate-500">Mapel aktif akan muncul pada jadwal pelajaran dan penilaian rapor.</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="aktif" value="1" class="sr-only peer" {{ $matapelajaran->aktif ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>
        </div>
    </div>

    <div class="pt-3 mt-4 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" data-bs-dismiss="modal"
            class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnUpdateMatpel"
            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const form = $("#formeditMatpel");
        const rules = {
            'kode_unit': 'Unit Pendidikan wajib dipilih.',
            'nama_matpel': 'Nama Mata Pelajaran wajib diisi.',
            'kelompok': 'Kelompok Kurikulum wajib dipilih.',
            'urutan': 'Urutan tampil wajib diisi.'
        };

        function clearErr(el) {
            el.removeClass('border-rose-500');
            el.closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            clearErr(el);
            el.addClass('border-rose-500');
            el.closest('.field-group').append(`<p class="field-error-msg text-[11px] text-rose-500 font-medium mt-1">${msg}</p>`);
        }

        form.find('input, select').on('input change', function() {
            clearErr($(this));
        });

        form.on('submit', function(e) {
            let valid = true;
            Object.keys(rules).forEach(function(name) {
                const el = form.find(`[name="${name}"]`);
                if (el.length && !String(el.val() || '').trim()) {
                    setErr(el, rules[name]);
                    valid = false;
                }
            });

            if (!valid) {
                e.preventDefault();
                return false;
            }

            $("#btnUpdateMatpel").prop('disabled', true).html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
        });
    });
</script>
