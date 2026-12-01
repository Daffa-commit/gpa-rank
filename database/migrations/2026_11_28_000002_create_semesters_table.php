<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('semester_ke');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('draft');
            $table->string('khs_path')->nullable();
            $table->text('catatan_verifikator')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'semester_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semesters');
    }
};
