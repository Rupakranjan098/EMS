<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_labour', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('labour_id')->constrained('labours')->cascadeOnDelete();
            $table->date('assignment_date');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->unique(['project_id', 'labour_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_labour');
    }
};
