<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Aspirasi extends Model { protected $fillable=['tracking_hash','kelas','kategori','isi','status','rekap','progres','evaluasi','catatan','submitted_at','approved_at','approved_by','revision_note','rekap_submitted_at']; protected function casts(): array { return ['submitted_at'=>'datetime','approved_at'=>'datetime','rekap_submitted_at'=>'datetime']; } public function pembina(){return $this->belongsTo(User::class,'approved_by');} }
