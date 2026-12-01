<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['mahasiswa', 'admin'])->default('mahasiswa');
            $table->foreignId('prodi_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('angkatan')->nullable();
            $table->boolean('tampil_publik')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['prodi_id']);
            $table->dropColumn(['role', 'prodi_id', 'angkatan', 'tampil_publik']);
        });
    }
};
