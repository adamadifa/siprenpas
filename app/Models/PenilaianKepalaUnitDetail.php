<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianKepalaUnitDetail extends Model
{
    use HasFactory;

    protected $table = 'penilaian_kepala_unit_detail';
    protected $guarded = [];

    public function penilaian()
    {
        return $this->belongsTo(PenilaianKepalaUnit::class, 'penilaian_kepala_unit_id');
    }
}
