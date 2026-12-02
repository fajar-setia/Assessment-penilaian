<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->string('audio_path')->nullable();
            $table->text('transcript_ar')->nullable();
            $table->unsignedInteger('duration_used')->default(0);
            $table->unsignedTinyInteger('score_fluency')->default(0);
            $table->unsignedTinyInteger('score_grammar')->default(0);
            $table->unsignedTinyInteger('score_pronunciation')->default(0);
            $table->unsignedTinyInteger('total_score')->default(0);
            $table->text('teacher_feedback')->nullable();
            $table->enum('status', ['pending', 'graded'])->default('pending');
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
