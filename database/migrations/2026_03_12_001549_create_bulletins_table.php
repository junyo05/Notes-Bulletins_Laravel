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
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->enum('niveau', ['L1', 'L2', 'L3']);
            $table->enum('semestre', ['S1', 'S2']);
            $table->string('annee_universitaire');
            $table->decimal('moyenne', 4, 2)->nullable();
            $table->boolean('is_validated')->default(false);
            $table->boolean('is_available')->default(false);
            $table->string('pdf_path')->nullable(); 
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
