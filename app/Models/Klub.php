<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Klub extends Model
{
    use HasFactory;

    protected $table = 'klubs';
    protected $primaryKey = 'id_klub';

    protected $fillable = [
        'nama_klub',
        'kota',
        'stadion',
        'tahun_berdiri',
        'deskripsi',
        'foto'
    ];

    public function pemain()
    {
        return $this->hasMany(Pemain::class, 'id_klub', 'id_klub');
    }

    public function pelatih()
    {
        return $this->hasMany(Pelatih::class, 'id_klub', 'id_klub');
    }
}
