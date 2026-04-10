<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up() {
            Schema::create('attendances', function ($table) {
                $table->id();
                $table->foreignId('student_id')->constrained()->onDelete('cascade');
                $table->date('attendance_date');
                $table->time('check_in_time');
                $table->string('status')->default('Present');
                $table->timestamps();
            });
        }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
