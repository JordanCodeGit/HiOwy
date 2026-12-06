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
        Schema::table('student_reports', function (Blueprint $table) {
            $table->string('location', 160)->change();
            $table->string('incident_time', 160)->nullable()->change();
            $table->text('reporter_name')->nullable()->change();
            $table->text('reporter_class')->nullable()->change();
            $table->text('reporter_contact')->nullable()->change();
            $table->mediumText('story')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_reports', function (Blueprint $table) {
            $table->string('location', 120)->change();
            $table->string('incident_time', 120)->nullable()->change();
            $table->string('reporter_name')->nullable()->change();
            $table->string('reporter_class')->nullable()->change();
            $table->string('reporter_contact')->nullable()->change();
            $table->text('story')->change();
        });
    }
};
