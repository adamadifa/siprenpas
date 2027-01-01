@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<form action="{{ route('agenda.update', ['id' => Crypt::encrypt($agenda->id)]) }}" id="formEditAgenda" method="POST" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    {{-- Nama Agenda --}}
    <div class="field-group">
        <label for="nama_agenda" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Agenda <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-calendar-event text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text"
                   name="nama_agenda"
                   id="nama_agenda"
                   data-label="Nama Agenda"
                   value="{{ $agenda->nama_agenda }}"
                   placeholder="Contoh: Rapat Pleno Dewan Guru & Pengasuhan"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"
                   required>
        </div>
    </div>

    {{-- Tanggal Mulai & Tanggal Selesai --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="tanggal" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tanggal Mulai <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                <input type="text"
                       name="tanggal"
                       id="tanggal"
                       data-label="Tanggal Mulai"
                       value="{{ $agenda->tanggal }}"
                       placeholder="YYYY-MM-DD"
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg tabular-nums cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"
                       required>
            </div>
        </div>

        <div class="field-group">
            <label for="tanggal_selesai" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tanggal Selesai <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar-due text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                <input type="text"
                       name="tanggal_selesai"
                       id="tanggal_selesai"
                       value="{{ $agenda->tanggal_selesai ?? $agenda->tanggal }}"
                       placeholder="YYYY-MM-DD"
                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg tabular-nums cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
    </div>

    {{-- Jam Mulai & Jam Selesai --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="jam_mulai" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jam Mulai <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <div class="relative">
                <i class="ti ti-clock text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text"
                       name="jam_mulai"
                       id="jam_mulai"
                       value="{{ $agenda->jam_mulai }}"
                       placeholder="Contoh: 08:00"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>

        <div class="field-group">
            <label for="jam_selesai" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jam Selesai <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <div class="relative">
                <i class="ti ti-clock-stop text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text"
                       name="jam_selesai"
                       id="jam_selesai"
                       value="{{ $agenda->jam_selesai }}"
                       placeholder="Contoh: 11:30"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
    </div>

    {{-- Tempat / Lokasi --}}
    <div class="field-group">
        <label for="tempat" class="block text-[11px] font-bold text-slate-700 mb-1">
            Tempat / Lokasi <span class="text-slate-400 font-normal">(Opsional)</span>
        </label>
        <div class="relative">
            <i class="ti ti-map-pin text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text"
                   name="tempat"
                   id="tempat"
                   value="{{ $agenda->tempat }}"
                   placeholder="Contoh: Aula Utama Pesantren Al Amin"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
        </div>
    </div>

    {{-- Keterangan / Catatan --}}
    <div class="field-group">
        <label for="keterangan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Keterangan &amp; Detail Agenda <span class="text-slate-400 font-normal">(Opsional)</span>
        </label>
        <textarea name="keterangan"
                  id="keterangan"
                  rows="3"
                  placeholder="Tuliskan catatan tambahan, susunan acara ringkas, atau instruksi agenda..."
                  class="w-full p-2.5 text-xs font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition resize-y">{{ $agenda->keterangan }}</textarea>
    </div>

    {{-- Modal Footer Actions --}}
    <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-2">
        <div>
            @can('agenda.delete')
                <button type="button" id="btnHapus"
                        class="w-full sm:w-auto h-[36px] px-3.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white font-bold text-xs rounded-lg border border-rose-200 transition inline-flex items-center justify-center gap-1.5 cursor-pointer">
                    <i class="ti ti-trash text-sm"></i>
                    <span>Hapus</span>
                </button>
            @endcan
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-2">
            <button type="button"
                    class="w-full sm:w-auto h-[36px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer"
                    data-bs-dismiss="modal">
                Batal
            </button>
            <button type="submit"
                    id="btnSimpan"
                    class="w-full sm:w-auto h-[36px] px-5 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer"
                    style="background-color: {{ $themeColor1 }};">
                <i class="ti ti-device-floppy text-sm"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </div>
</form>

@can('agenda.delete')
    <form id="formDeleteAgenda" action="{{ route('agenda.delete', ['id' => Crypt::encrypt($agenda->id)]) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endcan

<script>
    $(function() {
        const form = $("#formEditAgenda");

        form.find(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        @can('agenda.delete')
            $("#btnHapus").click(function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus Agenda?',
                    text: "Agenda ini akan dihapus secara permanen dari jadwal!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $("#formDeleteAgenda").submit();
                    }
                });
            });
        @endcan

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
                el.addEventListener('input', () => {
                    if (el.value.trim()) clearErr(el);
                });
                el.addEventListener('change', () => {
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

                const submitBtn = form.find('#btnSimpan');
                submitBtn.html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');
                setTimeout(function() {
                    submitBtn.prop('disabled', true);
                }, 50);
            });
        }
    });
</script>
