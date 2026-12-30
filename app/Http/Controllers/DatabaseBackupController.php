<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use PDO;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatabaseBackupController extends Controller
{
    public function download(): StreamedResponse
    {
        $pdo = DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        $filename = 'backup_' . $dbName . '_' . now()->format('Y-m-d_H-i-s') . '.sql';

        return response()->streamDownload(function () use ($pdo, $dbName) {
            set_time_limit(0);

            echo "-- Backup Database: `{$dbName}`\n";
            echo "-- Tanggal: " . now()->toDateTimeString() . "\n\n";
            echo "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

            // Ambil semua tabel (kecuali SQL View)
            $tables = $pdo
                ->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")
                ->fetchAll(PDO::FETCH_COLUMN, 0);

            foreach ($tables as $table) {
                $safeTable = str_replace('`', '``', $table);

                // 1. Struktur tabel
                echo "DROP TABLE IF EXISTS `{$safeTable}`;\n";
                $createRow = $pdo->query("SHOW CREATE TABLE `{$safeTable}`")->fetch(PDO::FETCH_ASSOC);
                $createSql = $createRow['Create Table'] ?? array_values($createRow)[1];
                echo $createSql . ";\n\n";

                // 2. Isi data tabel (dibaca baris per baris agar hemat RAM)
                $stmt = $pdo->query("SELECT * FROM `{$safeTable}`");

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $columns = array_map(
                        fn ($col) => '`' . str_replace('`', '``', $col) . '`',
                        array_keys($row)
                    );

                    $values = array_map(function ($val) use ($pdo) {
                        if (is_null($val)) {
                            return 'NULL';
                        }
                        if (is_int($val) || is_float($val)) {
                            return (string) $val;
                        }
                        return $pdo->quote((string) $val);
                    }, array_values($row));

                    echo "INSERT INTO `{$safeTable}` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                }

                echo "\n";
            }

            echo "SET FOREIGN_KEY_CHECKS = 1;\n";
        }, $filename, [
            'Content-Type' => 'application/sql',
        ]);
    }
}