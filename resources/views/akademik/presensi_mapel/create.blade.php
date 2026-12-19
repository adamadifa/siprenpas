@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<div class="space-y-3.5">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="field-group">
            <label for="modal_tanggal" class="block text-[11px] font-bold text-slate-700 mb-1">
                Tanggal Pertemuan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-calendar text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="modal_tanggal" value="{{ date('Y-m-d') }}"
                    class="w-full h-[36px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition-colors flatpickr-modal cursor-pointer">
            </div>
        </div>

        <div class="field-group">
            <label for="modal_kode_unit" class="block text-[11px] font-bold text-slate-700 mb-1">
                Unit Pendidikan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-building text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select id="modal_kode_unit"
                    class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                    @if(count($units) > 1)
                        <option value="">-- Pilih Unit --</option>
                    @endif
                    @foreach ($units as $u)
                        <option value="{{ $u->kode_unit }}" {{ count($units) == 1 ? 'selected' : '' }}>
                            {{ $u->nama_unit }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <div class="field-group">
            <label for="modal_kode_kelas" class="block text-[11px] font-bold text-slate-700 mb-1">
                Kelas Santri <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-door-enter text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select id="modal_kode_kelas" {{ count($units) > 1 ? 'disabled' : '' }}
                    class="w-full h-[36px] pl-8 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer disabled:bg-slate-100 disabled:text-slate-400">
                    <option value="">-- Pilih Kelas --</option>
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
    </div>

    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
        <h5 class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
            <i class="ti ti-calendar-time text-sm" style="color: {{ $themeColor1 }};"></i>
            <span>Daftar Jadwal Pembelajaran</span>
        </h5>
        <span id="schedule-count-badge" class="hidden px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
            0 Jadwal
        </span>
    </div>

    <div id="list-jadwal-modal" class="space-y-2 max-h-[360px] overflow-y-auto pr-1">
        <div class="p-6 text-center bg-slate-50 border border-dashed border-slate-200 rounded-xl text-slate-400">
            <i class="ti ti-calendar-search text-2xl block mb-1"></i>
            <p class="text-xs font-semibold text-slate-600">Pilih Tanggal, Unit, dan Kelas</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Jadwal mata pelajaran akan otomatis muncul di sini.</p>
        </div>
    </div>
</div>

<script>
    $(function() {
        if (typeof flatpickr === 'function') {
            $('#modal_tanggal').flatpickr({
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d-m-Y",
                defaultDate: "{{ date('Y-m-d') }}",
                onChange: function() { loadJadwalModal(); }
            });
        }

        function loadJadwalModal() {
            const tanggal = $('#modal_tanggal').val();
            const kode_unit = $('#modal_kode_unit').val();
            const kode_kelas = $('#modal_kode_kelas').val();

            if (tanggal && kode_unit && kode_kelas) {
                $('#list-jadwal-modal').html(`
                    <div class="p-6 text-center bg-white">
                        <div class="w-7 h-7 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mx-auto mb-2"></div>
                        <p class="text-xs font-semibold text-slate-500">Mencari jadwal pelajaran...</p>
                    </div>
                `);

                $.ajax({
                    url: "{{ route('presensi-mapel.get-jadwal') }}",
                    type: "POST",
                    data: { _token: "{{ csrf_token() }}", tanggal: tanggal, kode_unit: kode_unit, kode_kelas: kode_kelas },
                    dataType: "json",
                    success: function(respond) {
                        let html = '';
                        if (respond && respond.length > 0) {
                            $('#schedule-count-badge').text(respond.length + ' Jadwal').removeClass('hidden');
                            respond.forEach(function(item) {
                                const mapelNama = (item.mapel && item.mapel.nama_matpel) ? item.mapel.nama_matpel : 'Mata Pelajaran';
                                const guruNama = (item.guru && item.guru.karyawan && item.guru.karyawan.nama_lengkap) ? item.guru.karyawan.nama_lengkap : ((item.guru && item.guru.nama_guru) ? item.guru.nama_guru : '-');
                                const jamMulai = item.jam_mulai ? item.jam_mulai.substring(0, 5) : '00:00';
                                const jamSelesai = item.jam_selesai ? item.jam_selesai.substring(0, 5) : '00:00';

                                const actionBtn = item.has_presensi
                                    ? `<div class="flex items-center gap-1.5">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Sudah Diisi</span>
                                            <a href="/presensi-mapel/${item.presensi_id_encrypted}/edit" class="h-[30px] px-3 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-bold inline-flex items-center gap-1 transition-colors"><i class="ti ti-edit text-xs"></i> Edit</a>
                                       </div>`
                                    : `<a href="/presensi-mapel/${item.id_encrypted}/${tanggal}/input" class="h-[30px] px-3 rounded-lg text-white text-[11px] font-bold inline-flex items-center gap-1 hover:opacity-90 transition-all" style="background-color: {{ $themeColor1 }};">Mulai Presensi <i class="ti ti-arrow-right text-xs"></i></a>`;

                                html += `
                                    <div class="p-3 bg-white border border-slate-200/80 rounded-xl hover:border-emerald-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-9 h-9 rounded-lg bg-emerald-50 border border-emerald-200/70 flex flex-col items-center justify-center shrink-0" style="color: {{ $themeColor1 }};">
                                                <span class="text-[8px] font-bold uppercase leading-none">Jam</span>
                                                <span class="text-xs font-extrabold leading-none mt-0.5">${item.jam_ke || 1}</span>
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="text-xs font-bold text-slate-800 truncate">${mapelNama}</h4>
                                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                                    <span>${guruNama}</span>
                                                    <span class="text-slate-300">&bull;</span>
                                                    <span class="font-mono font-semibold text-emerald-700">${jamMulai} - ${jamSelesai}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex justify-end shrink-0">${actionBtn}</div>
                                    </div>
                                `;
                            });
                        } else {
                            $('#schedule-count-badge').addClass('hidden');
                            html = `
                                <div class="p-6 text-center bg-amber-50/70 border border-amber-200 rounded-xl text-amber-800">
                                    <i class="ti ti-calendar-off text-2xl block mb-1"></i>
                                    <p class="text-xs font-bold">Tidak Ada Jadwal Pelajaran</p>
                                    <p class="text-[11px] text-amber-700 mt-0.5">Tidak ditemukan jadwal aktif untuk kelas ini pada hari yang dipilih.</p>
                                </div>
                            `;
                        }
                        $('#list-jadwal-modal').html(html);
                    },
                    error: function() {
                        $('#schedule-count-badge').addClass('hidden');
                        $('#list-jadwal-modal').html('<div class="p-4 text-center bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs">Terjadi kesalahan saat memuat data jadwal.</div>');
                    }
                });
            }
        }

        function loadKelasByUnit(kode_unit) {
            if (kode_unit) {
                $('#modal_kode_kelas').html('<option value="">Memuat...</option>').prop('disabled', true);
                $.ajax({
                    url: "{{ route('jadwal-pelajaran.get-data-by-unit') }}",
                    type: "POST",
                    data: { _token: "{{ csrf_token() }}", kode_unit: kode_unit },
                    success: function(res) {
                        let opt = '<option value="">-- Pilih Kelas --</option>';
                        if (res.kelas && res.kelas.length > 0) {
                            res.kelas.forEach(function(item) { opt += `<option value="${item.kode_kelas}">${item.nama_kelas}</option>`; });
                        }
                        $('#modal_kode_kelas').html(opt).prop('disabled', false);
                    }
                });
            } else {
                $('#modal_kode_kelas').html('<option value="">-- Pilih Kelas --</option>').prop('disabled', true);
            }
        }

        const initialUnit = $('#modal_kode_unit').val();
        if (initialUnit) {
            loadKelasByUnit(initialUnit);
        }

        $('#modal_kode_unit').change(function() { loadKelasByUnit($(this).val()); });
        $('#modal_kode_kelas').change(function() { loadJadwalModal(); });
    });
</script>
