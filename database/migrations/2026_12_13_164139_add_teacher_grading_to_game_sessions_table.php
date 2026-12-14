<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('game_sessions', 'teacher_score')) {
                $table->unsignedTinyInteger('teacher_score')->nullable()->after('status');
            }
            if (!Schema::hasColumn('game_sessions', 'teacher_feedback')) {
                $table->text('teacher_feedback')->nullable()->after('teacher_score');
            }
            if (!Schema::hasColumn('game_sessions', 'graded_at')) {
                $table->timestamp('graded_at')->nullable()->after('teacher_feedback');
            }
            if (!Schema::hasColumn('game_sessions', 'graded_by')) {
                $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete()->after('graded_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('game_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('game_sessions', 'graded_by')) {
                $table->dropConstrainedForeignId('graded_by');
            }
            $columns = array_filter(
                ['teacher_score', 'teacher_feedback', 'graded_at'],
                fn ($col) => Schema::hasColumn('game_sessions', $col)
            );
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
