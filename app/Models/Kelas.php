<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'barcode',
        'deskripsi',
        'barcode_type',
        'latitude',
        'longitude',
        'radius'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function jadwalPelajaran()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function barcodeHistories()
    {
        return $this->hasMany(BarcodeHistory::class);
    }

    public function getCurrentBarcode()
    {
        return $this->barcode;
    }

    public function getBarcodeHistories()
    {
        return $this->barcodeHistories()->get();
    }

    public function getAllValidBarcodes()
    {
        // Return semua barcode yang pernah digunakan (masih aktif atau archived)
        return $this->barcodeHistories()->pluck('barcode')->toArray();
    }

    public function getBarcodeTypeDisplay()
    {
        return $this->barcode_type ?? 'QR';
    }

    public function hasKoordinat()
    {
        return $this->latitude && $this->longitude;
    }

    public function getKoordinatDisplay()
    {
        if ($this->hasKoordinat()) {
            return $this->latitude . ', ' . $this->longitude;
        }
        return 'Belum ditentukan';
    }
}
