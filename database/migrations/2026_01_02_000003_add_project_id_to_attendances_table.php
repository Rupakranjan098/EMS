<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->after('id')->constrained('projects')->cascadeOnDelete();
            $table->string('day_name', 20)->nullable()->after('attendance_date');

            $table->dropForeign(['labour_id']);
            $table->dropUnique(['labour_id', 'attendance_date']);
            $table->foreign('labour_id')->references('id')->on('labours')->cascadeOnDelete();
            $table->unique(['project_id', 'labour_id', 'attendance_date'], 'att_proj_lab_date_unique');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('att_proj_lab_date_unique');
            $table->dropForeign(['project_id']);
            $table->dropColumn(['project_id', 'day_name']);
            $table->unique(['labour_id', 'attendance_date']);
        });
    }
};
