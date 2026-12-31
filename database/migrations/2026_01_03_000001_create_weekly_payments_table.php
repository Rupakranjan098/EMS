<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekly_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('labour_id')->constrained('labours')->cascadeOnDelete();
            $table->integer('week_number');
            $table->date('week_start_date');
            $table->date('week_end_date');
            $table->integer('present_days')->default(0);
            $table->integer('absent_days')->default(0);
            $table->integer('half_days')->default(0);
            $table->decimal('daily_wage', 10, 2)->default(0);
            $table->decimal('total_payment', 10, 2)->default(0);
            $table->timestamps();

            $table->unique(['project_id', 'labour_id', 'week_start_date', 'week_end_date'], 'wp_proj_lab_week_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_payments');
    }
};
