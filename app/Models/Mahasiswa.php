<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // protected $primaryKey = 'id'; // sesuaikan dengan nama kolom primary key
    // public $incrementing = true; // atur ke true jika primary key auto-increment
    // protected $keyType = 'int'; // atur tipe data primary key
    protected $table = 'mahasiswas'; // sesuaikan dengan nama tabel

    // kolom yang boleh diisi
    protected $fillable = [
        'nama',
        'nim',
        'id_dosen',
    ];

    // relasi ke tabel wali (One to One)
    public function wali()
    {
        return $this->hasOne(Wali::class, 'id_mahasiswa', 'id');
    }

    // relasi ke tabel dosen (Many to One)
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id');
    }

    // relasi ke tabel hobi (Many to Many)
    public function hobis()
    {
        return $this->belongsToMany(Hobi::class, 'mahasiswa_hobi', 'id_mahasiswa', 'id_hobi');
    }
}