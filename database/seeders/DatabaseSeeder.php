<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (
            [
                ['Administrator DPS', 'admin', 'admin', 'Ketua'],
                ['Pengurus DPS', 'pengurus', 'pengurus', 'Humas'],
                ['Pembina DPS', 'pembina', 'pembina', 'Pembina'],
            ] as [$name, $username, $role, $jabatan]
        ) {
            DB::table('users')->updateOrInsert(
                ['username' => $username],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role' => $role,
                    'jabatan' => $jabatan,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        foreach (
            ['Fasilitas', 'Akademik', 'Organisasi: OSIS', 'Organisasi: KOPSIS', 'Organisasi: Pramuka', 'Organisasi: DPS', 'Ekstrakurikuler'] as $name
        ) {
            DB::table('kategori_kontens')->updateOrInsert(
                ['jenis' => 'aspirasi', 'nama' => $name],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        foreach (['Aspirasi', 'Kreativitas', 'Pengumuman'] as $name) {
            DB::table('kategori_kontens')->updateOrInsert(
                ['jenis' => 'mading', 'nama' => $name],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        DB::table('events')->insertOrIgnore([
            'id' => 1,
            'nama' => 'Kegiatan DPS',
            'deskripsi' => 'Bagikan kesan dan pesanmu untuk evaluasi kegiatan.',
            'tanggal' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->call(DpsEventSeeder::class);
    }
}
