<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('kesan_pesans', function (Blueprint $table) {
            $table->string('kategori', 80)->default('Kegiatan DPS')->after('event_id');
            $table->foreignId('event_id')->nullable()->change();
        });
    }
    public function down(): void {
        Schema::table('kesan_pesans', function (Blueprint $table) {
            $table->dropColumn('kategori');
            $table->foreignId('event_id')->nullable(false)->change();
        });
    }
};
