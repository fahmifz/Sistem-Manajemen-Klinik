<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokters';

    protected $fillable = [
        'user_id',
        'spesialis',
        'no_str',
        'jadwal_praktek',
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function janjiTemus()
    {
        return $this->hasMany(JanjiTemu::class);
    }
}
