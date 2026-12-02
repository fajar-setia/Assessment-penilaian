<?php

namespace Database\Factories;

use App\Enums\AssessmentLevel;
use App\Enums\AssessmentMode;
use App\Enums\SkillType;
use App\Models\Assessment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessment>
 */
class AssessmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'skill_type' => fake()->randomElement(SkillType::cases()),
            'mode' => fake()->randomElement(AssessmentMode::cases()),
            'level' => fake()->randomElement(AssessmentLevel::cases()),
            'prompt_ar' => 'تَحَدَّثْ عَنْ نَفْسِكَ.',
            'prompt_id' => 'Ceritakan tentang dirimu.',
            'keywords' => ['اسمي', 'طالب'],
            'duration_seconds' => 120,
            'is_active' => true,
        ];
    }
}
