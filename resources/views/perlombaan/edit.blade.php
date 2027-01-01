@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<form action="{{ route('perlombaan.update', Crypt::encrypt($perlombaan->id)) }}" id="formeditPerlombaan" method="POST" enctype="multipart/form-data" class="space-y-3 v2-validate" novalidate>
    @csrf
    @method('PUT')

    {{-- Jenis Perlombaan --}}
    <div class="field-group">
        <label for="jenis_perlombaan" class="block text-[11px] font-bold text-slate-700 mb-1">
            Jenis Perlombaan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-trophy text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" name="jenis_perlombaan" id="jenis_perlombaan" required data-label="Jenis Perlombaan"
                   value="{{ $perlombaan->jenis_perlombaan }}"
                   placeholder="Contoh: MHQ 5 Juz, Pidato Bahasa Arab..."
                   class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
        </div>
    </div>

    {{-- Jenjang Pendidikan --}}
    <div class="field-group">
        <label for="id_jenjang" class="block text-[11px] font-bold text-slate-700 mb-1">
            Jenjang Pendidikan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-school text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <select name="id_jenjang" id="id_jenjang" required data-label="Jenjang Pendidikan"
                    class="w-full h-[36px] pl-9 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                <option value="">Pilih Jenjang Pendidikan</option>
                @foreach ($jenjangPendidikan as $d)
                    <option value="{{ $d->id }}" {{ $perlombaan->id_jenjang == $d->id ? 'selected' : '' }}>
                        {{ $d->jenjang_pendidikan }}
                    </option>
                @endforeach
            </select>
            <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        </div>
    </div>

    {{-- Biaya & Contact Person --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="field-group">
            <label for="biaya_pendaftaran" class="block text-[11px] font-bold text-slate-700 mb-1">
                Biaya Pendaftaran (Rp) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-[11px] pointer-events-none">Rp</span>
                <input type="number" name="biaya_pendaftaran" id="biaya_pendaftaran" min="0" required data-label="Biaya Pendaftaran"
                       value="{{ $perlombaan->biaya_pendaftaran }}"
                       placeholder="0"
                       class="w-full h-[36px] pl-9 pr-3 text-xs text-right bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-bold tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
            <p class="text-[10px] text-slate-400 mt-1">Isi 0 jika gratis / tanpa biaya</p>
        </div>

        <div class="field-group">
            <label for="contact_person" class="block text-[11px] font-bold text-slate-700 mb-1">
                Contact Person (WhatsApp) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-brand-whatsapp text-sm text-emerald-600 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="contact_person" id="contact_person" required data-label="Contact Person"
                       value="{{ $perlombaan->contact_person }}"
                       placeholder="08123456789 (Ustadz Fauzan)"
                       class="w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium tabular-nums placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>
    </div>

    {{-- Upload Files --}}
    <div class="p-3 bg-slate-50/80 border border-slate-200/80 rounded-xl space-y-3">
        <div class="field-group">
            <label for="juknis_juklak" class="block text-[11px] font-bold text-slate-700 mb-1">
                Dokumen Juknis &amp; Juklak
            </label>
            @if ($perlombaan->juknis_juklak)
                <div class="mb-2 px-2.5 py-2 bg-white border border-slate-200 rounded-lg flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-[11px] text-slate-700 font-semibold truncate">
                        <i class="ti ti-file-text text-sm" style="color: {{ $themeColor1 }};"></i>
                        <span class="truncate">File juknis saat ini tersimpan</span>
                    </div>
                    <a href="{{ asset('storage/' . $perlombaan->juknis_juklak) }}" target="_blank"
                       class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold rounded shrink-0 inline-flex items-center gap-1 transition">
                        <i class="ti ti-download text-xs"></i>
                        <span>Unduh</span>
                    </a>
                </div>
            @endif
            <input type="file" name="juknis_juklak" id="juknis_juklak" accept=".pdf,.doc,.docx"
                   class="w-full text-[11px] text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-slate-200/80 file:text-slate-700 hover:file:bg-slate-300/80 border border-slate-200 rounded-lg bg-white transition cursor-pointer">
            <p class="text-[10px] text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengubah dokumen.</p>
        </div>

        <div class="field-group">
            <label for="thumbnail" class="block text-[11px] font-bold text-slate-700 mb-1">
                Poster / Banner Thumbnail
            </label>
            <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                   class="w-full text-[11px] text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-slate-200/80 file:text-slate-700 hover:file:bg-slate-300/80 border border-slate-200 rounded-lg bg-white transition cursor-pointer">
            <p class="text-[10px] text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>

            <div class="flex items-center gap-3 mt-2">
                @if ($perlombaan->thumbnail)
                    <div id="current-thumbnail-box">
                        <span class="text-[10px] font-semibold text-slate-500 block mb-1">Saat Ini:</span>
                        <div class="p-1 bg-white border border-slate-200 rounded-lg shadow-xs inline-block">
                            <img src="{{ asset('storage/' . $perlombaan->thumbnail) }}" alt="Thumbnail" class="h-20 w-auto rounded object-cover">
                        </div>
                    </div>
                @endif
                <div id="thumbnail-preview" class="hidden">
                    <span class="text-[10px] font-semibold text-emerald-600 block mb-1">Ganti Dengan:</span>
                    <div class="p-1 bg-white border border-emerald-200 rounded-lg shadow-xs inline-block">
                        <img id="img-preview" src="" alt="Preview Baru" class="h-20 w-auto rounded object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Footer --}}
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button"
                class="h-[36px] px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition cursor-pointer"
                data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" id="btnSimpanEditLomba"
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

        const formEl = document.getElementById('formeditPerlombaan');
        if (formEl) {
            formEl.querySelectorAll('[required]').forEach(el => {
                const evt = el.tagName === 'SELECT' ? 'change' : 'input';
                el.addEventListener(evt, () => {
                    if (el.value.toString().trim() !== '') clearErr(el);
                });
            });

            formEl.addEventListener('submit', function(e) {
                let firstInvalid = null;
                formEl.querySelectorAll('[required]').forEach(el => {
                    if (el.value.toString().trim() === '') {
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

                const btn = $('#btnSimpanEditLomba');
                btn.html('<div class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div> <span>Menyimpan...</span>');
                setTimeout(() => btn.prop('disabled', true), 50);
            });
        }

        $("#thumbnail").change(function(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $("#img-preview").attr('src', e.target.result);
                    $("#thumbnail-preview").removeClass('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                $("#thumbnail-preview").addClass('hidden');
                $("#img-preview").attr('src', '');
            }
        });
    });
</script>
