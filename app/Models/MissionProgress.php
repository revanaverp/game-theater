<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionProgress extends Model
{
    protected $table = 'mission_progresses';

    protected $fillable = [
        'game_session_id',
        'user_id',
        'mission_number',
        'status',
        'score',
        'accuracy',
        'answer_data',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'answer_data' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
