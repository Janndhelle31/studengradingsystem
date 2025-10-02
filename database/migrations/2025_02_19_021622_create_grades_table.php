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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade'); // FK to students table
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade'); // FK to subjects table
            $table->decimal('grade', 5, 2); // Grade with up to 2 decimal places
            $table->string('semester'); // Semester (e.g., "1st Semester", "2nd Semester")
            $table->string('school_year'); // School Year (e.g., "2024-2025")
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
