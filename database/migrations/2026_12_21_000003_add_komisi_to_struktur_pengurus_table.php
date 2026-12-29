<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const KOMISI_ALIASES = [
        'danus' => 'Komisi 1 - Danus',
        'komisi 1 - danus' => 'Komisi 1 - Danus',
        'humas' => 'Komisi 2 - Humas',
        'komisi 2 - humas' => 'Komisi 2 - Humas',
        'orkes' => 'Komisi 3 - Orkes',
        'komisi 3 - orkes' => 'Komisi 3 - Orkes',
        'rohis' => 'Komisi 4 - Rohis',
        'komisi 4 - rohis' => 'Komisi 4 - Rohis',
        'seni' => 'Komisi 5 - Seni',
        'komisi 5 - seni' => 'Komisi 5 - Seni',
    ];

    public function up(): void
    {
        Schema::table('struktur_pengurus', function (Blueprint $table) {
            $table->string('komisi')->nullable()->after('divisi');
        });

        DB::table('struktur_pengurus')
            ->select(['id', 'divisi'])
            ->whereNotNull('divisi')
            ->orderBy('id')
            ->get()
            ->each(function (object $person): void {
                $legacyCommission = Str::lower(trim($person->divisi));
                $commission = self::KOMISI_ALIASES[$legacyCommission] ?? null;

                if ($commission !== null) {
                    DB::table('struktur_pengurus')
                        ->where('id', $person->id)
                        ->update(['komisi' => $commission]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('struktur_pengurus', function (Blueprint $table) {
            $table->dropColumn('komisi');
        });
    }
};
