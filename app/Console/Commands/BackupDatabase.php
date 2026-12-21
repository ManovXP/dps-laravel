<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'dps:backup';

    protected $description = 'Create a scheduled DPS SQL backup';

    public function handle(): int
    {
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);

        $name = 'dps-backup-' . now()->format('Ymd-His') . '.sql';
        $path = $directory . DIRECTORY_SEPARATOR . $name;
        $tables = [
            'users',
            'aspirasis',
            'program_kerjas',
            'madings',
            'galeris',
            'events',
            'kesan_pesans',
            'kategori_kontens',
            'struktur_pengurus',
        ];

        $out = "-- DPS SMAIT Nurul Fikri backup\nSET FOREIGN_KEY_CHECKS=0;\n";
        foreach ($tables as $table) {
            if (! DB::getSchemaBuilder()->hasTable($table)) {
                continue;
            }
            $out .= "\n-- Table: {$table}\n";
            foreach (DB::table($table)->get() as $row) {
                $values = (array) $row;
                $columns = array_keys($values);
                $quoted = array_map(
                    fn ($value) => $value === null ? 'NULL' : DB::getPdo()->quote((string) $value),
                    array_values($values)
                );
                $out .= 'INSERT INTO `' . $table . '` (`' .
                    implode('`, `', $columns) . '`) VALUES (' .
                    implode(',', $quoted) . ");\n";
            }
        }
        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($path, $out);

        DB::table('backups')->insert([
            'nama_file' => $name,
            'status' => 'Berhasil',
            'created_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return self::SUCCESS;
    }
}
