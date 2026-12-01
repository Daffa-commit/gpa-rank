<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->string('nama_mk');
            $table->unsignedTinyInteger('sks');
            $table->enum('nilai', ['A', 'AB', 'B', 'BC', 'C', 'D', 'E']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_grades');
    }
};
