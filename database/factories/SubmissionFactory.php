<?php

namespace Database\Factories;

use App\Enums\SubmissionStatus;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'assessment_id' => Assessment::factory(),
            'transcript_ar' => 'اسمي أحمد وأنا طالب في المدرسة.',
            'duration_used' => fake()->numberBetween(30, 180),
            'status' => SubmissionStatus::Pending,
        ];
    }

    public function graded(): static
    {
        return $this->state(fn (array $attributes) => [
            'score_fluency' => 85,
            'score_grammar' => 80,
            'score_pronunciation' => 90,
            'total_score' => 85,
            'teacher_feedback' => 'ممتاز، استمر في التدريب.',
            'status' => SubmissionStatus::Graded,
        ]);
    }
}
