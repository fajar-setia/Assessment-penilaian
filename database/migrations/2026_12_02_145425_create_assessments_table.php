<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('skill_type', ['kalam', 'kitabah']);
            $table->enum('mode', ['exam', 'practice'])->default('practice');
            $table->enum('level', ['mubtadi', 'mutawassit', 'mutaqaddim'])->default('mubtadi');
            $table->text('prompt_ar');
            $table->text('prompt_id')->nullable();
            $table->json('keywords')->nullable();
            $table->unsignedInteger('duration_seconds')->default(120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
