<?php

namespace App\Http\Controllers;

use App\Exports\LaporanPembiayaanExport;
use App\Exports\LaporanRekapTahunanKoperasiExport;
use App\Exports\LaporanSimpananExport;
use App\Exports\LaporanTabunganExport;
use App\Models\Anggota;
use App\Models\Historibayarpembiayaan;
use App\Models\Jenissimpanan;
use App\Models\Jenistabungan;
use App\Models\Pembiayaan;
use App\Models\Simpanan;
use App\Models\Transaksitabungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporankoperasiController extends Controller
{
    public function index()
    {
        $data['anggota'] = Anggota::orderBy('no_anggota', 'asc')->get();
        $data['jenis_simpanan'] = Jenissimpanan::orderBy('kode_simpanan', 'asc')->get();
        $data['jenis_tabungan'] = Jenistabungan::orderBy('kode_tabungan', 'asc')->get();
        $data['start_year'] = 2020;
        return view('koperasi.laporan.index', $data);
    }

    /**
     * Build per-anggota annual matrix rows from pre-aggregated maps.
     */
    protected function buildPerAnggotaRows($anggotaList, array $saldoAwalMap, array $monthlyMap): array
    {
        $rows = [];
        foreach ($anggotaList as $a) {
            $no = $a->no_anggota;
            $saldoAwal = (float) ($saldoAwalMap[$no] ?? 0);
            $bulanData = $monthlyMap[$no] ?? [];

            $totalDebet = 0;
            $totalKredit = 0;
            $totalTx = 0;
            $bulan = [];
            for ($m = 1; $m <= 12; $m++) {
                $d = (float) ($bulanData[$m]['debet'] ?? 0);
                $k = (float) ($bulanData[$m]['kredit'] ?? 0);
                $tx = (int) ($bulanData[$m]['tx'] ?? 0);
                $bulan[$m] = ['debet' => $d, 'kredit' => $k];
                $totalDebet += $d;
                $totalKredit += $k;
                $totalTx += $tx;
            }

            // Skip members with zero activity and zero opening balance
            if ($saldoAwal == 0 && $totalTx === 0) {
                continue;
            }

            $rows[] = [
                'no_anggota' => $no,
                'nama_lengkap' => $a->nama_lengkap,
                'saldo_awal' => $saldoAwal,
                'bulan' => $bulan,
                'jumlah_transaksi' => $totalTx,
                'total_debet' => $totalDebet,
                'total_kredit' => $totalKredit,
                'saldo_akhir' => $saldoAwal + $totalDebet - $totalKredit,
            ];
        }
        return $rows;
    }

    public function cetaksimpanan(Request $request)
    {
        if ($request->tipe_laporan === 'tahunan') {
            $request->validate(['tahun' => 'required|integer']);
            $tahun = (int) $request->tahun;
            $awalTahun = "{$tahun}-01-01";
            $jenis_simpanan = Jenissimpanan::where('kode_simpanan', $request->kode_simpanan)->first();
            $anggotaFilter = Anggota::where('no_anggota', $request->no_anggota)->first();

            $anggotaQuery = Anggota::orderBy('no_anggota', 'asc');
            if (!empty($request->no_anggota)) {
                $anggotaQuery->where('no_anggota', $request->no_anggota);
            }
            $anggotaList = $anggotaQuery->get();

            $saldoAwalQuery = Simpanan::select(
                'no_anggota',
                DB::raw("SUM(CASE WHEN jenis_transaksi = 'S' THEN jumlah ELSE -jumlah END) as saldo")
            )->where('tanggal', '<', $awalTahun);

            $monthlyQuery = Simpanan::select(
                'no_anggota',
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('COUNT(*) as tx'),
                DB::raw("SUM(CASE WHEN jenis_transaksi = 'S' THEN jumlah ELSE 0 END) as debet"),
                DB::raw("SUM(CASE WHEN jenis_transaksi != 'S' THEN jumlah ELSE 0 END) as kredit")
            )->whereYear('tanggal', $tahun);

            if (!empty($request->kode_simpanan)) {
                $saldoAwalQuery->where('kode_simpanan', $request->kode_simpanan);
                $monthlyQuery->where('kode_simpanan', $request->kode_simpanan);
            }
            if (!empty($request->no_anggota)) {
                $saldoAwalQuery->where('no_anggota', $request->no_anggota);
                $monthlyQuery->where('no_anggota', $request->no_anggota);
            }

            $saldoAwalMap = $saldoAwalQuery->groupBy('no_anggota')->pluck('saldo', 'no_anggota')->toArray();
            $monthlyRaw = $monthlyQuery->groupBy('no_anggota', DB::raw('MONTH(tanggal)'))->get();

            $monthlyMap = [];
            foreach ($monthlyRaw as $item) {
                $monthlyMap[$item->no_anggota][(int) $item->bulan] = [
                    'debet' => (float) $item->debet,
                    'kredit' => (float) $item->kredit,
                    'tx' => (int) $item->tx,
                ];
            }

            $rows = $this->buildPerAnggotaRows($anggotaList, $saldoAwalMap, $monthlyMap);

            $judul = 'Rekap Tahunan Simpanan';
            $subParts = [$jenis_simpanan ? 'Jenis: ' . strtoupper($jenis_simpanan->jenis_simpanan) : 'Semua Jenis Simpanan'];
            if ($anggotaFilter) {
                $subParts[] = 'Anggota: ' . $anggotaFilter->nama_lengkap;
            }
            $subJudul = implode(' | ', $subParts);

            if ($request->has('exportButton')) {
                return Excel::download(
                    new LaporanRekapTahunanKoperasiExport($judul, $subJudul, $tahun, $rows, 'Setor', 'Tarik'),
                    "Rekap_Tahunan_Simpanan_{$tahun}_" . date('YmdHis') . '.xlsx'
                );
            }

            return view('koperasi.laporan.rekap_tahunan_cetak', [
                'judul' => $judul,
                'subJudul' => $subJudul,
                'tahun' => $tahun,
                'rows' => $rows,
                'debetLabel' => 'Setor',
                'kreditLabel' => 'Tarik',
                'debetShort' => 'Setor',
                'kreditShort' => 'Tarik',
            ]);
        }

        $request->validate([
            'dari' => 'required',
            'sampai' => 'required',
        ]);
        $jenis_simpanan = Jenissimpanan::where('kode_simpanan', $request->kode_simpanan)->first();
        $query = Simpanan::query();
        $query->select('koperasi_simpanan.*', 'nama_lengkap', 'jenis_simpanan', 'name');
        $query->join('koperasi_anggota', 'koperasi_simpanan.no_anggota', '=', 'koperasi_anggota.no_anggota');
        $query->join('koperasi_jenis_simpanan', 'koperasi_simpanan.kode_simpanan', '=', 'koperasi_jenis_simpanan.kode_simpanan');
        $query->leftJoin('users', 'koperasi_simpanan.id_petugas', '=', 'users.id');
        if (!empty($request->kode_simpanan)) {
            $query->where('koperasi_simpanan.kode_simpanan', $request->kode_simpanan);
        }

        if (!empty($request->no_anggota)) {
            $query->where('koperasi_simpanan.no_anggota', $request->no_anggota);
        }
        $query->whereBetween('tanggal', [$request->dari, $request->sampai]);
        $data['simpanan'] = $query->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['jenis_simpanan'] = $jenis_simpanan;

        if ($request->has('exportButton')) {
            return Excel::download(
                new LaporanSimpananExport($data['simpanan'], $request->dari, $request->sampai, $jenis_simpanan),
                'Laporan_Simpanan_' . date('YmdHis') . '.xlsx'
            );
        }

        return view('koperasi.laporan.simpanan_cetak', $data);
    }

    public function cetaktabungan(Request $request)
    {
        if ($request->tipe_laporan === 'tahunan') {
            $request->validate(['tahun' => 'required|integer']);
            $tahun = (int) $request->tahun;
            $awalTahun = "{$tahun}-01-01";
            $jenis_tabungan = Jenistabungan::where('kode_tabungan', $request->kode_tabungan)->first();

            $anggotaList = Anggota::orderBy('no_anggota', 'asc')->get();

            $saldoAwalQuery = Transaksitabungan::join('koperasi_tabungan', 'koperasi_tabungan_transaksi.no_rekening', '=', 'koperasi_tabungan.no_rekening')
                ->select(
                    'koperasi_tabungan.no_anggota',
                    DB::raw("SUM(CASE WHEN koperasi_tabungan_transaksi.jenis_transaksi = 'S' THEN koperasi_tabungan_transaksi.jumlah ELSE -koperasi_tabungan_transaksi.jumlah END) as saldo")
                )
                ->where('koperasi_tabungan_transaksi.tanggal', '<', $awalTahun);

            $monthlyQuery = Transaksitabungan::join('koperasi_tabungan', 'koperasi_tabungan_transaksi.no_rekening', '=', 'koperasi_tabungan.no_rekening')
                ->select(
                    'koperasi_tabungan.no_anggota',
                    DB::raw('MONTH(koperasi_tabungan_transaksi.tanggal) as bulan'),
                    DB::raw('COUNT(*) as tx'),
                    DB::raw("SUM(CASE WHEN koperasi_tabungan_transaksi.jenis_transaksi = 'S' THEN koperasi_tabungan_transaksi.jumlah ELSE 0 END) as debet"),
                    DB::raw("SUM(CASE WHEN koperasi_tabungan_transaksi.jenis_transaksi != 'S' THEN koperasi_tabungan_transaksi.jumlah ELSE 0 END) as kredit")
                )
                ->whereYear('koperasi_tabungan_transaksi.tanggal', $tahun);

            if (!empty($request->kode_tabungan)) {
                $saldoAwalQuery->where('koperasi_tabungan.kode_tabungan', $request->kode_tabungan);
                $monthlyQuery->where('koperasi_tabungan.kode_tabungan', $request->kode_tabungan);
            }

            $saldoAwalMap = $saldoAwalQuery->groupBy('koperasi_tabungan.no_anggota')->pluck('saldo', 'no_anggota')->toArray();
            $monthlyRaw = $monthlyQuery->groupBy('koperasi_tabungan.no_anggota', DB::raw('MONTH(koperasi_tabungan_transaksi.tanggal)'))->get();

            $monthlyMap = [];
            foreach ($monthlyRaw as $item) {
                $monthlyMap[$item->no_anggota][(int) $item->bulan] = [
                    'debet' => (float) $item->debet,
                    'kredit' => (float) $item->kredit,
                    'tx' => (int) $item->tx,
                ];
            }

            $rows = $this->buildPerAnggotaRows($anggotaList, $saldoAwalMap, $monthlyMap);

            $judul = 'Rekap Tahunan Tabungan';
            $subJudul = $jenis_tabungan ? 'Jenis: ' . strtoupper($jenis_tabungan->jenis_tabungan) : 'Semua Jenis Tabungan';

            if ($request->has('exportButton')) {
                return Excel::download(
                    new LaporanRekapTahunanKoperasiExport($judul, $subJudul, $tahun, $rows, 'Setor', 'Tarik'),
                    "Rekap_Tahunan_Tabungan_{$tahun}_" . date('YmdHis') . '.xlsx'
                );
            }

            return view('koperasi.laporan.rekap_tahunan_cetak', [
                'judul' => $judul,
                'subJudul' => $subJudul,
                'tahun' => $tahun,
                'rows' => $rows,
                'debetLabel' => 'Setor',
                'kreditLabel' => 'Tarik',
                'debetShort' => 'Setor',
                'kreditShort' => 'Tarik',
            ]);
        }

        $request->validate([
            'dari' => 'required',
            'sampai' => 'required',
        ]);
        $jenis_tabungan = Jenistabungan::where('kode_tabungan', $request->kode_tabungan)->first();
        $query = Transaksitabungan::query();
        $query->select('koperasi_tabungan_transaksi.*', 'koperasi_tabungan.no_anggota', 'nama_lengkap', 'jenis_tabungan', 'name');
        $query->join('koperasi_tabungan', 'koperasi_tabungan_transaksi.no_rekening', '=', 'koperasi_tabungan.no_rekening');
        $query->join('koperasi_anggota', 'koperasi_tabungan.no_anggota', '=', 'koperasi_anggota.no_anggota');
        $query->join('koperasi_jenis_tabungan', 'koperasi_tabungan.kode_tabungan', '=', 'koperasi_jenis_tabungan.kode_tabungan');
        $query->leftJoin('users', 'koperasi_tabungan_transaksi.id_petugas', '=', 'users.id');
        if (!empty($request->kode_tabungan)) {
            $query->where('koperasi_tabungan.kode_tabungan', $request->kode_tabungan);
        }
        $query->whereBetween('tanggal', [$request->dari, $request->sampai]);
        $data['simpanan'] = $query->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['jenis_tabungan'] = $jenis_tabungan;

        if ($request->has('exportButton')) {
            return Excel::download(
                new LaporanTabunganExport($data['simpanan'], $request->dari, $request->sampai, $jenis_tabungan),
                'Laporan_Tabungan_' . date('YmdHis') . '.xlsx'
            );
        }

        return view('koperasi.laporan.tabungan_cetak', $data);
    }

    public function cetakpembiayaan(Request $request)
    {
        if ($request->tipe_laporan === 'tahunan') {
            $request->validate(['tahun' => 'required|integer']);
            $tahun = (int) $request->tahun;
            $awalTahun = "{$tahun}-01-01";

            $anggotaList = Anggota::orderBy('no_anggota', 'asc')->get();

            $awalPinjamanMap = Pembiayaan::select(
                'no_anggota',
                DB::raw('SUM(jumlah + (jumlah * COALESCE(persentase, 0) / 100)) as total')
            )->where('tanggal', '<', $awalTahun)->groupBy('no_anggota')->pluck('total', 'no_anggota')->toArray();

            $awalBayarMap = Historibayarpembiayaan::join('koperasi_pembiayaan', 'koperasi_pembiayaan_historibayar.no_akad', '=', 'koperasi_pembiayaan.no_akad')
                ->select('koperasi_pembiayaan.no_anggota', DB::raw('SUM(koperasi_pembiayaan_historibayar.jumlah) as total'))
                ->where('koperasi_pembiayaan_historibayar.tanggal', '<', $awalTahun)
                ->groupBy('koperasi_pembiayaan.no_anggota')
                ->pluck('total', 'no_anggota')
                ->toArray();

            $saldoAwalMap = [];
            foreach ($anggotaList as $a) {
                $no = $a->no_anggota;
                $saldoAwalMap[$no] = (float) ($awalPinjamanMap[$no] ?? 0) - (float) ($awalBayarMap[$no] ?? 0);
            }

            $pencairanRaw = Pembiayaan::select(
                'no_anggota',
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('COUNT(*) as tx'),
                DB::raw('SUM(jumlah + (jumlah * COALESCE(persentase, 0) / 100)) as total')
            )->whereYear('tanggal', $tahun)->groupBy('no_anggota', DB::raw('MONTH(tanggal)'))->get();

            $angsuranRaw = Historibayarpembiayaan::join('koperasi_pembiayaan', 'koperasi_pembiayaan_historibayar.no_akad', '=', 'koperasi_pembiayaan.no_akad')
                ->select(
                    'koperasi_pembiayaan.no_anggota',
                    DB::raw('MONTH(koperasi_pembiayaan_historibayar.tanggal) as bulan'),
                    DB::raw('COUNT(*) as tx'),
                    DB::raw('SUM(koperasi_pembiayaan_historibayar.jumlah) as total')
                )
                ->whereYear('koperasi_pembiayaan_historibayar.tanggal', $tahun)
                ->groupBy('koperasi_pembiayaan.no_anggota', DB::raw('MONTH(koperasi_pembiayaan_historibayar.tanggal)'))
                ->get();

            $monthlyMap = [];
            foreach ($pencairanRaw as $p) {
                $m = (int) $p->bulan;
                $monthlyMap[$p->no_anggota][$m]['debet'] = (float) $p->total;
                $monthlyMap[$p->no_anggota][$m]['tx'] = ($monthlyMap[$p->no_anggota][$m]['tx'] ?? 0) + (int) $p->tx;
            }
            foreach ($angsuranRaw as $a) {
                $m = (int) $a->bulan;
                $monthlyMap[$a->no_anggota][$m]['kredit'] = (float) $a->total;
                $monthlyMap[$a->no_anggota][$m]['tx'] = ($monthlyMap[$a->no_anggota][$m]['tx'] ?? 0) + (int) $a->tx;
            }

            $rows = $this->buildPerAnggotaRows($anggotaList, $saldoAwalMap, $monthlyMap);

            $judul = 'Rekap Tahunan Pembiayaan';
            $subJudul = 'Mutasi Pencairan (Piutang) & Angsuran Pembiayaan per Anggota';

            if ($request->has('exportButton')) {
                return Excel::download(
                    new LaporanRekapTahunanKoperasiExport($judul, $subJudul, $tahun, $rows, 'Pencairan', 'Angsuran'),
                    "Rekap_Tahunan_Pembiayaan_{$tahun}_" . date('YmdHis') . '.xlsx'
                );
            }

            return view('koperasi.laporan.rekap_tahunan_cetak', [
                'judul' => $judul,
                'subJudul' => $subJudul,
                'tahun' => $tahun,
                'rows' => $rows,
                'debetLabel' => 'Pencairan',
                'kreditLabel' => 'Angsuran',
                'debetShort' => 'Cair',
                'kreditShort' => 'Bayar',
            ]);
        }

        $request->validate([
            'dari' => 'required',
            'sampai' => 'required',
        ]);

        $pembiayaan = Historibayarpembiayaan::select('koperasi_pembiayaan_historibayar.*', 'keperluan', 'koperasi_pembiayaan.no_anggota', 'nama_lengkap', 'name')
            ->join('koperasi_pembiayaan', 'koperasi_pembiayaan_historibayar.no_akad', '=', 'koperasi_pembiayaan.no_akad')
            ->join('koperasi_anggota', 'koperasi_pembiayaan.no_anggota', '=', 'koperasi_anggota.no_anggota')
            ->leftJoin('users', 'koperasi_pembiayaan_historibayar.id_petugas', '=', 'users.id')
            ->whereBetween('koperasi_pembiayaan_historibayar.tanggal', [$request->dari, $request->sampai])->get();
        $data['dari'] = $request->dari;
        $data['sampai'] = $request->sampai;
        $data['pembiayaan'] = $pembiayaan;

        if ($request->has('exportButton')) {
            return Excel::download(
                new LaporanPembiayaanExport($data['pembiayaan'], $request->dari, $request->sampai),
                'Laporan_Pembiayaan_' . date('YmdHis') . '.xlsx'
            );
        }

        return view('koperasi.laporan.pembiayaan_cetak', $data);
    }
}
