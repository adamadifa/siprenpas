@php
    $isEdit = isset($penilaian);
    $selectedSkor = old('skor', $existingSkor ?? []);
@endphp

<div class="space-y-4">

    <!-- ================= 1. STICKY LIVE REKAP BAR ================= -->
    <div class="sticky top-2 z-20 bg-emerald-900/95 backdrop-blur-md text-white rounded-xl px-4 py-2.5 shadow-md border border-emerald-700/60 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center text-sm shrink-0 border border-white/15">
                <i class="ti ti-calculator"></i>
            </div>
            <div>
                <div class="text-[11px] text-emerald-200 font-medium leading-tight">Progres & Kalkulasi Nilai (32 × 5 = 160)</div>
                <div class="flex items-center gap-2 text-xs font-bold mt-0.5">
                    <span>Terisi: <span id="top-progress" class="text-amber-300">0 / 32</span></span>
                    <span class="text-emerald-500">|</span>
                    <span>Skor: <span id="top-total-skor" class="text-white">0</span> / 160</span>
                    <span class="text-emerald-500">|</span>
                    <span>Nilai Akhir: <span id="top-nilai-akhir" class="text-amber-300 font-black">0.00%</span></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span id="top-kategori" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white/15 border border-white/20 text-white">
                Belum Lengkap
            </span>
            <button type="submit"
                    class="px-3.5 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-amber-950 font-black text-xs shadow-xs transition active:scale-95 cursor-pointer inline-flex items-center gap-1.5">
                <i class="ti ti-device-floppy text-sm"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Angket' }}</span>
            </button>
        </div>
    </div>

    <!-- ================= 2. IDENTITAS & PERIODE PENILAIAN (COMPACT CARD) ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-2xs overflow-hidden">
        <div class="px-4 py-2.5 bg-emerald-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ti ti-user-check text-sm text-emerald-300"></i>
                <h3 class="text-xs sm:text-sm font-bold tracking-tight">Identitas Kepala Unit & Periode</h3>
            </div>
            <span class="text-[10.5px] text-emerald-200/90 hidden sm:inline">Format Penilaian Administrasi Kepala Sekolah / Madrasah</span>
        </div>

        <div class="p-4 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <!-- Pilih Karyawan -->
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Ambil dari Data Karyawan</label>
                    <select id="pilih_karyawan" class="w-full px-3 py-2 text-xs sm:text-[13px] bg-slate-50 border border-slate-300/90 rounded-lg text-slate-800 font-medium focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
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
                </div>

                <!-- Nama Kepala -->
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Kepala Unit <span class="text-rose-500">*</span></label>
                    <input type="text"
                           name="nama_kepala"
                           id="nama_kepala"
                           value="{{ old('nama_kepala', $penilaian->nama_kepala ?? '') }}"
                           placeholder="Nama lengkap & gelar kepala..."
                           required
                           class="w-full px-3 py-2 text-xs sm:text-[13px] bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                </div>

                <!-- NPP -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">NPP</label>
                    <input type="text"
                           name="npp"
                           id="npp_input"
                           value="{{ old('npp', $penilaian->npp ?? '') }}"
                           placeholder="NPP"
                           class="w-full px-3 py-2 text-xs sm:text-[13px] bg-white border border-slate-300/90 rounded-lg text-slate-800 font-mono font-semibold focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                </div>

                <!-- Unit -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Unit <span class="text-rose-500">*</span></label>
                    <select name="kode_unit" id="kode_unit_input" required class="w-full px-3 py-2 text-xs sm:text-[13px] bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                        <option value="">-- Unit --</option>
                        @foreach($units as $u)
                            <option value="{{ $u->kode_unit }}" {{ old('kode_unit', $penilaian->kode_unit ?? '') == $u->kode_unit ? 'selected' : '' }}>
                                {{ $u->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-12 gap-3 pt-1 border-t border-slate-100">
                <!-- Semester -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Semester <span class="text-rose-500">*</span></label>
                    <select name="semester" required class="w-full px-3 py-2 text-xs sm:text-[13px] bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                        <option value="Ganjil" {{ old('semester', $penilaian->semester ?? 'Ganjil') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('semester', $penilaian->semester ?? '') == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <!-- Tahun Ajaran -->
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun Ajaran</label>
                    <select name="kode_ta" class="w-full px-3 py-2 text-xs sm:text-[13px] bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                        <option value="">-- Tahun Ajaran --</option>
                        @foreach($tahunajaran as $ta)
                            <option value="{{ $ta->kode_ta }}" {{ old('kode_ta', $penilaian->kode_ta ?? ($taAktif->kode_ta ?? '')) == $ta->kode_ta ? 'selected' : '' }}>
                                {{ $ta->tahun_ajaran }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Hari dan Tanggal -->
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Hari & Tanggal Penilaian <span class="text-rose-500">*</span></label>
                    <input type="date"
                           name="tanggal_penilaian"
                           value="{{ old('tanggal_penilaian', $penilaian->tanggal_penilaian ?? date('Y-m-d')) }}"
                           required
                           class="w-full px-3 py-2 text-xs sm:text-[13px] bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                </div>

                <!-- Legend Kriteria Compact -->
                <div class="sm:col-span-3 lg:col-span-4 flex items-end">
                    <div class="w-full px-3 py-1.5 rounded-lg bg-emerald-50/80 border border-emerald-200/80 text-[10.5px] text-emerald-900 leading-snug">
                        <span class="font-bold block text-emerald-800 mb-0.5">Skala Penilaian:</span>
                        <div class="flex flex-wrap gap-x-2 gap-y-0.5 text-emerald-700 font-medium">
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

    <!-- ================= 3. ANGKET 32 BUTIR PENILAIAN ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-2xs overflow-hidden">
        <div class="px-4 py-2.5 bg-emerald-900 text-white flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <i class="ti ti-list-numbers text-sm text-emerald-300"></i>
                <h3 class="text-xs sm:text-sm font-bold tracking-tight">Instrumen Angket Administrasi (32 Aspek)</h3>
            </div>
            <div class="flex items-center gap-2 text-[11px]">
                <span class="text-emerald-200">Status:</span>
                <span id="badge-progress" class="px-2 py-0.5 rounded-full font-bold bg-white/15 text-white border border-white/20">0 / 32</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-emerald-900 text-white text-[10.5px] font-bold uppercase tracking-wider border-t border-emerald-950/70">
                    <tr>
                        <th class="py-2.5 px-3 w-11 text-center">No</th>
                        <th class="py-2.5 px-3">Administrasi yang Dinilai</th>
                        @for($s = 1; $s <= 5; $s++)
                            <th class="py-2.5 px-1.5 w-16 sm:w-20 text-center" title="{{ $kriteria[$s]['label'] }} ({{ $kriteria[$s]['desc'] }})">
                                <div>{{ $s }}</div>
                                <div class="text-[9px] font-medium text-emerald-200 normal-case truncate">{{ $kriteria[$s]['label'] }}</div>
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($aspek as $no => $namaAspek)
                        @php
                            $val = (int) ($selectedSkor[$no] ?? 0);
                        @endphp
                        <tr class="even:bg-slate-50/50 hover:bg-emerald-50/40 transition-colors" data-row="{{ $no }}">
                            <td class="py-2 px-3 text-center">
                                <span class="row-num inline-flex w-6 h-6 rounded-md items-center justify-center text-[11px] font-bold {{ $val > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $no }}
                                </span>
                            </td>
                            <td class="py-2 px-3 font-medium text-slate-800 text-xs sm:text-[13px] leading-snug">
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
                                        <span class="w-8 h-7 sm:w-9 sm:h-7 rounded-lg border border-slate-200 bg-white text-slate-500 font-bold text-xs flex items-center justify-center transition-all peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 peer-checked:shadow-xs hover:border-emerald-400 hover:bg-emerald-50">
                                            {{ $s }}
                                        </span>
                                    </label>
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-[11px] font-bold text-slate-700">
                    <tr>
                        <td colspan="2" class="py-2.5 px-3.5 text-right">Jumlah Pilihan (Skor) per Kolom</td>
                        @for($s = 1; $s <= 5; $s++)
                            <td class="py-2.5 px-1.5 text-center">
                                <span id="col-count-{{ $s }}" class="inline-block px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-800 font-mono">0</span>
                                <span id="col-sum-{{ $s }}" class="block text-[10px] text-slate-400 font-normal mt-0.5">(0)</span>
                            </td>
                        @endfor
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- ================= 4. PENANDATANGAN, CATATAN & AKSI ================= -->
    <div class="bg-white border border-slate-200/90 rounded-xl p-4 shadow-2xs space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            <!-- Kiri: 3 Penandatangan + Catatan -->
            <div class="lg:col-span-8 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Sekretaris Pesantren</label>
                        <input type="text" name="sekretaris_pesantren"
                               value="{{ old('sekretaris_pesantren', $penilaian->sekretaris_pesantren ?? 'Edin Kholidin, M.Si') }}"
                               class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:border-emerald-600">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Supervisor / Kabid Pendidikan</label>
                        <input type="text" name="kabid_pendidikan"
                               value="{{ old('kabid_pendidikan', $penilaian->kabid_pendidikan ?? 'Heru Pamungkas, S.Si') }}"
                               class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:border-emerald-600">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Kabid MSDM</label>
                        <input type="text" name="kabid_msdm"
                               value="{{ old('kabid_msdm', $penilaian->kabid_msdm ?? 'Ani Iriani, S.Pd') }}"
                               class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300/90 rounded-lg text-slate-800 font-semibold focus:outline-hidden focus:border-emerald-600">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan / Rekomendasi MSDM (Opsional)</label>
                    <input type="text" name="catatan"
                           value="{{ old('catatan', $penilaian->catatan ?? '') }}"
                           placeholder="Tuliskan catatan supervisi atau tindak lanjut jika ada..."
                           class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300/90 rounded-lg text-slate-800 font-medium focus:outline-hidden focus:border-emerald-600">
                </div>
            </div>

            <!-- Kanan: Ringkasan & Tombol Submit -->
            <div class="lg:col-span-4 bg-slate-50 border border-slate-200/80 rounded-xl p-3.5 space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-semibold">Total Skor:</span>
                    <span class="font-black text-slate-900"><span id="live-total-skor">0</span> / 160</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-semibold">Nilai Akhir:</span>
                    <span class="font-black text-emerald-700 text-sm"><span id="live-nilai-akhir">0.00</span>% <span id="live-kategori" class="text-[11px] font-bold text-slate-500 ml-1">(Belum Lengkap)</span></span>
                </div>
                <div class="pt-2 border-t border-slate-200/80 flex items-center justify-end gap-2">
                    <a href="{{ route('penilaiankepalaunit.index') }}"
                       class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300/90 font-bold text-xs transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="flex-1 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition active:scale-95 cursor-pointer inline-flex items-center justify-center gap-1.5">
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
                $(`tr[data-row="${rowNo}"] .row-num`)
                    .removeClass('bg-slate-100 text-slate-500')
                    .addClass('bg-emerald-100 text-emerald-700');
            });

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
                if (nilaiAkhir >= 85) kategori = 'Sangat Baik';
                else if (nilaiAkhir >= 70) kategori = 'Baik';
                else if (nilaiAkhir >= 55) kategori = 'Cukup';
                else if (nilaiAkhir >= 40) kategori = 'Kurang';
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
                $('#nama_kepala').val(nama);
                if (unit) {
                    $('#kode_unit_input').val(unit);
                }
            }
        });

        updateLiveScore();
    });
</script>
@endpush
