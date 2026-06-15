<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeHistory extends Model
{
    protected $table = 'barcode_histories';

    protected $fillable = [
        'kelas_id',
        'barcode',
        'status',
        'started_at',
        'ended_at'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public static function findByBarcode($barcode)
    {
        return self::where('barcode', $barcode)->firstOrFail();
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}
