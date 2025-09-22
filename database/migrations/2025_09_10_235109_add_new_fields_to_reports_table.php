<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   // In database/migrations/YYYY_MM_DD_HHMMSS_add_new_fields_to_reports_table.php

public function up()
{
    Schema::table('reports', function (Blueprint $table) {
        $table->string('full_name')->nullable();
        $table->integer('age')->nullable();
        $table->string('location')->nullable();
        $table->string('school_name')->nullable();
    });
}

public function down()
{
    Schema::table('reports', function (Blueprint $table) {
        $table->dropColumn(['full_name', 'age', 'location', 'school_name']);
    });
}
};
