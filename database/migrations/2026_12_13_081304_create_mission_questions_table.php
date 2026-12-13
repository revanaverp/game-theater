<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('mission_number')->unique();
            $table->string('title', 150);
            $table->text('question_text');
            $table->unsignedInteger('points')->default(100);
            $table->string('correct_option', 40);
            $table->json('options_data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_questions');
    }
};
