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
                Schema::table('students', function (Blueprint $table) {
                    // 1. A unique ID for the QR code (Secure and unique)
                    $table->uuid('uuid')->unique()->after('id')->nullable();

                    // 2. The Institute Registration Number (e.g., MS-2026-001)
                    $table->string('reg_no')->unique()->after('uuid')->nullable();

                    // 3. Dates for the card
                    $table->date('issue_date')->nullable()->after('reg_no');
                    $table->date('expiry_date')->nullable()->after('issue_date');
                });
            }

            public function down(): void
            {
                Schema::table('students', function (Blueprint $table) {
                    $table->dropColumn(['uuid', 'reg_no', 'issue_date', 'expiry_date']);
                });
            }
};
