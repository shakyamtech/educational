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
        // Add a boolean column. 0 = Unread/New, 1 = Read/Seen.
        // We set default(0) so all current students show as "New" initially.
        $table->boolean('is_read')->default(0)->after('id');
    });
}

public function down(): void
{
    Schema::table('students', function (Blueprint $table) {
        $table->dropColumn('is_read');
    });
}
};
