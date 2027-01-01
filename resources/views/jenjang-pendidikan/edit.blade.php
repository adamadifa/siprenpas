@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<form action="{{ route('jenjang-pendidikan.update', Crypt::encrypt($jenjangPendidikan->id)) }}" id="formeditJenjangPendidikan" method="POST" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    <div class="field-group">
        <label for="jenjang_pendidikan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Jenjang Pendidikan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-stairs text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text"
                   id="jenjang_pendidikan"
                   name="jenjang_pendidikan"
                   required
                   data-label="Nama Jenjang Pendidikan"
                   value="{{ $jenjangPendidikan->jenjang_pendidikan }}"
                   placeholder="Contoh: SD / MI, SMP / MTs, SMA / MA, Umum..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
        </div>
        <p class="text-[10px] text-slate-400 mt-1">Klasifikasi tingkatan pendidikan peserta untuk kategori lomba.</p>
    </div>

    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button"
                class="h-[36px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer"
                data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnUpdateJenjang"
                class="h-[36px] px-5 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer"
                style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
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

        const formEl = document.getElementById('formeditJenjangPendidikan');
        if (formEl) {
            formEl.querySelectorAll('[required]').forEach(el => {
                el.addEventListener('input', () => {
                    if (el.value.trim()) clearErr(el);
                });
            });

            formEl.addEventListener('submit', function(e) {
                let firstInvalid = null;
                formEl.querySelectorAll('[required]').forEach(el => {
                    if (!el.value.trim()) {
                        const label = el.dataset.label || 'Field';
                        setErr(el, label + ' wajib diisi.');
                        if (!firstInvalid) firstInvalid = el;
                    } else {
                        clearErr(el);
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                    return;
                }

                const btn = $('#btnUpdateJenjang');
                btn.html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');
                setTimeout(() => btn.prop('disabled', true), 50);
            });
        }
    });
</script>
