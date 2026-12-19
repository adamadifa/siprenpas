@extends('layouts.app')
@section('titlepage', 'Edit Presensi Pelajaran')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
    @endphp

    <div class="w-full space-y-2.5">
        {{-- 1. Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('presensi-mapel.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-emerald-700 transition mb-1">
                    <i class="ti ti-arrow-left text-xs"></i>
                    <span>Kembali ke Presensi Mapel</span>
                </a>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Edit Presensi Pembelajaran</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Mapel: <strong class="text-slate-600">{{ $presensi->mata_pelajaran->nama_matpel ?? '-' }}</strong> &bull; Kelas <strong class="text-slate-600">{{ $presensi->kelas->nama_kelas ?? '-' }}</strong> ({{ $presensi->unit->nama_unit ?? '-' }})
                </p>
            </div>
        </div>

        <form action="{{ route('presensi-mapel.update', Crypt::encrypt($presensi->id)) }}" method="POST" id="formEditPresensiMapel" class="space-y-2.5">
            @csrf

            {{-- 2. Meeting Summary Strip --}}
            <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                    <div class="p-2.5 sm:px-3.5">
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Guru Pengampu</p>
                        <p class="text-xs font-extrabold leading-tight mt-0.5 truncate">{{ $presensi->guru->karyawan->nama_lengkap ?? ($presensi->guru->nama_guru ?? '-') }}</p>
                    </div>
                    <div class="p-2.5 sm:px-3.5">
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Hari &amp; Tanggal</p>
                        <p class="text-xs font-extrabold leading-tight mt-0.5">{{ \Carbon\Carbon::parse($presensi->tanggal)->translatedFormat('l, d M Y') }}</p>
                    </div>
                    <div class="p-2.5 sm:px-3.5">
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Jam Pertemuan</p>
                        <p class="text-xs font-mono font-extrabold leading-tight mt-0.5">{{ substr($presensi->jam_mulai, 0, 5) }} - {{ substr($presensi->jam_selesai, 0, 5) }}</p>
                    </div>
                    <div class="p-2.5 sm:px-3.5">
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/75">Kelas &amp; Unit</p>
                        <p class="text-xs font-extrabold leading-tight mt-0.5 truncate">Kelas {{ $presensi->kelas->nama_kelas ?? '-' }} &bull; {{ $presensi->unit->nama_unit ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- 3. Jurnal Materi --}}
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-3">
                <label for="materi" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Materi / Pokok Pembahasan <span class="text-rose-500">*</span>
                </label>
                <textarea name="materi" id="materi" rows="2" required
                    placeholder="Tuliskan pokok materi, bab pelajaran, atau kegiatan belajar mengajar hari ini..."
                    class="w-full p-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 transition-colors resize-none">{{ old('materi', $presensi->materi) }}</textarea>
            </div>

            {{-- 4. Tabel Kehadiran Siswa --}}
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                                <th colspan="4" class="px-3.5 py-2 border-b border-white/15">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <i class="ti ti-users text-sm text-white/90"></i>
                                            <span class="text-xs font-extrabold tracking-wide">Daftar Kehadiran Siswa ({{ count($presensi->details) }} Siswa)</span>
                                        </div>
                                        <button type="button" id="btnHadirAll"
                                            class="h-7 px-2.5 rounded-lg bg-white text-slate-800 hover:bg-slate-100 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer">
                                            <i class="ti ti-checks text-xs text-emerald-700"></i>
                                            <span>Set Semua Hadir (H)</span>
                                        </button>
                                    </div>
                                </th>
                            </tr>
                            <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                <th class="py-1 px-2.5 w-10 text-center">No</th>
                                <th class="py-1 px-2.5">Santri / Siswa</th>
                                <th class="py-1 px-2.5 w-60 text-center">Status Kehadiran</th>
                                <th class="py-1 px-2.5 w-56">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[11px]">
                            @forelse ($presensi->details as $d)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-1 px-2.5 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                                    <td class="py-1 px-2.5">
                                        <div class="flex items-center gap-2">
                                            @if(!empty($d->siswa->pendaftaran->foto) && file_exists(public_path('storage/photos/pendaftaran/' . $d->siswa->pendaftaran->foto)))
                                                <img src="{{ asset('storage/photos/pendaftaran/' . $d->siswa->pendaftaran->foto) }}" alt="{{ $d->siswa->nama_lengkap ?? '' }}"
                                                    class="w-7 h-7 rounded-md object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div class="w-7 h-7 rounded-md bg-emerald-50 border border-emerald-200/70 flex items-center justify-center font-bold text-[10px] shrink-0"
                                                    style="color: {{ $themeColor1 }};">
                                                    {{ strtoupper(substr($d->siswa->nama_lengkap ?? 'S', 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-bold text-slate-800 leading-tight">{{ strtoupper($d->siswa->nama_lengkap ?? '-') }}</div>
                                                <div class="text-[10px] font-mono text-slate-400 leading-tight">
                                                    ID: {{ $d->siswa_id }}@if(!empty($d->siswa->nisn)) &bull; NISN: {{ $d->siswa->nisn }}@endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-1 px-2.5 text-center whitespace-nowrap">
                                        <div class="inline-flex p-0.5 bg-slate-100 rounded-md border border-slate-200/80 gap-0.5">
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status[{{ $d->siswa_id }}]" value="h" class="peer sr-only status-radio status-h" {{ strtolower($d->status) == 'h' ? 'checked' : '' }}>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold text-slate-600 transition inline-flex items-center justify-center peer-checked:bg-emerald-600 peer-checked:text-white">Hadir</span>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status[{{ $d->siswa_id }}]" value="i" class="peer sr-only status-radio status-i" {{ strtolower($d->status) == 'i' ? 'checked' : '' }}>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold text-slate-600 transition inline-flex items-center justify-center peer-checked:bg-blue-600 peer-checked:text-white">Izin</span>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status[{{ $d->siswa_id }}]" value="s" class="peer sr-only status-radio status-s" {{ strtolower($d->status) == 's' ? 'checked' : '' }}>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold text-slate-600 transition inline-flex items-center justify-center peer-checked:bg-amber-500 peer-checked:text-white">Sakit</span>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="status[{{ $d->siswa_id }}]" value="a" class="peer sr-only status-radio status-a" {{ strtolower($d->status) == 'a' ? 'checked' : '' }}>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold text-slate-600 transition inline-flex items-center justify-center peer-checked:bg-rose-600 peer-checked:text-white">Alpa</span>
                                            </label>
                                        </div>
                                    </td>
                                    <td class="py-1 px-2.5">
                                        <input type="text" name="keterangan[{{ $d->siswa_id }}]" value="{{ $d->keterangan }}" placeholder="Catatan (opsional)..."
                                            class="w-full h-[26px] px-2 rounded-md border border-slate-200 text-[11px] text-slate-700 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-500 transition-colors">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400">
                                        <i class="ti ti-users-minus text-2xl block mb-1"></i>
                                        <span class="text-xs font-medium">Tidak ada rincian siswa.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                    <a href="{{ route('presensi-mapel.index') }}"
                        class="h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-xs font-bold inline-flex items-center transition-colors">
                        Batal &amp; Kembali
                    </a>
                    <button type="submit" id="btnUpdatePresensi"
                        class="h-[34px] px-4 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-device-floppy text-sm"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    @push('myscript')
    <script>
        $(function() {
            $('#btnHadirAll').click(function(e) {
                e.preventDefault();
                $('.status-h').prop('checked', true).trigger('change');
            });

            $('#formEditPresensiMapel').submit(function(e) {
                const materi = $('#materi').val().trim();
                if (!materi) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Materi Wajib Diisi',
                        text: 'Silakan tuliskan pokok pembahasan atau materi pertemuan hari ini.',
                        icon: 'warning',
                        confirmButtonColor: '{{ $themeColor1 }}',
                        confirmButtonText: 'Mengerti'
                    });
                    $('#materi').focus();
                    return false;
                }
                $('#btnUpdatePresensi').prop('disabled', true).html('<i class="ti ti-loader animate-spin text-sm"></i><span>Menyimpan...</span>');
            });
        });
    </script>
    @endpush
@endsection
