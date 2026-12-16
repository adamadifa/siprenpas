<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\PengaturanUmum;
use App\Models\PenilaianKepalaUnit;
use App\Models\PenilaianKepalaUnitDetail;
use App\Models\Tahunajaran;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class PenilaianKepalaUnitController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = PenilaianKepalaUnit::with(['unit', 'karyawan', 'tahunAjaran'])
            ->orderBy('tanggal_penilaian', 'desc')
            ->orderBy('id', 'desc');

        if ($user && !$user->hasRole('super admin') && $user->kode_unit != 'U06') {
            $query->where('kode_unit', $user->kode_unit);
        }

        if (!empty($request->nama_kepala)) {
            $search = $request->nama_kepala;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kepala', 'like', '%' . $search . '%')
                    ->orWhere('npp', 'like', '%' . $search . '%');
            });
        }

        if (!empty($request->kode_unit)) {
            $query->where('kode_unit', $request->kode_unit);
        }

        if (!empty($request->semester)) {
            $query->where('semester', $request->semester);
        }

        if (!empty($request->kode_ta)) {
            $query->where('kode_ta', $request->kode_ta);
        }

        $statsQuery = clone $query;
        $allForStats = $statsQuery->get(['kode_unit', 'nilai_akhir', 'total_skor']);

        $stats = [
            'total_penilaian' => $allForStats->count(),
            'rata_nilai' => $allForStats->count() > 0 ? round($allForStats->avg('nilai_akhir'), 2) : 0,
            'nilai_tertinggi' => $allForStats->count() > 0 ? round($allForStats->max('nilai_akhir'), 2) : 0,
            'jumlah_unit' => $allForStats->pluck('kode_unit')->unique()->count(),
        ];

        $penilaian = $query->paginate(20)->appends($request->all());
        $units = Unit::whereNotIn('kode_unit', ['U00', 'U06'])->orderBy('kode_unit')->get();
        $tahunajaran = Tahunajaran::orderBy('kode_ta', 'desc')->get();

        return view('msdm.penilaian_kepala_unit.index', compact('penilaian', 'units', 'tahunajaran', 'stats'));
    }

    public function create()
    {
        $units = Unit::whereNotIn('kode_unit', ['U00', 'U06'])->orderBy('kode_unit')->get();
        $karyawan = Karyawan::leftJoin('jabatan', 'karyawan.kode_jabatan', '=', 'jabatan.kode_jabatan')
            ->leftJoin('unit', 'karyawan.kode_unit', '=', 'unit.kode_unit')
            ->select('karyawan.npp', 'karyawan.nama_lengkap', 'karyawan.kode_unit', 'jabatan.nama_jabatan', 'unit.nama_unit')
            ->where('karyawan.status', 1)
            ->where(function ($q) {
                $q->where('karyawan.kode_jabatan', 'J07')
                    ->orWhere('jabatan.nama_jabatan', 'Kepala Unit');
            })
            ->orderBy('karyawan.nama_lengkap')
            ->get();
        $tahunajaran = Tahunajaran::orderBy('kode_ta', 'desc')->get();
        $taAktif = Tahunajaran::where('status', 1)->first();

        $aspek = PenilaianKepalaUnit::ASPEK_PENILAIAN;
        $kriteria = PenilaianKepalaUnit::KRITERIA_SKOR;

        return view('msdm.penilaian_kepala_unit.create', compact(
            'units',
            'karyawan',
            'tahunajaran',
            'taAktif',
            'aspek',
            'kriteria'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kepala' => 'required|string|max:150',
            'npp' => 'nullable|string|max:30',
            'kode_unit' => 'required|string|max:10',
            'semester' => 'required|in:Ganjil,Genap',
            'kode_ta' => 'nullable|string|max:20',
            'tanggal_penilaian' => 'required|date',
            'skor' => 'required|array|size:32',
            'skor.*' => 'required|integer|min:1|max:5',
            'sekretaris_pesantren' => 'nullable|string|max:100',
            'kabid_pendidikan' => 'nullable|string|max:100',
            'kabid_msdm' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
        ], [
            'nama_kepala.required' => 'Nama Kepala Unit wajib diisi.',
            'kode_unit.required' => 'Unit wajib dipilih.',
            'semester.required' => 'Semester wajib dipilih.',
            'tanggal_penilaian.required' => 'Tanggal penilaian wajib diisi.',
            'skor.required' => 'Semua 32 item penilaian wajib diisi.',
            'skor.size' => 'Seluruh 32 aspek penilaian harus diberi skor (1 - 5).',
            'skor.*.required' => 'Setiap item penilaian wajib dipilih skornya.',
        ]);

        $aspekList = PenilaianKepalaUnit::ASPEK_PENILAIAN;
        $skorInput = $request->input('skor', []);
        $totalSkor = array_sum(array_map('intval', $skorInput));
        $skorMaksimal = PenilaianKepalaUnit::SKOR_MAKSIMAL; // 32 x 5 = 160
        $nilaiAkhir = round(($totalSkor / $skorMaksimal) * 100, 2);
        $kategoriNilai = PenilaianKepalaUnit::tentukanKategori($nilaiAkhir);

        DB::beginTransaction();
        try {
            $penilaian = PenilaianKepalaUnit::create([
                'npp' => $request->npp,
                'nama_kepala' => $request->nama_kepala,
                'kode_unit' => $request->kode_unit,
                'semester' => $request->semester,
                'kode_ta' => $request->kode_ta,
                'tanggal_penilaian' => $request->tanggal_penilaian,
                'total_skor' => $totalSkor,
                'skor_maksimal' => $skorMaksimal,
                'nilai_akhir' => $nilaiAkhir,
                'kategori_nilai' => $kategoriNilai,
                'catatan' => $request->catatan,
                'penilai_id' => auth()->id(),
                'sekretaris_pesantren' => $request->sekretaris_pesantren ?: 'Edin Kholidin, M.Si',
                'kabid_pendidikan' => $request->kabid_pendidikan ?: 'Heru Pamungkas, S.Si',
                'kabid_msdm' => $request->kabid_msdm ?: 'Ani Iriani, S.Pd',
            ]);

            $details = [];
            $now = now();
            foreach ($aspekList as $no => $namaAspek) {
                $details[] = [
                    'penilaian_kepala_unit_id' => $penilaian->id,
                    'no_item' => $no,
                    'nama_aspek' => $namaAspek,
                    'skor' => (int) ($skorInput[$no] ?? 1),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            PenilaianKepalaUnitDetail::insert($details);

            DB::commit();

            return redirect()
                ->route('penilaiankepalaunit.show', Crypt::encrypt($penilaian->id))
                ->with('success', 'Angket Penilaian Kepala Unit berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $decryptedId = Crypt::decrypt($id);
        $penilaian = PenilaianKepalaUnit::with(['details', 'unit', 'karyawan', 'penilai', 'tahunAjaran'])
            ->findOrFail($decryptedId);

        $kriteria = PenilaianKepalaUnit::KRITERIA_SKOR;
        $rekapKolom = [];
        for ($s = 1; $s <= 5; $s++) {
            $rekapKolom[$s] = [
                'jumlah_item' => $penilaian->details->where('skor', $s)->count(),
                'jumlah_skor' => $penilaian->details->where('skor', $s)->sum('skor'),
            ];
        }

        return view('msdm.penilaian_kepala_unit.show', compact('penilaian', 'kriteria', 'rekapKolom'));
    }

    public function edit($id)
    {
        $decryptedId = Crypt::decrypt($id);
        $penilaian = PenilaianKepalaUnit::with('details')->findOrFail($decryptedId);

        $units = Unit::whereNotIn('kode_unit', ['U00', 'U06'])->orderBy('kode_unit')->get();
        $karyawan = Karyawan::leftJoin('jabatan', 'karyawan.kode_jabatan', '=', 'jabatan.kode_jabatan')
            ->leftJoin('unit', 'karyawan.kode_unit', '=', 'unit.kode_unit')
            ->select('karyawan.npp', 'karyawan.nama_lengkap', 'karyawan.kode_unit', 'jabatan.nama_jabatan', 'unit.nama_unit')
            ->where('karyawan.status', 1)
            ->where(function ($q) {
                $q->where('karyawan.kode_jabatan', 'J07')
                    ->orWhere('jabatan.nama_jabatan', 'Kepala Unit');
            })
            ->orderBy('karyawan.nama_lengkap')
            ->get();
        $tahunajaran = Tahunajaran::orderBy('kode_ta', 'desc')->get();
        $taAktif = Tahunajaran::where('status', 1)->first();

        $aspek = PenilaianKepalaUnit::ASPEK_PENILAIAN;
        $kriteria = PenilaianKepalaUnit::KRITERIA_SKOR;
        $existingSkor = $penilaian->details->pluck('skor', 'no_item')->toArray();

        return view('msdm.penilaian_kepala_unit.edit', compact(
            'penilaian',
            'units',
            'karyawan',
            'tahunajaran',
            'taAktif',
            'aspek',
            'kriteria',
            'existingSkor'
        ));
    }

    public function update(Request $request, $id)
    {
        $decryptedId = Crypt::decrypt($id);
        $penilaian = PenilaianKepalaUnit::findOrFail($decryptedId);

        $request->validate([
            'nama_kepala' => 'required|string|max:150',
            'npp' => 'nullable|string|max:30',
            'kode_unit' => 'required|string|max:10',
            'semester' => 'required|in:Ganjil,Genap',
            'kode_ta' => 'nullable|string|max:20',
            'tanggal_penilaian' => 'required|date',
            'skor' => 'required|array|size:32',
            'skor.*' => 'required|integer|min:1|max:5',
            'sekretaris_pesantren' => 'nullable|string|max:100',
            'kabid_pendidikan' => 'nullable|string|max:100',
            'kabid_msdm' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        $aspekList = PenilaianKepalaUnit::ASPEK_PENILAIAN;
        $skorInput = $request->input('skor', []);
        $totalSkor = array_sum(array_map('intval', $skorInput));
        $skorMaksimal = PenilaianKepalaUnit::SKOR_MAKSIMAL; // 32 x 5 = 160
        $nilaiAkhir = round(($totalSkor / $skorMaksimal) * 100, 2);
        $kategoriNilai = PenilaianKepalaUnit::tentukanKategori($nilaiAkhir);

        DB::beginTransaction();
        try {
            $penilaian->update([
                'npp' => $request->npp,
                'nama_kepala' => $request->nama_kepala,
                'kode_unit' => $request->kode_unit,
                'semester' => $request->semester,
                'kode_ta' => $request->kode_ta,
                'tanggal_penilaian' => $request->tanggal_penilaian,
                'total_skor' => $totalSkor,
                'skor_maksimal' => $skorMaksimal,
                'nilai_akhir' => $nilaiAkhir,
                'kategori_nilai' => $kategoriNilai,
                'catatan' => $request->catatan,
                'sekretaris_pesantren' => $request->sekretaris_pesantren ?: 'Edin Kholidin, M.Si',
                'kabid_pendidikan' => $request->kabid_pendidikan ?: 'Heru Pamungkas, S.Si',
                'kabid_msdm' => $request->kabid_msdm ?: 'Ani Iriani, S.Pd',
            ]);

            foreach ($aspekList as $no => $namaAspek) {
                PenilaianKepalaUnitDetail::updateOrCreate(
                    [
                        'penilaian_kepala_unit_id' => $penilaian->id,
                        'no_item' => $no,
                    ],
                    [
                        'nama_aspek' => $namaAspek,
                        'skor' => (int) ($skorInput[$no] ?? 1),
                    ]
                );
            }

            DB::commit();

            return redirect()
                ->route('penilaiankepalaunit.show', Crypt::encrypt($penilaian->id))
                ->with('success', 'Angket Penilaian Kepala Unit berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui penilaian: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $decryptedId = Crypt::decrypt($id);
        $penilaian = PenilaianKepalaUnit::findOrFail($decryptedId);
        $penilaian->delete();

        return redirect()
            ->route('penilaiankepalaunit.index')
            ->with('success', 'Data Penilaian Kepala Unit berhasil dihapus.');
    }

    public function cetak($id)
    {
        $decryptedId = Crypt::decrypt($id);
        $penilaian = PenilaianKepalaUnit::with(['details', 'unit', 'karyawan', 'tahunAjaran'])
            ->findOrFail($decryptedId);
        $pengaturan = PengaturanUmum::first();
        $kriteria = PenilaianKepalaUnit::KRITERIA_SKOR;

        $rekapKolom = [];
        for ($s = 1; $s <= 5; $s++) {
            $rekapKolom[$s] = [
                'jumlah_item' => $penilaian->details->where('skor', $s)->count(),
                'jumlah_skor' => $penilaian->details->where('skor', $s)->sum('skor'),
            ];
        }

        return view('msdm.penilaian_kepala_unit.cetak', compact('penilaian', 'pengaturan', 'kriteria', 'rekapKolom'));
    }
}
