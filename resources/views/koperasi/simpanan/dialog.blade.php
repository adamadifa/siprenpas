<x-modal-form id="savingDialog" :size="isset($width) ? 'modal-lg' : 'modal-md'"
    show="savingContent" title="" icon="ti ti-vault" />
<style>
    #savingDialog .select2-container--default .select2-selection--single {
        height: 36px !important;
        border-radius: 0.5rem !important;
        border: 1px solid #e2e8f0 !important;
        padding-left: 2rem !important;
        display: flex !important;
        align-items: center !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
    }
    #savingDialog .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 34px !important;
        display: none !important;
    }
</style>
@push('myscript')
<script>
(() => {
    const dialog = document.querySelector('#savingDialog');
    const body = dialog.querySelector('#savingContent');
    const owner = document.createElement('div');
    owner.className = 'mb-3 px-3 py-2 rounded-lg bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-700 flex items-center gap-2';
    owner.innerHTML = `<i class="ti ti-user text-slate-400"></i><span>${@js($owner)}</span>`;
    body.before(owner);
    dialog.setAttribute('aria-labelledby', 'myModalLabelsavingDialog');
    let pending;
    $(dialog).on('hidePrevented.bs.modal', () => {
        dialog.querySelector('.modal-content').animate([{scale: 1}, {scale: 1.015}, {scale: 1}], 150);
    });
    $(dialog).on('hidden.bs.modal', () => {
        pending?.abort();
        body.querySelector('.flatpickr-date')?._flatpickr?.destroy();
        const select = body.querySelector('.select2-hidden-accessible');
        if (select) $(select).select2('destroy');
        body.replaceChildren();
    });

    document.querySelectorAll('[data-dialog-title]').forEach(button => {
        button.onclick = async () => {
            dialog.querySelector('.modal-title').textContent = button.dataset.dialogTitle;
            body.innerHTML = `<div class="p-3 rounded-lg bg-slate-50 border border-slate-200/80 text-xs text-slate-700">${button.dataset.note || 'Tidak ada keterangan.'}</div>`;
            $(dialog).modal('show');
            if (!button.dataset.url) return;
            body.innerHTML = `<div class="py-8 text-center text-xs text-slate-500 font-semibold">Memuat data...</div>`;
            pending = new AbortController();
            try {
                const response = await fetch(button.dataset.url, {
                    signal: pending.signal, headers: {'X-Requested-With': 'XMLHttpRequest'}
                });
                if (!response.ok || response.redirected) throw new Error();
                body.innerHTML = await response.text();
                const form = body.querySelector('#formSimpanan');
                if (form) initTransaction(form);
            } catch (error) {
                if (error.name !== 'AbortError') body.innerHTML = `<div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-700">Data gagal dimuat. Tutup jendela dan coba lagi.</div>`;
            }
        };
    });

    function initTransaction(form) {
        const date = form.elements.tanggal;
        if (typeof flatpickr !== 'undefined') {
            flatpickr(date, {dateFormat: 'Y-m-d', disableMobile: true});
        }
        const kind = form.elements.kode_simpanan;
        if (window.jQuery?.fn.select2) {
            $(kind).select2({dropdownParent: $(dialog), width: '100%'})
                .on('select2:select', () => validate(kind));
        }
        const amount = form.elements.jumlah;
        amount.oninput = () => {
            const digits = amount.value.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
            amount.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        };
        function clearErr(el) {
            const $el = $(el);
            $el.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $el.next('.select2-container').find('.select2-selection').removeClass('!border-rose-500 !ring-1 !ring-rose-500');
            $el.closest('.relative').find('i, svg').first().removeClass('text-rose-500').addClass('text-slate-400');
            $el.closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            const $el = $(el);
            $el.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $el.next('.select2-container').find('.select2-selection').addClass('!border-rose-500 !ring-1 !ring-rose-500');
            $el.closest('.relative').find('i, svg').first().removeClass('text-slate-400').addClass('text-rose-500');
            const $g = $el.closest('.field-group');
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

        const fields = [...form.querySelectorAll('[required]')];
        function validate(field) {
            const valid = field.value.trim() && (field !== amount || /[1-9]/.test(field.value));
            const group = field.closest('.field-group');
            const msg = group?.dataset.errorMsg || 'Field ini wajib diisi.';
            field.setAttribute('aria-invalid', valid ? 'false' : 'true');
            if (valid) {
                clearErr(field);
            } else {
                setErr(field, msg);
            }
            return !!valid;
        }
        fields.forEach(field => {
            field.onblur = field.onchange = () => validate(field);
            field.addEventListener('input', () => validate(field));
        });
        form.onsubmit = event => {
            const invalid = fields.filter(field => !validate(field));
            if (invalid.length) {
                event.preventDefault();
                if (invalid[0] === kind && kind.classList.contains('select2-hidden-accessible')) {
                    $(kind).select2('open');
                } else {
                    invalid[0].focus();
                }
                return;
            }
            const submit = form.querySelector('[type=submit]');
            submit.disabled = true;
            submit.classList.add('opacity-75', 'cursor-not-allowed', 'pointer-events-none');
            submit.innerHTML = `
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `;
        };
    }
})();
</script>
@endpush
