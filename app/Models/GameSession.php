<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GameSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_number',
        'total_score',
        'accuracy_percentage',
        'status',
        'teacher_score',
        'teacher_feedback',
        'graded_at',
        'graded_by',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'session_number' => 'integer',
            'total_score' => 'integer',
            'accuracy_percentage' => 'float',
            'teacher_score' => 'integer',
            'graded_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function missionProgresses(): HasMany
    {
        return $this->hasMany(MissionProgress::class);
    }

    public function reflection(): HasOne
    {
        return $this->hasOne(Reflection::class);
    }

    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }
}
