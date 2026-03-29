<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'nama',
        'nim',
        'alamat',
        'no_hp',
        'email',
        'status',
    ];

    // relasi ke peminjaman (nanti)
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_anggota');
    }

}
