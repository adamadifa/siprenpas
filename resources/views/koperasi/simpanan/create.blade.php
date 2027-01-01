@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<form action="{{ route('simpanan.store', [Crypt::encrypt($no_anggota), $jenis_transaksi]) }}"
    id="formSimpanan" method="POST" class="space-y-3" novalidate>
    @csrf
    @foreach([
        ['tanggal', 'Tanggal Transaksi', 'ti ti-calendar', 'Pilih tanggal transaksi.'],
        ['kode_simpanan', 'Jenis Simpanan', 'ti ti-layers-intersect', 'Pilih jenis simpanan.'],
        ['jumlah', 'Jumlah (Rp)', 'ti ti-cash', 'Masukkan nominal lebih dari Rp 0.'],
        ['berita', 'Keterangan', 'ti ti-file-text', 'Isi keterangan transaksi.']
    ] as [$field, $label, $icon, $error])
        <div class="field-group" data-error-msg="{{ $error }}">
            <label for="{{ $field }}_create" class="block text-[11px] font-bold text-slate-700 mb-1">
                {{ $label }} <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="{{ $icon }} text-slate-400 text-sm absolute left-3 {{ $field === 'berita' ? 'top-2.5' : 'top-1/2 -translate-y-1/2' }} pointer-events-none z-10"></i>
                @if($field === 'kode_simpanan')
                    <select id="kode_simpanan_create" name="kode_simpanan"
                        class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 text-xs font-semibold text-slate-800 bg-white appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer"
                        required>
                        <option value="">-- Pilih Jenis Simpanan --</option>
                        @foreach($jenis_simpanan as $jenis)
                            <option value="{{ $jenis->kode_simpanan }}">{{ $jenis->kode_simpanan }} · {{ $jenis->jenis_simpanan }}</option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                @elseif($field === 'berita')
                    <textarea id="berita_create" name="berita" rows="2" required
                        class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 bg-white focus:outline-none focus:border-emerald-600 transition-colors">{{ $jenis_transaksi === 'S' ? 'Setoran Simpanan' : 'Penarikan Simpanan' }}</textarea>
                @elseif($field === 'tanggal')
                    <input id="tanggal_create" name="tanggal" type="text" value="{{ date('Y-m-d') }}" placeholder="Pilih tanggal..." required readonly
                        class="flatpickr-date w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 bg-white focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer">
                @else
                    <input id="jumlah_create" name="jumlah" type="text" inputmode="numeric" required placeholder="0"
                        class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-extrabold text-right text-slate-800 bg-white focus:outline-none focus:border-emerald-600 transition-colors tabular-nums">
                @endif
            </div>
        </div>
    @endforeach
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button"
            class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold text-xs rounded-lg transition cursor-pointer active:scale-95"
            data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit"
            class="h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
            style="background-color: {{ $jenis_transaksi === 'S' ? $themeColor1 : '#e11d48' }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan {{ $jenis_transaksi === 'S' ? 'Setoran' : 'Penarikan' }}</span>
        </button>
    </div>
</form>
