<?php

namespace App\Models;

use App\Enums\AssessmentLevel;
use App\Enums\AssessmentMode;
use App\Enums\SkillType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'skill_type',
        'mode',
        'level',
        'prompt_ar',
        'prompt_id',
        'keywords',
        'duration_seconds',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'skill_type' => SkillType::class,
            'mode' => AssessmentMode::class,
            'level' => AssessmentLevel::class,
            'keywords' => 'array',
            'is_active' => 'boolean',
            'duration_seconds' => 'integer',
        ];
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->latest();
    }
}
