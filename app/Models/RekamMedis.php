<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    public $timestamps = false; // <-- tambahkan ini

    protected $fillable = [
        'janji_temu_id',
        'dokter_id',
        'pasien_id',
        'diagnosa',
        'tindakan',
        'catatan',
        'tanggal_periksa',
    ];

    // relasi
    public function janji()
    {
        return $this->belongsTo(JanjiTemu::class, 'janji_temu_id');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }
}
