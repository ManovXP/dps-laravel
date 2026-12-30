<?php
namespace App\Models;

use App\Support\PublicStorageUrl;
use Illuminate\Database\Eloquent\Model;

class Mading extends Model
{
    protected $fillable = [
        'judul', 'isi', 'kategori', 'gambar', 'status', 'submitted_by',
        'approved_by', 'published_at', 'expires_at', 'rejection_note',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function getGambarUrlAttribute(): ?string
    {
        return PublicStorageUrl::make($this->getAttribute('gambar'));
    }
}
