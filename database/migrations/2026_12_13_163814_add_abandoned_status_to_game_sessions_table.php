<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            $constraintName = 'game_sessions_status_check';
            DB::statement("ALTER TABLE game_sessions DROP CONSTRAINT IF EXISTS {$constraintName}");
            DB::statement("ALTER TABLE game_sessions ADD CONSTRAINT {$constraintName} CHECK (status IN ('in_progress', 'completed', 'abandoned'))");
            DB::statement("ALTER TABLE game_sessions ALTER COLUMN status SET DEFAULT 'in_progress'");

            return;
        }

        DB::statement("ALTER TABLE game_sessions MODIFY COLUMN status ENUM('in_progress', 'completed', 'abandoned') NOT NULL DEFAULT 'in_progress'");
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            $constraintName = 'game_sessions_status_check';
            DB::statement("ALTER TABLE game_sessions DROP CONSTRAINT IF EXISTS {$constraintName}");
            DB::statement("ALTER TABLE game_sessions ADD CONSTRAINT {$constraintName} CHECK (status IN ('in_progress', 'completed'))");
            DB::statement("ALTER TABLE game_sessions ALTER COLUMN status SET DEFAULT 'in_progress'");

            return;
        }

        DB::statement("ALTER TABLE game_sessions MODIFY COLUMN status ENUM('in_progress', 'completed') NOT NULL DEFAULT 'in_progress'");
    }
};
