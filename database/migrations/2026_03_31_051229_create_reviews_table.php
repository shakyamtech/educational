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
                Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                // Links the review to a specific course
                $table->foreignId('course_id')->constrained()->onDelete('cascade');
                $table->string('first_name');
                $table->string('last_name');
                $table->integer('rating'); // We will store 1, 2, 3, 4, or 5
                $table->text('comment');
                $table->boolean('is_approved')->default(false); // Security: You approve it first
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
