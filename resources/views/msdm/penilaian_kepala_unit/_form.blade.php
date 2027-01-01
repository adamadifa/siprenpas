@php
    $isEdit = isset($penilaian);
    $selectedSkor = old('skor', $existingSkor ?? []);
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<div class="space-y-4" style="--pku-theme: {{ $themeColor1 }};">

    {{-- 1. STICKY LIVE REKAP BAR --}}
    <div class="sticky top-2 z-20 text-white rounded-xl px-4 py-2.5 shadow-md flex flex-wrap items-center justify-between gap-3"
         style="background-color: {{ $themeColor1 }};">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center text-sm shrink-0 border border-white/15">
                <i class="ti ti-calculator"></i>
            </div>
            <div>
                <div class="text-[11px] text-white/80 font-medium leading-tight tabular-nums">Progres &amp; Kalkulasi Nilai (32 &times; 5 = 160)</div>
                <div class="flex items-center gap-2 text-xs font-bold mt-0.5 tabular-nums">
                    <span>Terisi: <span id="top-progress" class="text-amber-300">0 / 32</span></span>
                    <span class="text-white/40">|</span>
                    <span>Skor: <span id="top-total-skor" class="text-white">0</span> / 160</span>
                    <span class="text-white/40">|</span>
                    <span>Nilai Akhir: <span id="top-nilai-akhir" class="text-amber-300 font-extrabold">0.00%</span></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span id="top-kategori" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white/15 border border-white/20 text-white">
                Belum Lengkap
            </span>
            <button type="submit"
                    class="h-[34px] px-3.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-amber-950 font-extrabold text-xs shadow-xs transition cursor-pointer inline-flex items-center gap-1.5">
                <i class="ti ti-device-floppy text-sm"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Angket' }}</span>
            </button>
        </div>
    </div>

    {{-- 2. IDENTITAS & PERIODE PENILAIAN --}}
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                     style="background-color: {{ $themeColor1 }}15; color: {{ $themeColor1 }};">
                    <i class="ti ti-user-check text-base"></i>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800 tracking-tight">Identitas Kepala Unit &amp; Periode</h3>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Format Penilaian Administrasi Kepala Sekolah / Madrasah</p>
                </div>
            </div>
        </div>

        <div class="p-4 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                {{-- Pilih Karyawan --}}
                <div class="lg:col-span-4 field-group">
                    <label for="pilih_karyawan" class="block text-[11px] font-bold text-slate-700 mb-1">Ambil dari Data Karyawan</label>
                    <div class="relative">
                        <select id="pilih_karyawan"
                                class="w-full h-[36px] pl-3 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-700 font-medium appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                            <option value="">-- Pilih Pegawai (Opsional) --</option>
                            @foreach($karyawan as $k)
                                <option value="{{ $k->npp }}"
                                        data-nama="{{ $k->nama_lengkap }}"
                                        data-unit="{{ $k->kode_unit }}"
                                        {{ old('npp', $penilaian->npp ?? '') == $k->npp ? 'selected' : '' }}>
                                    {{ $k->nama_lengkap }} ({{ $k->npp }}) - {{ $k->nama_unit ?? $k->kode_unit }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                {{-- Nama Kepala --}}
                <div class="lg:col-span-4 field-group">
                    <label for="nama_kepala" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Nama Kepala Unit <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="nama_kepala"
                           id="nama_kepala"
                           value="{{ old('nama_kepala', $penilaian->nama_kepala ?? '') }}"
                           placeholder="Nama lengkap &amp; gelar kepala..."
                           required
                           data-label="Nama Kepala Unit"
                           class="w-full h-[36px] px-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                {{-- NPP --}}
                <div class="lg:col-span-2 field-group">
                    <label for="npp_input" class="block text-[11px] font-bold text-slate-700 mb-1">NPP</label>
                    <input type="text"
                           name="npp"
                           id="npp_input"
                           value="{{ old('npp', $penilaian->npp ?? '') }}"
                           placeholder="NPP"
                           class="w-full h-[36px] px-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>

                {{-- Unit --}}
                <div class="lg:col-span-2 field-group">
                    <label for="kode_unit_input" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Unit <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="kode_unit" id="kode_unit_input" required data-label="Unit"
                                class="w-full h-[36px] pl-3 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                            <option value="">Pilih Unit</option>
                            @foreach($units as $u)
                                <option value="{{ $u->kode_unit }}" {{ old('kode_unit', $penilaian->kode_unit ?? '') == $u->kode_unit ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-12 gap-3 pt-2 border-t border-slate-100">
                {{-- Semester --}}
                <div class="lg:col-span-2 field-group">
                    <label for="semester_input" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Semester <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="semester" id="semester_input" required data-label="Semester"
                                class="w-full h-[36px] pl-3 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                            <option value="Ganjil" {{ old('semester', $penilaian->semester ?? 'Ganjil') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ old('semester', $penilaian->semester ?? '') == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                {{-- Tahun Ajaran --}}
                <div class="lg:col-span-3 field-group">
                    <label for="kode_ta_input" class="block text-[11px] font-bold text-slate-700 mb-1">Tahun Ajaran</label>
                    <div class="relative">
                        <select name="kode_ta" id="kode_ta_input"
                                class="w-full h-[36px] pl-3 pr-8 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold tabular-nums appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                            <option value="">-- Tahun Ajaran --</option>
                            @foreach($tahunajaran as $ta)
                                <option value="{{ $ta->kode_ta }}" {{ old('kode_ta', $penilaian->kode_ta ?? ($taAktif->kode_ta ?? '')) == $ta->kode_ta ? 'selected' : '' }}>
                                    {{ $ta->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-xs text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                {{-- Hari dan Tanggal --}}
                <div class="lg:col-span-3 field-group">
                    <label for="tanggal_penilaian_input" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Tanggal Penilaian <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="ti ti-calendar text-sm text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                        <input type="text"
                               name="tanggal_penilaian"
                               id="tanggal_penilaian_input"
                               value="{{ old('tanggal_penilaian', $penilaian->tanggal_penilaian ?? date('Y-m-d')) }}"
                               required
                               data-label="Tanggal Penilaian"
                               placeholder="Pilih tanggal"
                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold tabular-nums cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                    </div>
                </div>

                {{-- Legend Kriteria Compact --}}
                <div class="sm:col-span-3 lg:col-span-4 flex items-end">
                    <div class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200/80 text-[10.5px] text-slate-700 leading-snug">
                        <span class="font-bold block text-slate-800 mb-0.5">Skala Penilaian:</span>
                        <div class="flex flex-wrap gap-x-2 gap-y-0.5 text-slate-600 font-medium tabular-nums">
                            <span><strong>1</strong>=Sgt Kurang</span>
                            <span><strong>2</strong>=Kurang</span>
                            <span><strong>3</strong>=Cukup</span>
                            <span><strong>4</strong>=Baik</span>
                            <span><strong>5</strong>=Sgt Baik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. ANGKET 32 BUTIR PENILAIAN --}}
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 text-white flex flex-wrap items-center justify-between gap-2" style="background-color: {{ $themeColor1 }};">
            <div class="flex items-center gap-2">
                <i class="ti ti-list-numbers text-sm"></i>
                <h3 class="text-xs sm:text-sm font-bold tracking-tight">Instrumen Angket Administrasi (32 Aspek)</h3>
            </div>
            <div class="flex items-center gap-2 text-[11px] tabular-nums">
                <span class="text-white/80">Status:</span>
                <span id="badge-progress" class="px-2 py-0.5 rounded-full font-bold bg-white/15 text-white border border-white/20">0 / 32</span>
            </div>
        </div>

        <div id="angket-error-banner" class="hidden mx-4 mt-3 p-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
            <i class="ti ti-alert-circle text-sm shrink-0"></i>
            <span id="angket-error-text">Harap lengkapi skor untuk seluruh 32 aspek penilaian.</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="text-white text-[10.5px] font-bold uppercase tracking-wider border-t border-white/10" style="background-color: {{ $themeColor1 }};">
                    <tr>
                        <th class="py-2.5 px-3 w-11 text-center">No</th>
                        <th class="py-2.5 px-3">Administrasi yang Dinilai</th>
                        @for($s = 1; $s <= 5; $s++)
                            <th class="py-2.5 px-1.5 w-16 sm:w-20 text-center tabular-nums" title="{{ $kriteria[$s]['label'] }} ({{ $kriteria[$s]['desc'] }})">
                                <div>{{ $s }}</div>
                                <div class="text-[9px] font-medium text-white/80 normal-case truncate">{{ $kriteria[$s]['label'] }}</div>
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($aspek as $no => $namaAspek)
                        @php
                            $val = (int) ($selectedSkor[$no] ?? 0);
                        @endphp
                        <tr class="even:bg-slate-50/50 hover:bg-slate-50 transition-colors" data-row="{{ $no }}">
                            <td class="py-2 px-3 text-center">
                                <span class="row-num inline-flex w-6 h-6 rounded-md items-center justify-center text-[11px] font-bold tabular-nums {{ $val > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $no }}
                                </span>
                            </td>
                            <td class="py-2 px-3 font-medium text-slate-800 text-xs leading-snug">
                                {{ $namaAspek }}
                            </td>
                            @for($s = 1; $s <= 5; $s++)
                                <td class="py-1.5 px-1 text-center">
                                    <label class="inline-flex items-center justify-center cursor-pointer" title="{{ $s }} - {{ $kriteria[$s]['label'] }} ({{ $kriteria[$s]['desc'] }})">
                                        <input type="radio"
                                               name="skor[{{ $no }}]"
                                               value="{{ $s }}"
                                               class="skor-radio peer sr-only"
                                               data-row="{{ $no }}"
                                               {{ $val === $s ? 'checked' : '' }}
                                               required>
                                        <span class="w-8 h-7 sm:w-9 sm:h-7 rounded-lg border border-slate-200 bg-white text-slate-500 font-bold text-xs tabular-nums flex items-center justify-center transition-all peer-checked:bg-[var(--pku-theme)] peer-checked:text-white peer-checked:border-[var(--pku-theme)] peer-checked:shadow-xs hover:border-slate-400 hover:bg-slate-50">
                                            {{ $s }}
                                        </span>
                                    </label>
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-[11px] font-bold text-slate-700 tabular-nums">
                    <tr>
                        <td colspan="2" class="py-2.5 px-3.5 text-right">Jumlah Pilihan (Skor) per Kolom</td>
                        @for($s = 1; $s <= 5; $s++)
                            <td class="py-2.5 px-1.5 text-center">
                                <span id="col-count-{{ $s }}" class="inline-block px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-800">0</span>
                                <span id="col-sum-{{ $s }}" class="block text-[10px] text-slate-400 font-normal mt-0.5">(0)</span>
                            </td>
                        @endfor
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- 4. PENANDATANGAN, CATATAN & AKSI --}}
    <div class="bg-white border border-slate-200/90 rounded-xl p-4 shadow-xs space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            {{-- Kiri: 3 Penandatangan + Catatan --}}
            <div class="lg:col-span-8 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Sekretaris Pesantren</label>
                        <input type="text" name="sekretaris_pesantren"
                               value="{{ old('sekretaris_pesantren', $penilaian->sekretaris_pesantren ?? 'Edin Kholidin, M.Si') }}"
                               class="w-full h-[36px] px-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Supervisor / Kabid Pendidikan</label>
                        <input type="text" name="kabid_pendidikan"
                               value="{{ old('kabid_pendidikan', $penilaian->kabid_pendidikan ?? 'Heru Pamungkas, S.Si') }}"
                               class="w-full h-[36px] px-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Kabid MSDM</label>
                        <input type="text" name="kabid_msdm"
                               value="{{ old('kabid_msdm', $penilaian->kabid_msdm ?? 'Ani Iriani, S.Pd') }}"
                               class="w-full h-[36px] px-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Catatan / Rekomendasi MSDM (Opsional)</label>
                    <input type="text" name="catatan"
                           value="{{ old('catatan', $penilaian->catatan ?? '') }}"
                           placeholder="Tuliskan catatan supervisi atau tindak lanjut jika ada..."
                           class="w-full h-[36px] px-3 text-xs bg-slate-50/70 border border-slate-200 rounded-lg text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                </div>
            </div>

            {{-- Kanan: Ringkasan & Tombol Submit --}}
            <div class="lg:col-span-4 bg-slate-50 border border-slate-200/80 rounded-xl p-3.5 space-y-3">
                <div class="flex items-center justify-between text-xs tabular-nums">
                    <span class="text-slate-500 font-semibold">Total Skor:</span>
                    <span class="font-extrabold text-slate-900"><span id="live-total-skor">0</span> / 160</span>
                </div>
                <div class="flex items-center justify-between text-xs tabular-nums">
                    <span class="text-slate-500 font-semibold">Nilai Akhir:</span>
                    <span class="font-extrabold text-sm" style="color: {{ $themeColor1 }};"><span id="live-nilai-akhir">0.00</span>% <span id="live-kategori" class="text-[11px] font-bold text-slate-500 ml-1">(Belum Lengkap)</span></span>
                </div>
                <div class="pt-2 border-t border-slate-200/80 flex items-center justify-end gap-2">
                    <a href="{{ route('penilaiankepalaunit.index') }}"
                       class="h-[36px] px-3.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold text-xs inline-flex items-center transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="flex-1 h-[36px] px-4 rounded-lg text-white font-bold text-xs shadow-xs hover:opacity-90 transition cursor-pointer inline-flex items-center justify-center gap-1.5"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-device-floppy text-sm"></i>
                        <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Angket' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

@push('myscript')
<script>
    $(function () {
        $(".flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: false
        });

        function updateLiveScore() {
            let totalSkor = 0;
            let filled = 0;
            const colCounts = {1: 0, 2: 0, 3: 0, 4: 0, 5: 0};

            $('.skor-radio:checked').each(function () {
                const val = parseInt($(this).val(), 10) || 0;
                const rowNo = $(this).data('row');
                totalSkor += val;
                filled++;
                if (colCounts[val] !== undefined) {
                    colCounts[val]++;
                }
                $(`tr[data-row="${rowNo}"]`)
                    .removeClass('bg-rose-50/70')
                    .find('.row-num')
                    .removeClass('bg-slate-100 bg-rose-100 text-slate-500 text-rose-700')
                    .addClass('bg-emerald-100 text-emerald-700');
            });

            if (filled === 32) {
                $('#angket-error-banner').addClass('hidden');
            }

            for (let s = 1; s <= 5; s++) {
                $('#col-count-' + s).text(colCounts[s]);
                $('#col-sum-' + s).text('(' + (colCounts[s] * s) + ')');
            }

            const nilaiAkhir = (totalSkor / 160) * 100;
            $('#badge-progress, #top-progress').text(filled + ' / 32');
            $('#live-total-skor, #top-total-skor').text(totalSkor);
            $('#live-nilai-akhir').text(nilaiAkhir.toFixed(2));
            $('#top-nilai-akhir').text(nilaiAkhir.toFixed(2) + '%');

            let kategori = 'Belum Lengkap';
            if (filled === 32) {
                if (nilaiAkhir >= 90) kategori = 'Sangat Baik';
                else if (nilaiAkhir >= 80) kategori = 'Baik';
                else if (nilaiAkhir >= 70) kategori = 'Cukup';
                else if (nilaiAkhir >= 60) kategori = 'Kurang';
                else kategori = 'Sangat Kurang';
            }
            $('#top-kategori').text(kategori);
            $('#live-kategori').text('(' + kategori + ')');
        }

        $(document).on('change', '.skor-radio', updateLiveScore);

        $('#pilih_karyawan').on('change', function () {
            const opt = $(this).find('option:selected');
            const npp = $(this).val();
            const nama = opt.data('nama') || '';
            const unit = opt.data('unit') || '';

            if (npp) {
                $('#npp_input').val(npp);
                $('#nama_kepala').val(nama).trigger('input');
                if (unit) {
                    $('#kode_unit_input').val(unit).trigger('change');
                }
            }
        });

        // V2 inline validation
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

        const form = document.querySelector('form.v2-validate');
        if (form) {
            form.querySelectorAll('.field-group [required]').forEach(el => {
                const evt = el.tagName === 'SELECT' ? 'change' : 'input';
                el.addEventListener(evt, () => {
                    if (el.value.trim()) clearErr(el);
                });
            });

            form.addEventListener('submit', function (e) {
                let firstInvalid = null;

                form.querySelectorAll('.field-group [required]').forEach(el => {
                    if (!el.value.trim()) {
                        const label = el.dataset.label || 'Field';
                        setErr(el, label + ' wajib diisi.');
                        if (!firstInvalid) firstInvalid = el;
                    } else {
                        clearErr(el);
                    }
                });

                let missingRow = null;
                let missingCount = 0;
                $('tr[data-row]').each(function () {
                    const rowNo = $(this).data('row');
                    if (!$(`input[name="skor[${rowNo}]"]:checked`).length) {
                        missingCount++;
                        $(this).addClass('bg-rose-50/70');
                        $(this).find('.row-num').removeClass('bg-slate-100 text-slate-500').addClass('bg-rose-100 text-rose-700');
                        if (!missingRow) missingRow = this;
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                    return;
                }

                if (missingRow) {
                    e.preventDefault();
                    $('#angket-error-text').text(`Masih ada ${missingCount} aspek penilaian yang belum diberi skor.`);
                    $('#angket-error-banner').removeClass('hidden');
                    missingRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }

        updateLiveScore();
    });
</script>
@endpush
