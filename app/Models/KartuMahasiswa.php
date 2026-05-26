<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuMahasiswa extends Model
{
    use HasFactory;

    protected $fillable = ['mahasiswa_id', 'no_kartu'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
