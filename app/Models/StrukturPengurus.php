<?php

namespace App\Models;

use App\Support\PublicStorageUrl;
use Illuminate\Database\Eloquent\Model;

class StrukturPengurus extends Model
{
    public const COMMISSIONS = [
        'Komisi 1 - Danus',
        'Komisi 2 - Humas',
        'Komisi 3 - Orkes',
        'Komisi 4 - Rohis',
        'Komisi 5 - Seni',
    ];

    protected $table = 'struktur_pengurus';

    protected $fillable = [
        'nama',
        'jabatan',
        'divisi',
        'komisi',
        'level',
        'foto',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function getFotoUrlAttribute(): ?string
    {
        return PublicStorageUrl::make($this->getAttribute('foto'));
    }
}
