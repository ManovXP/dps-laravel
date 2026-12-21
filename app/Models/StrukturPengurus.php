<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrukturPengurus extends Model
{
    protected $table = 'struktur_pengurus';

    protected $fillable = [
        'nama',
        'jabatan',
        'divisi',
        'foto',
        'urutan',
    ];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }
}
