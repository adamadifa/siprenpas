@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
@endphp

<form action="#" id="frmTambahSiswa" class="space-y-3" autocomplete="off">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <button type="button" id="tambahkansemua"
            class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-plus text-sm"></i>
            <span>Tambahkan Semua</span>
        </button>
        <button type="button" id="batalkansemua"
            class="h-[34px] px-3.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition-colors inline-flex items-center gap-1.5 cursor-pointer">
            <i class="ti ti-circle-minus text-sm"></i>
            <span>Batalkan Semua</span>
        </button>
    </div>

    <div class="field-group">
        <label for="nama_siswa" class="block text-[11px] font-bold text-slate-700 mb-1">
            Cari Nama Siswa
        </label>
        <div class="relative">
            <i class="ti ti-user text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" id="nama_siswa" name="nama_siswa" placeholder="Ketik nama siswa atau NIS..."
                class="w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors">
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="tabelsiswa">
                <thead>
                    <tr class="text-white text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                        <th class="py-1.5 px-3 w-12 text-center">No</th>
                        <th class="py-1.5 px-3 w-28">ID</th>
                        <th class="py-1.5 px-3 w-32">NIS</th>
                        <th class="py-1.5 px-3">Nama Siswa</th>
                        <th class="py-1.5 px-3 w-24 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="loadsiswa" class="divide-y divide-slate-100 text-xs">
                </tbody>
            </table>
        </div>
    </div>
</form>
