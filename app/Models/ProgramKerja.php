<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProgramKerja extends Model { protected $fillable=['nama','latar_belakang','tujuan','deskripsi','dokumentasi','tanggal_mulai','tanggal_selesai','anggaran','evaluasi','is_published']; protected function casts(): array {return ['tanggal_mulai'=>'date','tanggal_selesai'=>'date','anggaran'=>'decimal:2','is_published'=>'boolean'];} }
