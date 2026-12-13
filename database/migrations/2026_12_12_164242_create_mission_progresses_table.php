<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_progresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('mission_number'); // 1, 2, 3, 4
            $table->enum('status', ['locked', 'in_progress', 'completed'])->default('locked');
            $table->unsignedInteger('score')->default(0);
            $table->unsignedTinyInteger('accuracy')->default(0);
            $table->json('answer_data')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['game_session_id', 'mission_number']);
            $table->index(['user_id', 'mission_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_progresses');
    }
};
