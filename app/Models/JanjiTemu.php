<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JanjiTemu extends Model
{
    protected $fillable = [
        'user_id','pasien_id','dokter_id','tanggal','jam','keluhan','status'
    ];

        public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

        public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }


        public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rekamMedis()
    {
        return $this->hasOne(RekamMedis::class, 'janji_temu_id');
    }


}
