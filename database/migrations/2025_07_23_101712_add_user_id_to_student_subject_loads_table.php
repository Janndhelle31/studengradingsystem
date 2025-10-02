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
        Schema::table('student_subject_loads', function (Blueprint $table) {
            // Add the user_id column
            // It should be unsignedBigInteger to match the 'id' column in the 'users' table
            $table->unsignedBigInteger('user_id')->nullable()->after('student_id');
            // You might choose to make it not nullable if every load MUST have a user,
            // but consider existing data before making it NOT NULL.
            // If it's nullable, ensure your logic handles potential nulls.

            // Add the foreign key constraint
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade'); // This ensures deletion cascades from users
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_subject_loads', function (Blueprint $table) {
            // Drop the foreign key first
            $table->dropForeign(['user_id']);

            // Then drop the column
            $table->dropColumn('user_id');
        });
    }
};