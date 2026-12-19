@extends('layouts.app')
@section('titlepage', 'Presensi Mata Pelajaran')

@section('content')
    @php
        $themeColor1 = $general_setting->theme_color_1 ?? '#064e3b';
        $totalPresensi = $presensi->total();
        $adaMateri = $presensi->filter(fn($p) => !empty($p->materi))->count();
        $tanpaMateri = $presensi->count() - $adaMateri;
        $taLabel = $semuaTa->firstWhere('kode_ta', $selectedKodeTa)->tahun_ajaran ?? '-';
        $hasFilter = request('kode_unit') || request('kode_kelas') || request('tanggal') || (request('kode_ta') && request('kode_ta') != ($semuaTa->firstWhere('status', 1)->kode_ta ?? ''));
    @endphp

    <div class="w-full space-y-3.5" x-data="{ viewMode: localStorage.getItem('presensi_mapel_view_mode') || 'card' }"
        x-init="$watch('viewMode', val => localStorage.setItem('presensi_mapel_view_mode', val))">

        {{-- 1. Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-800 tracking-tight leading-none">Presensi Mata Pelajaran</h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Monitoring, rekapitulasi, &amp; pencatatan presensi siswa per mata pelajaran (TA <strong class="text-slate-600">{{ $taLabel }}</strong>).
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button" id="btnInputPresensi"
                    class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer shrink-0"
                    style="background-color: {{ $themeColor1 }};">
                    <i class="ti ti-plus text-sm"></i>
                    <span>Input Presensi</span>
                </button>
            </div>
        </div>

        {{-- 2. Statistic Strip --}}
        <div class="rounded-xl shadow-sm overflow-hidden text-white" style="background-color: {{ $themeColor1 }};">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Total Pertemuan</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($totalPresensi, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-checklist text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Dengan Materi</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($adaMateri, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-notes text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Tanpa Materi</p>
                        <p class="text-lg font-extrabold leading-tight mt-0.5">{{ number_format($tanpaMateri, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-notes-off text-base text-white"></i>
                    </div>
                </div>
                <div class="p-3 sm:px-4 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/75">Tahun Ajaran</p>
                        <p class="text-base font-extrabold leading-tight mt-0.5">{{ $taLabel }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="ti ti-calendar-event text-base text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Filter Toolbar & View Switcher --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-2.5">
            <form action="{{ route('presensi-mapel.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center gap-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 flex-1 min-w-0">
                    <div class="relative">
                        <select name="kode_ta" id="filter_kode_ta"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            @foreach ($semuaTa as $ta)
                                <option value="{{ $ta->kode_ta }}" {{ $selectedKodeTa == $ta->kode_ta ? 'selected' : '' }}>
                                    {{ $ta->tahun_ajaran }} {{ $ta->status == 1 ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    @if ((auth()->user()->kode_unit == 'U06' || auth()->user()->hasRole('super admin')) && !auth()->user()->hasRole('guru'))
                        <div class="relative">
                            <select name="kode_unit" id="filter_kode_unit"
                                class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="">Semua Unit</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->kode_unit }}" {{ request('kode_unit') == $unit->kode_unit ? 'selected' : '' }}>
                                        {{ $unit->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    @endif

                    <div class="relative">
                        <select name="kode_kelas" id="filter_kode_kelas"
                            class="w-full h-[34px] pl-2.5 pr-7 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 bg-white appearance-none focus:outline-none focus:border-emerald-500 transition-colors cursor-pointer">
                            <option value="">Semua Kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->kode_kelas }}" {{ request('kode_kelas') == $k->kode_kelas ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} ({{ $k->unit->nama_unit ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <i class="ti ti-calendar text-slate-400 text-sm absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" name="tanggal" id="filter_tanggal" value="{{ request('tanggal') }}" placeholder="Pilih Tanggal..."
                            class="w-full h-[34px] pl-8 pr-3 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:border-emerald-500 transition-colors flatpickr-date cursor-pointer">
                    </div>
                </div>

                <div class="flex items-center justify-between xl:justify-end gap-2 shrink-0">
                    <div class="flex items-center gap-1.5">
                        <button type="submit"
                            class="h-[34px] px-3.5 rounded-lg text-white text-xs font-bold hover:opacity-90 transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                            <i class="ti ti-search text-xs"></i>
                            <span>Cari</span>
                        </button>
                        @if($hasFilter)
                            <a href="{{ route('presensi-mapel.index') }}" title="Reset semua filter"
                                class="h-[34px] w-[34px] rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                <i class="ti ti-refresh text-xs"></i>
                            </a>
                        @endif
                    </div>

                    {{-- View Mode Switcher --}}
                    <div class="inline-flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80 h-[34px]">
                        <button type="button" @click="viewMode = 'card'"
                            :class="viewMode === 'card' ? 'bg-white text-slate-800 shadow-xs' : 'text-slate-500 hover:text-slate-700'"
                            class="h-[28px] px-2.5 rounded-md text-[11px] font-bold transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i class="ti ti-layout-grid text-xs"></i>
                            <span class="hidden sm:inline">Kartu</span>
                        </button>
                        <button type="button" @click="viewMode = 'table'"
                            :class="viewMode === 'table' ? 'bg-white text-slate-800 shadow-xs' : 'text-slate-500 hover:text-slate-700'"
                            class="h-[28px] px-2.5 rounded-md text-[11px] font-bold transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i class="ti ti-table text-xs"></i>
                            <span class="hidden sm:inline">Tabel</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- 4A. Card View (Compact Full-Width List) --}}
        <div x-show="viewMode === 'card'" x-cloak class="space-y-2">
            @forelse ($presensi as $p)
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-300/80 hover:shadow-sm transition-all p-3">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                <i class="ti ti-checklist text-lg" style="color: {{ $themeColor1 }};"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="text-[13px] font-bold text-slate-800 truncate">{{ $p->mata_pelajaran->nama_matpel ?? '-' }}</h3>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                                        Kelas {{ $p->kelas->nama_kelas ?? '-' }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $p->unit->nama_unit ?? '-' }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('l, d M Y') }}</span>
                                    <span class="font-mono font-semibold text-emerald-700">{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>Guru: <strong class="text-slate-700">{{ $p->guru->karyawan->nama_lengkap ?? ($p->guru->nama_guru ?? '-') }}</strong></span>
                                </div>
                                @if(!empty($p->materi))
                                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-1"><strong class="text-slate-600">Materi:</strong> {{ $p->materi }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1.5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 lg:pl-3 lg:border-l border-slate-100">
                            <a href="{{ route('presensi-mapel.edit', Crypt::encrypt($p->id)) }}"
                                class="h-7 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors">
                                <i class="ti ti-edit text-xs"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('presensi-mapel.delete', Crypt::encrypt($p->id)) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="btn-delete-presensi h-7 px-2.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/70 text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                    data-mapel="{{ $p->mata_pelajaran->nama_matpel ?? 'Mata Pelajaran' }}"
                                    data-kelas="{{ $p->kelas->nama_kelas ?? '' }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('l, d M Y') }}">
                                    <i class="ti ti-trash text-xs"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                        <i class="ti ti-calendar-off text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Belum Ada Data Presensi Pembelajaran</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Silakan lakukan pencatatan presensi siswa dengan menekan tombol Input Presensi.</p>
                </div>
            @endforelse
        </div>

        {{-- 4B. Table View --}}
        <div x-show="viewMode === 'table'" x-cloak class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="7" class="px-3.5 py-2 border-b border-white/15">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-checklist text-sm text-white/90"></i>
                                        <span class="text-xs font-extrabold tracking-wide">Daftar Presensi Mata Pelajaran</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $totalPresensi }} Data</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-white/90 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                            <th class="py-1.5 px-3 w-12 text-center">No</th>
                            <th class="py-1.5 px-3 w-44">Tanggal &amp; Waktu</th>
                            <th class="py-1.5 px-3">Mata Pelajaran</th>
                            <th class="py-1.5 px-3 w-36">Kelas &amp; Unit</th>
                            <th class="py-1.5 px-3">Guru Pengampu</th>
                            <th class="py-1.5 px-3">Materi</th>
                            <th class="py-1.5 px-3 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($presensi as $p)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-semibold text-slate-400">
                                    {{ $loop->iteration + ($presensi->currentPage() - 1) * $presensi->perPage() }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('l, d M Y') }}</div>
                                    <div class="text-[11px] font-mono font-semibold text-emerald-700">{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-bold text-slate-800">{{ $p->mata_pelajaran->nama_matpel ?? '-' }}</div>
                                    @if(!empty($p->mata_pelajaran->kelompok))
                                        <span class="text-[10px] text-slate-500">Kelompok {{ $p->mata_pelajaran->kelompok }}</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70 inline-block">
                                        Kelas {{ $p->kelas->nama_kelas ?? '-' }}
                                    </span>
                                    <div class="text-[10px] text-slate-500 mt-0.5">{{ $p->unit->nama_unit ?? '-' }}</div>
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-semibold text-slate-700">{{ $p->guru->karyawan->nama_lengkap ?? ($p->guru->nama_guru ?? '-') }}</div>
                                    @if(!empty($p->guru->karyawan->npp))
                                        <div class="text-[10px] font-mono text-slate-400">NPP: {{ $p->guru->karyawan->npp }}</div>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 max-w-xs">
                                    @if(!empty($p->materi))
                                        <p class="text-slate-600 line-clamp-2">{{ $p->materi }}</p>
                                    @else
                                        <span class="text-[10px] text-slate-400 italic">Tanpa materi</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('presensi-mapel.edit', Crypt::encrypt($p->id)) }}" title="Edit Presensi"
                                            class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/70 inline-flex items-center justify-center transition-colors">
                                            <i class="ti ti-edit text-xs"></i>
                                        </a>
                                        <form method="POST" action="{{ route('presensi-mapel.delete', Crypt::encrypt($p->id)) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" title="Hapus Presensi"
                                                class="btn-delete-presensi w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                data-mapel="{{ $p->mata_pelajaran->nama_matpel ?? 'Mata Pelajaran' }}"
                                                data-kelas="{{ $p->kelas->nama_kelas ?? '' }}"
                                                data-tanggal="{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('l, d M Y') }}">
                                                <i class="ti ti-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    <i class="ti ti-calendar-off text-2xl block mb-1"></i>
                                    <span class="text-xs font-medium">Belum ada data presensi pembelajaran.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="pt-1">
            {{ $presensi->links('vendor.pagination.custom-tailwind') }}
        </div>
    </div>

    <x-modal-form id="mdlInputPresensi" size="modal-lg" show="loadInputPresensi" title="" icon="ti ti-calendar-plus" />
@endsection

@push('myscript')
<script>
    $(function() {
        if (typeof flatpickr === 'function') {
            $('#filter_tanggal').flatpickr({
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d-m-Y",
                allowInput: true
            });
        }

        const loading = `
            <div class="p-8 flex flex-col items-center justify-center text-center">
                <div class="w-8 h-8 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin mb-2"></div>
                <p class="text-xs font-semibold text-slate-500">Memuat formulir presensi...</p>
            </div>
        `;

        $("#btnInputPresensi").click(function() {
            $('#mdlInputPresensi').modal("show");
            $("#mdlInputPresensi").find("#loadInputPresensi").html(loading);
            $("#mdlInputPresensi").find(".modal-title").text("Pilih Jadwal Presensi Siswa");
            $("#loadInputPresensi").load("{{ route('presensi-mapel.create') }}");
        });

        $("#filter_kode_unit, #filter_kode_ta").change(function() {
            let kode_unit = $("#filter_kode_unit").val();
            const kode_ta = $("#filter_kode_ta").val();
            if (!$("#filter_kode_unit").length) {
                kode_unit = "{{ auth()->user()->kode_unit }}";
            }
            if (kode_unit) {
                $("#filter_kode_kelas").html('<option value="">Memuat...</option>').prop('disabled', true);
                $.ajax({
                    url: "{{ route('jadwal-pelajaran.get-data-by-unit') }}",
                    type: "POST",
                    data: { _token: "{{ csrf_token() }}", kode_unit: kode_unit, kode_ta: kode_ta },
                    success: function(res) {
                        let opt = '<option value="">Semua Kelas</option>';
                        if (res.kelas && res.kelas.length > 0) {
                            $.each(res.kelas, function(idx, item) { opt += `<option value="${item.kode_kelas}">${item.nama_kelas}</option>`; });
                        }
                        $("#filter_kode_kelas").html(opt).prop('disabled', false);
                    },
                    error: function() {
                        $("#filter_kode_kelas").html('<option value="">Semua Kelas</option>').prop('disabled', false);
                    }
                });
            }
        });

        $(document).on('click', '.btn-delete-presensi', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const mapel = $(this).data('mapel') || 'Mata Pelajaran';
            const kelas = $(this).data('kelas') || '';
            const tanggal = $(this).data('tanggal') || '';

            window.showDeleteConfirm({
                title: 'Hapus Data Presensi?',
                html: `Presensi <strong class="text-slate-800">${mapel}</strong>${kelas ? ` (Kelas ${kelas})` : ''}${tanggal ? ` tanggal ${tanggal}` : ''} akan dihapus permanen.`,
                confirmText: 'Ya, Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
