<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemain extends Model
{
    use HasFactory;

    protected $table = 'pemain';
    protected $primaryKey = 'id_pemain';

    protected $fillable = [
        'id_klub',
        'nama_pemain',
        'posisi',
        'kewarganegaraan',
        'nomor_punggung'
    ];

    public function klub()
    {
        return $this->belongsTo(Klub::class, 'id_klub', 'id_klub');
    }
}
