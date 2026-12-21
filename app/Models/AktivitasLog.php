<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AktivitasLog extends Model
{
    protected $table = 'aktivitas_logs';

    protected $fillable = [
        'user_id',
        'aktivitas',
        'detail',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $activity, ?string $detail = null): self
    {
        return self::create([
            'user_id' => Auth::id(),
            'aktivitas' => $activity,
            'detail' => $detail,
        ]);
    }
}
