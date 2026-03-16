<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->string('code')->unique();        // INF401
            $table->string('name');                  // utilisé dans le front
            $table->integer('coefficient');
            $table->enum('niveau', ['L1', 'L2', 'L3']);
            $table->enum('semestre', ['S1', 'S2']);
            $table->string('annee_universitaire');   // ex: 2024-2025
            $table->enum('status', ['draft', 'submitted', 'locked'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
