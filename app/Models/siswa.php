<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
     // 1. Beritahu Laravel bahwa primary key tabel ini adalah NIS
    protected $primaryKey = 'NIS';

    // 2. Beritahu Laravel jika NIS bukan auto-increment (opsional, tapi disarankan untuk NIS/NISN)
    public $incrementing = false;

    // 3. Beritahu tipe data NIS jika di database berupa varchar/string (opsional)
    protected $keyType = 'string';
    
    protected $fillable = [
        'NIS',
        'foto',
        'nama',
        'kelas',
        'alamat'
    ];
}
