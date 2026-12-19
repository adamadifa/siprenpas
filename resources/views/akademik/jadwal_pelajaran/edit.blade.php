@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="{{ route('jadwal-pelajaran.update', Crypt::encrypt($jadwal->id)) }}" id="formeditJadwal" method="POST" autocomplete="off" novalidate>
    @csrf
    @method('PUT')
    <div class="space-y-3">
        <div class="field-group">
            <label for="edit_kode_unit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Unit Pendidikan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-building text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="kode_unit" id="edit_kode_unit"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    @foreach ($units as $unit)
                        <option value="{{ $unit->kode_unit }}" {{ $jadwal->kode_unit == $unit->kode_unit ? 'selected' : '' }}>
                            {{ $unit->nama_unit }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="edit_kode_kelas" class="block text-[11px] font-bold text-slate-700 mb-1">
                Kelas <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-door-enter text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="kode_kelas" id="edit_kode_kelas"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->kode_kelas }}" {{ $jadwal->kode_kelas == $k->kode_kelas ? 'selected' : '' }}>
                            {{ $k->nama_kelas }} ({{ $k->unit->nama_unit ?? '-' }})
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="edit_semester" class="block text-[11px] font-bold text-slate-700 mb-1">
                Semester <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="semester" id="edit_semester"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    <option value="1" {{ $jadwal->semester == 1 ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                    <option value="2" {{ $jadwal->semester == 2 ? 'selected' : '' }}>Semester 2 (Genap)</option>
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="edit_mata_pelajaran_id" class="block text-[11px] font-bold text-slate-700 mb-1">
                Mata Pelajaran <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-book text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="mata_pelajaran_id" id="edit_mata_pelajaran_id"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach ($mapels as $mapel)
                        <option value="{{ $mapel->id }}" {{ $jadwal->mata_pelajaran_id == $mapel->id ? 'selected' : '' }}>
                            {{ is_null($mapel->parent_id) ? '● ' : '↳ ' }}{{ $mapel->nama_matpel }} (Kelompok {{ $mapel->kelompok }})
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="edit_guru_id" class="block text-[11px] font-bold text-slate-700 mb-1">
                Guru Pengampu <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-user-check text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="guru_id" id="edit_guru_id"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    <option value="">-- Pilih Guru Pengampu --</option>
                    @foreach ($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ $jadwal->guru_id == $guru->id ? 'selected' : '' }}>
                            {{ $guru->nama_guru }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="edit_hari" class="block text-[11px] font-bold text-slate-700 mb-1">
                Hari <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar-event text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="hari" id="edit_hari"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Ahad'] as $day)
                        <option value="{{ $day }}" {{ $jadwal->hari == $day ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="edit_jam_ke" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jam Ke- <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-list-numbers text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="number" id="edit_jam_ke" name="jam_ke" value="{{ $jadwal->jam_ke }}" min="1" placeholder="1"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>
        </div>

        <div class="field-group">
            <label for="edit_jam_mulai" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jam Mulai <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-clock-hour-4 text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="edit_jam_mulai" name="jam_mulai" value="{{ date('H:i', strtotime($jadwal->jam_mulai)) }}" placeholder="07:30"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>
        </div>

        <div class="field-group">
            <label for="edit_jam_selesai" class="block text-[11px] font-bold text-slate-700 mb-1">
                Jam Selesai <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-clock-hour-9 text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="edit_jam_selesai" name="jam_selesai" value="{{ date('H:i', strtotime($jadwal->jam_selesai)) }}" placeholder="08:30"
                    class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>
        </div>
    </div>

    <div class="pt-3 mt-4 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" data-bs-dismiss="modal"
            class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnUpdateJadwal"
            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $("#formeditJadwal");

        if (typeof $.fn.mask === 'function') {
            $form.find('#edit_jam_mulai, #edit_jam_selesai').mask('00:00');
        }

        $form.find("#edit_kode_unit").on('change', function() {
            const kode_unit = $(this).val();
            if (kode_unit) {
                $form.find("#edit_kode_kelas").html('<option value="">Memuat...</option>').prop('disabled', true);
                $form.find("#edit_mata_pelajaran_id").html('<option value="">Memuat...</option>').prop('disabled', true);
                $form.find("#edit_guru_id").html('<option value="">Memuat...</option>').prop('disabled', true);

                $.ajax({
                    url: "{{ route('jadwal-pelajaran.get-data-by-unit') }}",
                    type: "POST",
                    data: { _token: "{{ csrf_token() }}", kode_unit: kode_unit },
                    dataType: "json",
                    success: function(data) {
                        if (data.status === 'success') {
                            let kelasOptions = '<option value="">-- Pilih Kelas --</option>';
                            $.each(data.kelas, function(k, v) { kelasOptions += `<option value="${v.kode_kelas}">${v.nama_kelas}</option>`; });
                            $form.find("#edit_kode_kelas").html(kelasOptions).prop('disabled', false);

                            let mapelOptions = '<option value="">-- Pilih Mata Pelajaran --</option>';
                            $.each(data.mapel, function(k, v) {
                                const prefix = v.parent_id == null ? '● ' : '↳ ';
                                mapelOptions += `<option value="${v.id}">${prefix}${v.nama_matpel} (Kelompok ${v.kelompok})</option>`;
                            });
                            $form.find("#edit_mata_pelajaran_id").html(mapelOptions).prop('disabled', false);

                            let guruOptions = '<option value="">-- Pilih Guru Pengampu --</option>';
                            $.each(data.guru, function(k, v) { guruOptions += `<option value="${v.id}">${v.nama_guru}</option>`; });
                            $form.find("#edit_guru_id").html(guruOptions).prop('disabled', false);
                        }
                    },
                    error: function() {
                        $form.find("#edit_kode_kelas").html('<option value="">-- Pilih Kelas --</option>').prop('disabled', false);
                        $form.find("#edit_mata_pelajaran_id").html('<option value="">-- Pilih Mata Pelajaran --</option>').prop('disabled', false);
                        $form.find("#edit_guru_id").html('<option value="">-- Pilih Guru Pengampu --</option>').prop('disabled', false);
                    }
                });
            }
        });

        const rules = {
            'kode_unit': 'Unit Pendidikan wajib dipilih.',
            'kode_kelas': 'Kelas wajib dipilih.',
            'semester': 'Semester wajib dipilih.',
            'mata_pelajaran_id': 'Mata Pelajaran wajib dipilih.',
            'guru_id': 'Guru Pengampu wajib dipilih.',
            'hari': 'Hari wajib dipilih.',
            'jam_ke': 'Jam ke wajib diisi.',
            'jam_mulai': 'Jam mulai wajib diisi.',
            'jam_selesai': 'Jam selesai wajib diisi.'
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

            const $btn = $form.find('#btnUpdateJadwal');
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
