<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekly_offs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('labour_id')->unique()->constrained('labours')->cascadeOnDelete();
            $table->string('off_day', 15)->default('Sunday');
            $table->string('details')->nullable()->default('Weekly Holiday');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_offs');
    }
};
