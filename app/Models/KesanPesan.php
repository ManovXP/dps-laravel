<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class KesanPesan extends Model { protected $fillable=['event_id','kategori','nama','rating','kesan','pesan','is_approved']; protected function casts(): array {return ['is_approved'=>'boolean'];} public function event(){return $this->belongsTo(Event::class);} }
