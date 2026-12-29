<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DpsEventSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Rapat Kerja DPS',
            'Forum Aspirasi Siswa',
            'LDKS & Pelatihan Kepemimpinan',
            'Evaluasi Program Kerja Semester',
        ] as $name) {
            DB::table('events')->updateOrInsert(
                ['nama' => $name],
                [
                    'deskripsi' => 'Bagikan kesan dan pesanmu untuk evaluasi kegiatan.',
                    'tanggal' => now()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
