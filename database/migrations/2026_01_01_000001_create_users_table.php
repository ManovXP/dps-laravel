<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('username')->unique();$t->string('password');$t->enum('role',['pengurus','admin','pembina']);$t->string('jabatan')->nullable();$t->boolean('is_active')->default(true);$t->rememberToken();$t->timestamps();}); } public function down(): void {Schema::dropIfExists('users');} };
