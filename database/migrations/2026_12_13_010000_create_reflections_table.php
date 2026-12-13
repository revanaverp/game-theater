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
        Schema::create('reflections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('game_session_id')->constrained('game_sessions')->cascadeOnDelete();
            $table->text('misi1_reflection');
            $table->text('misi2_reflection');
            $table->text('misi3_reflection');
            $table->text('misi4_reflection');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            // Satu siswa hanya dapat mengirim satu refleksi per sesi permainan
            $table->unique(['user_id', 'game_session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reflections');
    }
};
