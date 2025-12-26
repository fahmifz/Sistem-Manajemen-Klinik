<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $fillable = [
        'user_id',
        'nik',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_hp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function janjiTemus()
    {
        return $this->hasMany(JanjiTemu::class);
    }
}
