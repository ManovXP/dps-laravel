<?php
namespace App\Models;

use App\Support\PublicStorageUrl;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'file', 'tanggal_kegiatan'];

    protected function casts(): array
    {
        return ['tanggal_kegiatan' => 'date'];
    }

    public function getFileUrlAttribute(): ?string
    {
        return PublicStorageUrl::make($this->getAttribute('file'));
    }
}
