<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $guarded = ['id'];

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
            ->withPivot('angka');
    }

    public function getIpkAttribute()
    {
        $totalSks = $this->mataKuliahs->sum('sks');
        if ($totalSks == 0) return 0;

        $totalBobot = $this->mataKuliahs->reduce(function ($carry, $mk) {
            return $carry + ($this->angkaKeBobot($mk->pivot->angka) * $mk->sks);
        }, 0);

        return round($totalBobot / $totalSks, 2);
    }
    public function angkaKeBobot(int $angka): float
    {
        if ($angka >= 85) return 4.0;
        if ($angka >= 75) return 3.0;
        if ($angka >= 65) return 2.0;
        if ($angka >= 55) return 1.0;
        return 0.0;
    }
    public function angkaKeHuruf(int $angka): string
    {
        if ($angka >= 85) return 'A';
        if ($angka >= 75) return 'B';
        if ($angka >= 65) return 'C';
        if ($angka >= 55) return 'D';
        return 'E';
    }
}
