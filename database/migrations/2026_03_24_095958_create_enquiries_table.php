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
    Schema::create('enquiries', function (Blueprint $table) {
        $table->id();
        $table->string('full_name');
        $table->string('email');
        $table->string('phone_number')->nullable();

        // This links the enquiry to your course
        $table->foreignId('course_id')->constrained()->onDelete('cascade');

        $table->text('message')->nullable();
        $table->enum('status', ['pending', 'contacted', 'enrolled'])->default('pending');
        $table->timestamps();
    });
}
};
