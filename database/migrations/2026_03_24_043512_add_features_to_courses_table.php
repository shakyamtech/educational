<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('courses', function (Blueprint $table) {
        // Add description and slug if they are truly missing
        if (!Schema::hasColumn('courses', 'slug')) {
            $table->string('slug')->unique()->nullable();
        }
        if (!Schema::hasColumn('courses', 'description')) {
            $table->text('description')->nullable();
        }

        // Add your course features
        $table->string('duration')->nullable();
        $table->integer('lectures_count')->default(0);
        $table->integer('quizzes_count')->default(0);
        $table->integer('student_limit')->nullable();
        $table->decimal('price', 8, 2)->default(0);

        // Link to Teacher
        if (!Schema::hasColumn('courses', 'teacher_id')) {
            $table->foreignId('teacher_id')->nullable()->constrained()->onDelete('cascade');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            //
        });
    }
};
