<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgendaKbm extends Model
{
    use HasFactory;

    protected $fillable = [
        'absensi_id',
        'master_kbm_id',
        'materi',
        'catatan',
        'jml_hadir',
        'jml_sakit',
        'jml_izin',
        'jml_alfa',
    ];

    public function absensi()
    {
        return $this->belongsTo(Absensi::class);
    }

    public function masterKbm()
    {
        return $this->belongsTo(MasterKbm::class);
    }
}