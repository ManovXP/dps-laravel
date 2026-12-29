<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('struktur_pengurus', function (Blueprint $table) {
            $table->unsignedTinyInteger('level')->default(4)->after('foto');
        });

        DB::table('struktur_pengurus')
            ->select(['id', 'jabatan'])
            ->orderBy('id')
            ->get()
            ->each(function (object $person): void {
                $jabatan = Str::lower($person->jabatan);
                $level = match (true) {
                    Str::contains($jabatan, ['koordinator', 'koord.', 'kordinator', 'ketua divisi', 'kepala divisi']) => 3,
                    Str::contains($jabatan, 'ketua') && ! Str::contains($jabatan, 'wakil') => 1,
                    Str::contains($jabatan, ['wakil', 'sekretaris', 'bendahara', 'inti']) => 2,
                    default => 4,
                };

                DB::table('struktur_pengurus')
                    ->where('id', $person->id)
                    ->update(['level' => $level]);
            });
    }

    public function down(): void
    {
        Schema::table('struktur_pengurus', function (Blueprint $table) {
            $table->dropColumn('level');
        });
    }
};
