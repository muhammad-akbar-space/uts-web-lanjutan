<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = ['jurusan_id', 'nim', 'nama', 'email', 'jenis_kelamin', 'alamat'];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function kartuMahasiswa()
    {
        return $this->hasOne(KartuMahasiswa::class);
    }

    public function mataKuliahs()
    {
        return $this->belongsToMany(MataKuliah::class, 'nilais', 'mahasiswa_id', 'mata_kuliah_id')
            ->withPivot('angka')
            ->withTimestamps();
    }
}
