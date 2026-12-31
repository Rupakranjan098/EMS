<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labours', function (Blueprint $table) {
            $table->id();
            $table->string('labour_code', 30)->unique();
            $table->string('name')->index();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->date('joining_date');
            $table->decimal('daily_wage', 10, 2)->default(0);
            $table->string('weekly_off_day', 15)->default('Sunday');
            $table->string('work_type', 100)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('labours');
    }
};
