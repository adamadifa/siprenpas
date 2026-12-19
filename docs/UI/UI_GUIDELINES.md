# Aturan Desain & Standar UI Frontend (Standar V2)

Dokumen ini merupakan panduan terpadu aturan desain dan styling standar untuk **Sidebar**, **Struktur Halaman**, **Statistic Strip**, **Filter Toolbar**, **Grid Cards View**, **Table View**, **Modal & Form**, **Validasi Form Interaktif**, serta **Alert & SweetAlert2**.

> **Catatan Ikon & Tema Dinamis:**
> - **Warna Utama Dinamis (General Settings)**: **Dilarang hardcode warna hex** (seperti `#284c9a` / `#1e3a78`) untuk warna tema utama. Selalu ambil dari **General Settings** (`$general_setting->theme_color_1` dan `$general_setting->theme_color_2`) atau CSS variables (`var(--theme-color-1)` dan `var(--theme-color-2)`):
>   ```php
>   @php
>       $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
>       $themeColor2 = $general_setting->theme_color_2 ?? '#117956';
>   @endphp
>   ```
> - **Aturan Warna Solid (Anti-Gradasi)**: Seluruh **Statistic Card**, **Button**, **Badge**, **Avatar**, dan **Header** wajib menggunakan **warna solid** (`style="background-color: {{ $themeColor1 }};"`). **Dilarang menggunakan gradasi** (`linear-gradient(...)` maupun `bg-gradient-to-*` pada komponen UI).
> - **Ikon Utama**: Gunakan `lucide` (`<i data-lucide="...">`) sebagai ikon utama dan panggil `if (window.lucide) window.lucide.createIcons();` setelah render AJAX/modal.
> - **Aturan Kelengkapan Sub-Halaman (Wajib)**: Setiap kali melakukan redesign suatu halaman/modul (misal `/siswa`, `/karyawan`, `/guru`, `/unit`), **wajib memeriksa dan menyesuaikan seluruh view terkait** dalam modul tersebut — termasuk `index`, `create`, `edit`, `show` (detail), modal aksi tambahan (misal set jam kerja, hari kerja, buat akun/password, setting lanjutan), serta dialog konfirmasi `window.showDeleteConfirm`. Pastikan tidak ada sub-halaman atau modal yang tertinggal memakai styling lama.

---

## 1. Token & Prinsip Dasar

- **Penggunaan Warna Tema Dinamis (Solid)**:
  - Strip Header / Card Statistik / Tab Aktif / Tombol Utama / Badge Utama: `style="background-color: {{ $themeColor1 }};"` (**warna solid, tanpa gradasi**).
  - Sub-Header Kolom Tabel: `style="background-color: {{ $themeColor2 }};"` (atau `var(--theme-color-2)`).
  - Warna Teks Ikon Seksi / Link Aktif: `style="color: {{ $themeColor1 }};"` (atau `var(--theme-color-1)`).
  - Warna Focus Ring Input/Select: `focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]` (atau class `brand-*` jika terhubung ke tema).
- **Surface & Border (Light / Dark Mode)**:
  - Card: `bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800`
  - Teks Utama: `text-slate-900 dark:text-white`
  - Teks Sekunder / Deskripsi: `text-slate-400` atau `text-slate-500 dark:text-slate-400`
- **Angka Tabular**: Gunakan `font-mono-num` (atau `tabular-nums`) pada angka statistik, nominal, dan counter tabel agar kolom angka sejajar rapi.
- **Keselarasan Lebar Halaman**:
  - Bungkus Page Title Bar, Filter Card, Card Statistik, dan Tabel Data dalam satu container dengan lebar seragam (misal `w-full space-y-3.5` atau `max-w-5xl space-y-3.5`) agar tepi kiri dan kanan seluruh elemen sejajar (*flush*).

---

## 2. Jarak & Struktur Menu Sidebar (`layouts/sidebar.blade.php`)

- **Container Sidebar (`#v2Sidebar`)**:
  - Lebar `w-64`, gradient `linear-gradient(180deg, $tc1 0%, $tc2 100%)`, `text-white`.
  - Top Logo Header: `h-[70px] min-h-[70px] px-5 border-b border-white/[0.08]`.
- **Container Navigasi (`#sidebarNavContainer`)**:
  - Class wajib: `flex-1 min-h-0 overflow-y-auto px-3 py-2.5 space-y-3 relative z-10`.
- **User Info Card** (di atas menu):
  - `px-2.5 py-2 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-between gap-2.5`.
  - Avatar: `w-9 h-9 rounded-lg bg-white/15 border border-white/20`.
- **Divider**:
  - `<div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent mx-2"></div>`
- **Judul Grup Menu**:
  - `<span class="text-[10px] font-bold uppercase tracking-wider text-white/50 px-2 block mb-1">NAMA GRUP</span>`
- **List Item dalam Grup**:
  - Wrapper: `<div class="space-y-0.5">`
  - Link / Button Level 1:
    `w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-[13px] transition duration-150 group`
    - **Aktif (link)**: `bg-white/20 text-white font-semibold shadow-xs`
    - **Terbuka (dropdown)**: `bg-white/15 text-white font-semibold`
    - **Normal**: `text-white/80 hover:bg-white/10 hover:text-white font-medium`
    - **Ikon Level 1**: `w-4 h-4` (`text-white` jika aktif, `text-white/70 group-hover:text-white` jika normal), jarak teks `gap-2.5`.
    - **Chevron Dropdown**: `w-3.5 h-3.5 text-white/60 transition-transform duration-200`, rotasi `rotate-180` saat `open`.
- **Submenu Tree (`sidebar-tree-container`)**:
  - Class: `sidebar-tree-container space-y-0.5` (`margin-left: 1.15rem; padding-left: 1rem; margin-top: 0.1rem; margin-bottom: 0.2rem;`).
  - Tiap item dibungkus `<div class="sidebar-tree-branch">` (`min-height: 26px`).
  - Link Level 2:
    `w-full flex items-center justify-between px-2.5 py-1 text-xs rounded-lg transition duration-150`
    - **Aktif**: `bg-white/20 text-white font-semibold` + `<i data-lucide="chevron-right" class="w-3.5 h-3.5 text-white/80"></i>`
    - **Normal**: `text-white/75 hover:text-white hover:bg-white/10 font-medium`

---

## 3. Struktur Halaman Standar (`space-y-3.5`)

Setiap halaman modul dibungkus `<div class="w-full space-y-3.5" x-data="{ viewMode: 'list' }">` dengan urutan blok:
1. **Page Header** (Judul + Deskripsi di kiri; Breadcrumb + Tombol Aksi di kanan)
2. **Statistic Cards Strip**
3. **Filter Toolbar & View Switcher** (`Kartu` / `Tabel`)
4. **List Data** (Grid Cards View + Table View)
5. **Universal Modal** (Create / Edit via AJAX)

### Page Header & Tombol Aksi
- Judul: `<h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-2">` + `<i data-lucide="..." class="w-5 h-5" style="color: {{ $themeColor1 }};"></i>`.
- Subjudul: `<p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">...</p>`.
- Breadcrumb: `<nav class="flex items-center text-xs text-slate-400 font-medium">` dengan separator `<span class="mx-2 text-slate-300">/</span>`.
- **Tombol Primary**:
  `inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer hover:opacity-90` dengan `style="background-color: {{ $themeColor1 }};"` (warna solid).
- **Tombol Secondary** (Export, Import, dll):
  `inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 hover:bg-slate-50 text-slate-700 dark:text-slate-200 font-bold rounded-lg text-xs shadow-2xs transition active:scale-95`.

---

## 4. Styling Card List & Statistic Strip

### 4.1. Statistic Cards Strip (Untuk Halaman List Data)
Disatukan dalam **satu card strip warna solid utuh** (bukan card terpisah dengan gap dan **tanpa gradasi**), menggunakan warna tema dinamis (`$themeColor1`), inner divider `divide-white/15`, dan ornamen ikon halus:
```html
<div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
     style="background-color: {{ $themeColor1 }};">
    <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
        <div class="p-3 sm:p-3.5 flex items-center justify-between group">
            <div class="space-y-0.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Data</span>
                <span class="text-lg sm:text-xl font-black text-white font-mono-num tabular-nums block leading-tight">1.250</span>
                <span class="text-[10px] text-white/55 block">Keterangan ringkas</span>
            </div>
            <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                <i data-lucide="users" class="w-9 h-9"></i>
            </div>
        </div>
        <!-- Kolom metrik berikutnya (untuk 3 metrik gunakan grid-cols-1 sm:grid-cols-3; untuk 5 metrik gunakan lg:grid-cols-5) -->
    </div>
</div>
```

### 4.2. Statistic Card Putih (Khusus Dashboard)
- Container: `bg-white dark:bg-slate-900 rounded-xl p-3.5 sm:p-4 border border-slate-200/80 dark:border-slate-800 shadow-2xs flex items-center justify-between`.
- Angka: `text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight font-mono-num`.

### 4.3. Card Seksi Konten
- **Radius & Border**: `rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs`.
- **Padding Seragam**: Gunakan `p-3 sm:p-3.5` secara konsisten di seluruh card seksi (jangan campur `p-2.5` dengan `p-3.5`).
- **Header Card List**:
  ```html
  <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
      <div class="flex items-center gap-2">
          <i data-lucide="layers" class="w-3.5 h-3.5" style="color: var(--theme-color-1);"></i>
          <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Judul Seksi Card</h4>
      </div>
      <span class="text-[11px] text-slate-400">Info kanan</span>
  </div>
  ```
- **Item List di Dalam Card**:
  Gunakan pemisah `divide-y divide-slate-100 dark:divide-slate-800`, padding per item `py-2 px-3`, hover `hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition`.

---

## 5. Filter Toolbar & Switcher Kartu/Tabel

Aturan wajib Filter Toolbar: **NO-LABEL, `h-[34px]`, `rounded-lg`, LUCIDE ICON PREFIX** pada semua `<input>` dan `<select>`:
- **Container**: `rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 shadow-2xs space-y-2.5`.
- **Layout Baris Filter (Tanpa Sisa Ruang)**:
  - Gunakan `flex flex-col md:flex-row items-center gap-2 w-full` dengan kolom pencarian utama `flex-1 min-w-0 w-full` agar selalu memenuhi 100% sisa lebar tanpa ruang kosong saat tombol Reset tidak muncul (atau grid 12 kolom yang terisi penuh).
- **Tanpa Tag `<label>`**: Gunakan `placeholder` atau opsi default (`Semua Cabang`, `Semua Status`) agar baris filter ringkas dan sejajar.
- **Icon Prefix & Select**:
  - Setiap Input & Select Filter wajib dibungkus `<div class="relative">` dengan ikon kiri `pl-2.5`.
  - Semua `<select>` wajib memakai `appearance-none` + ikon `chevron-down` di kanan, serta class `select2` jika diperlukan.
  - Input / Select class: `w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition`.
- **Tombol Cari**: `h-[34px] px-4 text-white font-bold text-xs rounded-lg shadow-xs hover:opacity-90` (`background-color: $themeColor1` solid).
- **Tombol Reset** (muncul saat filter aktif): `h-[34px] w-[34px] shrink-0 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-slate-50 text-slate-600 inline-flex items-center justify-center` (ikon `ti ti-refresh` pada Tabler atau `rotate-ccw` pada Lucide).
- **Baris Info & Switcher di bawah form** (`pt-2.5 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs`):
  - Switcher container: `flex items-center bg-slate-100 dark:bg-slate-800 p-0.5 rounded-lg border border-slate-200/80 dark:border-slate-700`.
  - Tombol `Kartu` (`viewMode === 'list'`) & `Tabel` (`viewMode === 'table'`): `flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] transition cursor-pointer`.

---

## 6. List Data: Cards View (`x-show="viewMode === 'list'"`)

Tersedia dua pola sesuai kebutuhan modul:
- **A. Full-Width Compact Cards (Standar List Data Utama: `/pendaftaran`, `/pendaftaranonline`, `/karyawan`, `/siswa`, `/guru`, `/presensi`)**:
  - Container: `space-y-2.5`
  - Card item: `bg-white border border-slate-200/80 hover:border-emerald-300/90 rounded-xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all duration-150 group`
  - Kiri: Index badge (`w-7 h-7 rounded-lg bg-slate-100/90`), avatar/foto (`w-11 h-11 rounded-xl`) dengan dot indikator kecil di sudut kanan bawah, serta hierarki info **2 baris** (Baris 1: Nama + badge kode solid + pill status/unit/gender; Baris 2: meta info dipisah `&bull;`).
  - Kanan: Toolbar tombol aksi `h-8 px-2.5 rounded-lg` (atau `w-8 h-8` untuk icon-only Hapus).
- **B. Grid Cards View (Untuk Ringkasan Multi-Unit / Katalog: `/dashboard`)**:
  - Grid: `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3`
  - Card item: `bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl p-3 sm:p-3.5 shadow-2xs hover:shadow-xs transition-all duration-200 group flex flex-col justify-between`
  - Header card (`pb-2 mb-2.5 border-b border-slate-100`): Badge kode solid `style="background-color: {{ $themeColor1 }};"` + nomor `#1` di kiri, tombol aksi kecil `w-6 h-6 rounded-md` atau badge skor di kanan.
  - Footer card: `mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs`.
- **Empty state**: `col-span-full py-12 text-center bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs`.

---

## 7. List Data: Table View (`x-show="viewMode === 'table'"`)

### 7.1. Struktur Header 2 Baris (`thead`)
1. **Baris 1 — Strip Judul Tabel (`style="background-color: {{ $themeColor1 }};"`)**:
   - Padding wajib `px-3.5 py-2` (jangan `py-1`/`py-1.5` atau `py-3`).
   - `colspan` harus sama persis dengan jumlah seluruh kolom aktif (`th`/`td`).
   - Memuat icon tema (`w-3.5 h-3.5`), judul (`text-xs font-bold text-white`), dan badge info/counter (`text-[11px] font-semibold text-white/80 font-mono-num`) di kanan.
2. **Baris 2 — Header Kolom (`style="background-color: {{ $themeColor2 }};"`)**:
   - Padding wajib `py-2 px-3`.
   - Teks: `text-[11px] font-bold uppercase tracking-wider text-white/90`.
3. Jika tabel dibungkus Card Header dengan tombol aksi, background Card Header wajib disamakan dengan warna tema (`style="background-color: {{ $themeColor1 }};"` dengan `text-white`, `px-3.5 py-2`), bukan putih.

### 7.2. Baris Data (`tbody`) & Tombol Aksi (~36px)
- **No Text Wrap**: Gunakan `whitespace-nowrap` pada `<table>` dan atur lebar proporsional (`min-w-[...]`) pada kolom teks panjang.
- **Anti-Stacked Data**: Dilarang menumpuk 2 data vertikal dalam 1 sel `<td>` (misal kode + nama ditumpuk). Pisahkan menjadi kolom mandiri agar tinggi baris tetap seragam **~36px**.
- **Padding Sel (`td`)**: Wajib `py-1.5 px-3` (6px atas & bawah), nomor urut `text-center font-mono-num text-slate-500`.
- **Tombol Aksi Kompak**:
  - Ukuran tombol `w-6 h-6 rounded-md` (24×24px) dengan icon Lucide `w-3 h-3`.
  - Wadah tombol: `flex items-center justify-center gap-1`.
  - Form tombol hapus wajib memakai `class="inline-flex m-0 p-0 deleteform"` agar tidak ada margin ekstra.

```html
<div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                    <th colspan="6" class="px-3.5 py-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-white/80"></i>
                                <span class="text-xs font-bold">Daftar Data</span>
                            </div>
                            <span class="text-[11px] font-semibold text-white/80 font-mono-num">Total: 100 Data</span>
                        </div>
                    </th>
                </tr>
                <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                    <th class="py-2 px-3">No</th>
                    <th class="py-2 px-3">Kode</th>
                    <th class="py-2 px-3">Nama</th>
                    <th class="py-2 px-3">Cabang</th>
                    <th class="py-2 px-3">Status</th>
                    <th class="py-2 px-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                    <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">1</td>
                    <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-800 dark:text-slate-200">K001</td>
                    <td class="py-1.5 px-3 text-slate-700 dark:text-slate-300">Budi Santoso</td>
                    <td class="py-1.5 px-3 text-slate-600 dark:text-slate-400">Bandung</td>
                    <td class="py-1.5 px-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">Aktif</span>
                    </td>
                    <td class="py-1.5 px-3">
                        <div class="flex items-center justify-center gap-1">
                            <button type="button" class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition" title="Edit">
                                <i data-lucide="pencil" class="w-3 h-3"></i>
                            </button>
                            <form action="#" method="POST" class="inline-flex m-0 p-0 deleteform">
                                <button type="button" class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="Hapus">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
```

### 7.3. Proteksi Dropdown Menu pada Kolom Sticky / Freeze
- Jika kolom Aksi memakai `sticky right-0 z-10`, saat menu dropdown aksi dibuka wajib menaikkan z-index parent `<td>` (`!z-40`) dan `<tr>` (`!z-30 relative`), lalu membersihkannya saat menu ditutup agar menu tidak tertutup baris tabel di bawahnya.

### 7.4. Pagination
- Tombol halaman aktif: gunakan warna tema dinamis (`style="background-color: var(--theme-color-1, #0a5c41);"` + `text-white font-bold font-mono-num shadow-xs`).
- Tombol tidak aktif: `border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100`.
- Ukuran kompak `h-7 min-w-[28px] px-2 rounded-lg text-xs`.
- Hindari memanggil `->total()` langsung jika memakai `simplePaginate()` atau `Collection` — gunakan `method_exists($data, 'total') ? $data->total() : $data->count()`.

---

## 8. Styling Modal & Form

### 8.1. Standar Modal Dialog (Static Backdrop)
- `<div class="modal fade" id="..." tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">`
- `<div class="modal-content border border-slate-200/80 dark:border-slate-800 shadow-2xl rounded-xl bg-white dark:bg-slate-900 overflow-hidden">`
- **Header Modal Bersih**: `px-5 py-3.5 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between` (**bukan** background warna solid) dengan ikon kotak `w-8 h-8 rounded-lg text-white` (warna solid `style="background-color: {{ $themeColor1 }};"`), judul `text-sm sm:text-base font-bold text-slate-900 dark:text-white`, subjudul `text-[11px] text-slate-500`.
- **Body**: `modal-body p-5 bg-white dark:bg-slate-900`.
- **Static Backdrop**: Dilarang menutup modal lewat klik backdrop luar atau tombol `Escape` — hanya tutup lewat tombol close (`×`) atau tombol `Batal`. Beri animasi pantulan ringan (`scale-[1.015] shadow-2xl` ~150ms) jika user mengklik backdrop luar.

### 8.2. Aturan Umum Elemen Form (`.field-group`)
- **Form**: `class="space-y-3 v2-validate" novalidate` (jarak antar baris rapat: `space-y-2.5` atau `space-y-3`, grid `gap-2` sampai `gap-2.5`).
- **Border Radius**: Wajib `rounded-lg` (8px) pada input, select, button, dan segmented pill. Hindari `rounded-xl`/`rounded-2xl` pada kontrol form.
- **Tinggi Seragam**: `h-[34px]` (untuk filter/aksi kompak) atau `h-[36px]` (untuk input form Create/Edit).
- **Konsistensi Form di Luar Modal**: Form di halaman `/create`, `/edit`, maupun panel form inline wajib memakai style yang **sama persis** dengan form di dalam modal (`h-[36px] rounded-lg border-slate-200 dark:border-slate-700`, `pl-9 pr-8`, validasi inline `.field-error-msg`, tombol `h-[34px] rounded-lg`).
- **Label & Tanda Bintang**:
  - Setiap field di form Create/Edit wajib dibungkus `<div class="field-group">` dengan `<label class="block text-[11px] font-bold text-slate-700 dark:text-slate-200 mb-1">`.
  - Field wajib diberi tanda `<span class="text-rose-500">*</span>`.
  - *Pengecualian*: Input opsional yang sejajar langsung dengan tombol aksi (misal input keterangan + tombol `Tambah`) cukup memakai `placeholder` tanpa `<label>` agar kompak.
- **Sub-Header Seksi Form (Anti-Uppercase)**:
  - Judul seksi di dalam form/card **dilarang all-caps** (`uppercase`). Gunakan Title Case normal (`text-xs font-bold text-slate-700 dark:text-slate-200`) dengan icon Lucide `w-3.5 h-3.5` berwarna tema dinamis (`style="color: var(--theme-color-1);"`) dan margin bawah `mb-2.5`.
- **ATURAN WAJIB IKON KIRI (Lucide)**:
  - **Setiap `<input>` dan `<select>` (baik di filter, halaman `/create`/`/edit`, maupun di dalam modal) WAJIB memiliki ikon Lucide di sisi kiri (`pl-8 pr-3` pada filter `h-[34px]`, atau `pl-9 pr-8` pada form `h-[36px]`)**. Dilarang membuat input/select polos (`px-3`) tanpa ikon kiri.
  - Untuk `<select>`, wajib menggunakan `appearance-none` + ikon `chevron-down` di kanan.
  ```html
  <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
          <i data-lucide="user" class="w-4 h-4"></i>
      </div>
      <input type="text" name="nama" id="nama_create"
          class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition"
          placeholder="Masukkan nama...">
  </div>
  ```
  *(Untuk kode/angka tambahkan `font-mono-num uppercase tracking-wider`)*
- **Helper text / counter** di bawah input: `flex justify-between items-center text-[10.5px] text-slate-400 mt-1`.

### 8.3. Input Tanggal (Wajib Flatpickr)
- Dilarang memakai `<input type="date">` bawaan browser.
- Gunakan `type="text"`, class `flatpickr-date`, `placeholder="Pilih Tanggal"`, format `Y-m-d`, `readonly`, dengan ikon kiri `calendar` (`pl-8` atau `pl-9`).

### 8.4. Dropdown Relasi Banyak (Wajib Select2)
- Tinggi `h-[36px]`, radius `rounded-lg`, padding kiri `36px` agar teks tidak menabrak icon prefix (`z-index: 20 !important; pointer-events: none !important;`), panah chevron SVG custom.
- Mount dropdown langsung ke `document.body` (tanpa `dropdownParent` modal) dengan `z-index: 99999 !important;` agar melayang rapi tanpa menggeser layout modal.
- Jika `allowClear` aktif, posisikan `.select2-selection__clear` secara absolut di kanan (`right: 28px !important; top: 50% !important; transform: translateY(-50%) !important;`) dan `padding-right: 50px !important;` pada teks seleksi.
- Saat edit/reset via JS, panggil `.trigger('change')`.

### 8.5. Pencegahan Pergeseran Grid (Zero Layout Shift)
- Pada baris grid yang berisi input ber-`<label>` sejajar dengan tombol aksi:
  - **Dilarang `items-end`** (pesan error validasi akan mendorong tombol ke bawah).
  - **Wajib `items-start`** pada grid container.
  - Tambahkan label spacer transparan di atas tombol:
    ```html
    <label class="hidden sm:block text-xs font-bold text-transparent mb-1 select-none pointer-events-none">&nbsp;</label>
    ```

### 8.6. Footer Tombol Aksi Utama (Right-Aligned)
Tombol `Batal` dan `Simpan` / `Submit` wajib rata kanan:
```html
<div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
    <button type="button" class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 transition cursor-pointer">
        Batal
    </button>
    <button type="submit"
            style="background-color: var(--theme-color-1, #0a5c41);"
            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 inline-flex items-center justify-center gap-1.5 cursor-pointer">
        <i data-lucide="save" class="w-3.5 h-3.5"></i>
        <span>Simpan Data</span>
    </button>
</div>
```

---

## 9. Aturan Validasi Form Interaktif

**Dilarang keras memakai `Swal.fire` atau `alert()` untuk validasi input form.** Wajib gunakan validasi inline:

### 9.1. Validasi Client-Side
Gunakan atribut `novalidate` pada `<form>` dan pisahkan selector agar tidak bentrok:
1. **Isolasi ID & Selector**:
   - Gunakan suffix pembeda (`_search`, `_create`, `_edit`) agar tidak bentrok dengan form filter di halaman utama.
   - Selalu scope selector di dalam form aktif: `const $form = $("#formModal"); const $input = $form.find("#nama_create");`.
2. **Error State Visual (`setErr` / `clearErr`)**:
   - Border input: `border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20` (dan `!border-rose-500 !ring-1 !ring-rose-500` pada `.select2-selection`).
   - Icon prefix: ubah `text-slate-400` menjadi `text-rose-500`.
   - Pesan error tepat di bawah field di dalam `.field-group`:
     ```js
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
     ```
   - **Autofokus**: Saat submit invalid, panggil `e.preventDefault()`, fokus ke `$firstErr.focus()`.
3. **Live Cleanup**:
   - Pasang event `$input.on('input change select2:select', ...)` untuk langsung menghapus class error border, warna merah icon prefix, dan elemen `.field-error-msg` saat user mulai memperbaiki input.
4. **Pencegahan Double Submit**:
   - Hanya jika validasi lolos (`!hasError`), disable tombol submit (`prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none')`) dan tampilkan spinner:
     ```html
     <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
         <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
         <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
     </svg>
     <span>Menyimpan...</span>
     ```
   - Untuk tombol cetak/export ke tab baru (`_blank`), gunakan spinner sementara dengan `setTimeout(..., 2500)` untuk mengembalikan tombol ke keadaan normal.

### 9.2. Validasi Server-Side (Laravel)
- Untuk form non-AJAX: tampilkan `@error('field')` di dalam `.field-group` menggunakan class sama persis (`.field-error-msg text-[11px] font-semibold text-rose-600 ...`) dan tambahkan `border-rose-500 ring-1 ring-rose-500` pada input.
- Untuk feedback global (sukses/gagal/validasi): otomatis ditangani oleh **Toast Engine V2** (`session('success')`, `session('error')`, `$errors->any()`) di `layouts/app.blade.php`.

---

## 10. Styling Alert & SweetAlert2

### 10.1. Inline Alert Banner (Dalam Halaman / Modal)
Gunakan card ringkas `rounded-lg border px-3 py-2.5 text-xs flex items-start gap-2.5`:
- **Info**: `bg-blue-50/80 dark:bg-blue-950/30 border-blue-200 dark:border-blue-800/70 text-blue-700 dark:text-blue-300`
- **Success**: `bg-emerald-50/80 dark:bg-emerald-950/30 border-emerald-200 dark:border-emerald-800/70 text-emerald-700 dark:text-emerald-300`
- **Warning**: `bg-amber-50/80 dark:bg-amber-950/30 border-amber-200 dark:border-amber-800/70 text-amber-700 dark:text-amber-300`
- **Danger / Error**: `bg-rose-50/80 dark:bg-rose-950/30 border-rose-200 dark:border-rose-800/70 text-rose-700 dark:text-rose-300`

### 10.2. Toast Alert (`Swal.fire` + `v2-toast-card`)
- Posisi: `top-end` (`top: 1.25rem; right: 1.25rem; z-index: 99999`), backdrop transparan tanpa blur.
- Bentuk: Solid color card tanpa garis putih (`rounded-xl` / `12px`, `min-width: 300px`, `max-width: 420px`, `padding: 0.85rem 1.15rem`), dilengkapi icon SVG animasi (`stroke-width="2.8"`) + teks judul & pesan singkat.

### 10.3. Modal Konfirmasi SweetAlert2 (`v2-delete-modal` & `window.showDeleteConfirm`)
Wajib gunakan SweetAlert2 sebelum submit form `DELETE` atau aksi konfirmasi penting. **Dilarang memakai icon bawaan SweetAlert2 (`icon: 'warning'`) yang besar** — gunakan helper global `window.showDeleteConfirm(...)` dengan:
- Lebar kompak `max-w-[400px]`, radius `1rem`, tanpa blur.
- **Ikon Modern**: Kotak `w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-600 ring-4 ring-rose-500/10` (atau emerald solid untuk konfirmasi positif).
- **Kartu Target Data**: Kotak `bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5` menampilkan nama & kode/ID data yang akan diproses, plus catatan peringatan singkat.
- **Tombol Tailwind Standar**: Wajib `buttonsStyling: false` dan tombol `h-[34px] px-4 rounded-lg text-xs font-bold`:

```javascript
window.showDeleteConfirm({
    title: 'Hapus Data Ini?',
    message: 'Apakah Anda yakin ingin menghapus data berikut?',
    itemName: name,
    itemSub: noDaftar ? `No. Daftar: ${noDaftar}` : '',
    warningNote: 'Data yang telah dihapus tidak dapat dipulihkan kembali.',
    confirmText: 'Ya, Hapus',
    onConfirm: () => form.submit()
});
```

- **Aturan Tombol SweetAlert2**:
  - Aksi destruktif (Hapus / Reset): `bg-rose-600 hover:bg-rose-700 text-white`.
  - Aksi konfirmasi netral/positif: gunakan warna tema dinamis (`style="background-color: var(--theme-color-1);"` + `text-white hover:opacity-90`).
  - Tombol Batal: `border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200`.
  - Tombol close (`×`) jika ditampilkan: `rounded-lg` dengan hover `bg-slate-100 dark:bg-slate-800`.
