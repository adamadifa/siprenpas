<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianKepalaUnit extends Model
{
    use HasFactory;

    protected $table = 'penilaian_kepala_unit';
    protected $guarded = [];

    public const SKOR_MAKSIMAL = 160; // 32 item x 5 opsi

    public const KRITERIA_SKOR = [
        1 => ['label' => 'Sangat Kurang', 'desc' => 'Tidak Ada', 'persen' => '20%'],
        2 => ['label' => 'Kurang', 'desc' => 'Ada tapi sebagian besar jarang diisi', 'persen' => '40%'],
        3 => ['label' => 'Cukup', 'desc' => 'Ada sebagian besar sering diisi', 'persen' => '60%'],
        4 => ['label' => 'Baik', 'desc' => 'Ada dan lengkap diisi', 'persen' => '80%'],
        5 => ['label' => 'Sangat Baik', 'desc' => 'Ada dan sangat lengkap diisi', 'persen' => '100%'],
    ];

    public const ASPEK_PENILAIAN = [
        1 => 'Struktur organisasi',
        2 => 'SK pembagian tugas',
        3 => 'Jadwal piket SDM',
        4 => 'Jadwal supervisi SDM',
        5 => 'Tata tertib SDM',
        6 => 'Catatan anekdot pegawai',
        7 => 'Daftar konseling kedisiplinan pegawai',
        8 => 'Jobdes, tugas harian sampai tahunan SDM',
        9 => 'Program kerja kepala',
        10 => 'Agenda harian kepala',
        11 => 'Visi misi lembaga',
        12 => 'Sosialisasi visi misi dan program sekolah kepada sdm dan orangtua siswa',
        13 => 'RKAS',
        14 => 'Buku pengontrolan keuangan sekolah',
        15 => 'Notulen Rapat yang terpisah',
        16 => 'Struktur Kurikulum',
        17 => 'Silabus',
        18 => 'Program pembelajaran atau target pembelajaran tahunan sampai harian',
        19 => 'Kalender pendidikan',
        20 => 'RPP',
        21 => 'Daftar penilaian harian sampai semesteran',
        22 => 'Daftar prestasi siswa',
        23 => 'Buku catatan bakat dan minat anak atau anekdot record santri',
        24 => 'Jadwal pelajaran',
        25 => 'Proposal kegiatan Ekskul',
        26 => 'Dokumen MPLS atau mata muda',
        27 => 'Absensi',
        28 => 'Data siswa yang lengkap',
        29 => 'Tata tertib siswa',
        30 => 'Program BK',
        31 => 'Administrasi sarpras awal tahun',
        32 => 'Format pengontrolan kebersihan',
    ];

    public function details()
    {
        return $this->hasMany(PenilaianKepalaUnitDetail::class, 'penilaian_kepala_unit_id')->orderBy('no_item');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'kode_unit', 'kode_unit');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'npp', 'npp');
    }

    public function penilai()
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(Tahunajaran::class, 'kode_ta', 'kode_ta');
    }

    /**
     * Hitung kategori nilai akhir (0 - 100%)
     */
    public static function tentukanKategori(float $nilaiAkhir): string
    {
        if ($nilaiAkhir >= 85) {
            return 'Sangat Baik';
        }
        if ($nilaiAkhir >= 70) {
            return 'Baik';
        }
        if ($nilaiAkhir >= 55) {
            return 'Cukup';
        }
        if ($nilaiAkhir >= 40) {
            return 'Kurang';
        }

        return 'Sangat Kurang';
    }
}
