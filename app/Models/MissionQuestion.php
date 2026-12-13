<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissionQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'mission_number',
        'title',
        'question_text',
        'points',
        'correct_option',
        'options_data',
    ];

    protected function casts(): array
    {
        return [
            'mission_number' => 'integer',
            'points' => 'integer',
            'options_data' => 'array',
        ];
    }
}
