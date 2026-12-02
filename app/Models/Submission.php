<?php

namespace App\Models;

use App\Enums\SubmissionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assessment_id',
        'audio_path',
        'transcript_ar',
        'duration_used',
        'score_fluency',
        'score_grammar',
        'score_pronunciation',
        'total_score',
        'teacher_feedback',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => SubmissionStatus::class,
            'score_fluency' => 'integer',
            'score_grammar' => 'integer',
            'score_pronunciation' => 'integer',
            'total_score' => 'integer',
            'duration_used' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function audioUrl(): ?string
    {
        return $this->audio_path
            ? Storage::disk('s3')->temporaryUrl(
                $this->audio_path,
                now()->addMinutes(10)
            )
            : null;
    }

    /**
     * Normalize Arabic text so keyword matching ignores harakat and letter variants.
     */
    public static function normalizeArabic(?string $text): string
    {
        $text = (string) $text;

        $text = preg_replace('/[\x{0610}-\x{061A}\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}\x{0640}]/u', '', $text);
        $text = str_replace(['أ', 'إ', 'آ', 'ٱ'], 'ا', $text);
        $text = str_replace(['ى', 'ئ'], 'ي', $text);
        $text = str_replace('ؤ', 'و', $text);
        $text = str_replace('ة', 'ه', $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    /**
     * @return array<int, string>
     */
    public function matchedKeywords(): array
    {
        $haystack = self::normalizeArabic($this->transcript_ar);
        $keywords = (array) ($this->assessment?->keywords ?? []);

        return array_values(array_filter(
            $keywords,
            fn (string $keyword): bool => $keyword !== '' && str_contains($haystack, self::normalizeArabic($keyword))
        ));
    }

    /**
     * @return array<int, string>
     */
    public function missingKeywords(): array
    {
        return array_values(array_diff(
            (array) ($this->assessment?->keywords ?? []),
            $this->matchedKeywords()
        ));
    }

    public function keywordPercentage(): int
    {
        $keywords = (array) ($this->assessment?->keywords ?? []);

        if ($keywords === []) {
            return 0;
        }

        return (int) round(count($this->matchedKeywords()) / count($keywords) * 100);
    }

    public function calculateTotalScore(): int
    {
        return (int) round((
            $this->score_fluency +
            $this->score_grammar +
            $this->score_pronunciation
        ) / 3);
    }

    public function grade(): void
    {
        $this->total_score = $this->calculateTotalScore();
        $this->status = SubmissionStatus::Graded;
        $this->save();
    }
}
