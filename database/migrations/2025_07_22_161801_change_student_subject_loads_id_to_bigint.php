<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Needed for raw SQL if you hit issues with ->change()

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('student_subject_loads', function (Blueprint $table) {
            // Important: If other tables have foreign keys pointing to student_subject_loads.id,
            // you would first need to drop those foreign keys BEFORE changing the ID type.
            // Example: $table->dropForeign(['some_other_table_id_that_references_this_id']);

            // Change the 'id' column to unsignedBigInteger.
            // The 'change()' method is crucial for modifying existing columns.
            // Laravel's `id()` method creates `unsignedBigInteger` by default.
            $table->unsignedBigInteger('id')->change();

            // If the above `->change()` method gives an error (e.g., MySQL versions sometimes struggle
            // with `id()->change()`), you might need to use raw SQL:
            // DB::statement('ALTER TABLE student_subject_loads MODIFY COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY;');

            // Re-add any foreign keys you might have dropped in this `up()` method.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_subject_loads', function (Blueprint $table) {
            // Reverse the change: revert 'id' to integer.
            // This might not be possible if you've exceeded the INT limit.
            // Drop any foreign keys added in `up()` if applicable.

            // $table->integer('id')->change(); // Use if you want to revert

            // Or raw SQL if needed for reverting:
            // DB::statement('ALTER TABLE student_subject_loads MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY;');

            // Re-add any foreign keys you dropped in this `down()` method if needed.
        });
    }
};