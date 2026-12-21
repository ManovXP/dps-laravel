<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable { use HasFactory, Notifiable; protected $fillable=['name','username','password','role','jabatan','is_active']; protected $hidden=['password','remember_token']; protected function casts(): array { return ['password'=>'hashed','is_active'=>'boolean']; } }
