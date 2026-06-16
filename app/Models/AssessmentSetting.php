<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'severity',
        'min_score',
        'max_score',
    ];

    protected $casts = [
        'min_score' => 'integer',
        'max_score' => 'integer',
    ];
}
