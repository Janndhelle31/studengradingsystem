<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('course_no')->unique(); // Course Number (e.g., MATH101)
            $table->string('descriptive_title'); // Subject Title
            $table->integer('units'); // Number of Units
            $table->string('pre_requisite')->nullable(); // Pre-requisite subject (if any)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
