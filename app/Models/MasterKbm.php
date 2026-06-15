<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterKbm extends Model
{
    protected $fillable = ['mata_pelajaran', 'prota_prosem', 'capaian_pembelajaran'];

    public function agendaKbms()
    {
        return $this->hasMany(AgendaKbm::class);
    }
}