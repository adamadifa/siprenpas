@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('kelas.update', Crypt::encrypt($kelas->kode_kelas)) }}" id="formeditKelas" method="POST" autocomplete="off" novalidate>
    @csrf
    @method('PUT')
    <div class="space-y-3">
        <div class="field-group">
            <label for="nama_kelas_edit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Nama Kelas <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-door-enter text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="nama_kelas_edit" name="nama_kelas" value="{{ $kelas->nama_kelas }}"
                    placeholder="Contoh: A / B / VII-A / 10 IPA 1"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="field-group">
                <label for="kode_unit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Jenjang / Unit <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ti ti-building text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <select name="kode_unit" id="kode_unit"
                        class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                        <option value="">-- Pilih Unit --</option>
                        @foreach ($unit as $u)
                            <option value="{{ $u->kode_unit }}" {{ $kelas->kode_unit == $u->kode_unit ? 'selected' : '' }}>
                                {{ strtoupper($u->nama_unit) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <div class="field-group">
                <label for="tingkat" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Tingkat Kelas <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ti ti-chart-bar text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <select name="tingkat" id="tingkat"
                        class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                        <option value="">-- Pilih Tingkat --</option>
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </div>

        <div class="field-group" id="wali_kelas_group">
            <label for="guru_id" class="block text-[11px] font-bold text-slate-700 mb-1">
                Wali Kelas (Opsional)
            </label>
            <div class="relative">
                <i class="ti ti-user-check text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="guru_id" id="guru_id"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    <option value="">-- Pilih Wali Kelas --</option>
                    @foreach ($gurus as $g)
                        <option value="{{ $g->id }}" {{ $kelas->guru_id == $g->id ? 'selected' : '' }}>
                            {{ $g->nama_guru }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
    </div>

    <div class="pt-3 mt-4 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" data-bs-dismiss="modal"
            class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnUpdateKelas"
            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formeditKelas");
        const rules = {
            'nama_kelas': 'Nama Kelas wajib diisi.',
            'kode_unit': 'Unit Pendidikan wajib dipilih.',
            'tingkat': 'Tingkat Kelas wajib dipilih.'
        };

        function clearErr(el) {
            $(el).removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('i, svg').first().removeClass('text-rose-500').addClass('text-slate-400');
            $(el).closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            $(el).addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('i, svg').first().removeClass('text-slate-400').addClass('text-rose-500');
            const $g = $(el).closest('.field-group');
            $g.find('.field-error-msg').remove();
            $g.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>${msg}</span>
                </p>
            `);
        }

        $form.find('input, select').on('input change select2:select', function() {
            clearErr(this);
        });

        $form.on('submit', function(e) {
            let $firstErr = null;
            Object.keys(rules).forEach(function(name) {
                const $el = $form.find(`[name="${name}"]`);
                if ($el.length && !String($el.val() || '').trim()) {
                    setErr($el, rules[name]);
                    if (!$firstErr) $firstErr = $el;
                }
            });

            if ($firstErr) {
                e.preventDefault();
                $firstErr.focus();
                return false;
            }

            const $btn = $form.find('#btnUpdateKelas');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>
