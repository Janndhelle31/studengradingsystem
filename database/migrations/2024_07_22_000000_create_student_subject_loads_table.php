<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentSubjectLoadsTable extends Migration
{
    public function up()
    {
        Schema::create('student_subject_loads', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->unsignedBigInteger('school_year_id')->nullable();

            $table->decimal('prelim_grade', 5, 2)->nullable();
            $table->decimal('midterm_grade', 5, 2)->nullable();
            $table->decimal('prefinal_grade', 5, 2)->nullable();
            $table->decimal('final_average', 5, 2)->nullable();
            $table->decimal('final_grade', 5, 2)->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('set null');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('set null');
            $table->foreign('school_year_id')->references('id')->on('school_years')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_subject_loads');
    }
}
