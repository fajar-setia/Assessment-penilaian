<?php

namespace App\Filament\Widgets;

use App\Enums\SkillType;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Submission;
use App\Models\User;
use Filament\Widgets\ChartWidget;

class ScoresByClassChart extends ChartWidget
{
    protected static ?string $heading = 'Rata-rata Nilai per Kelas';

    protected static ?string $description = 'Perbandingan maharah kalam dan kitabah pada jawaban yang sudah dinilai.';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $maxHeight = '320px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $classes = User::query()
            ->where('role', UserRole::Student)
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $kalam = [];
        $kitabah = [];

        foreach ($classes as $className) {
            $kalam[] = $this->averageFor($className, SkillType::Kalam);
            $kitabah[] = $this->averageFor($className, SkillType::Kitabah);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Maharah Kalam',
                    'data' => $kalam,
                    'backgroundColor' => 'rgba(4, 120, 87, 0.75)',
                    'borderColor' => 'rgb(4, 120, 87)',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Maharah Kitabah',
                    'data' => $kitabah,
                    'backgroundColor' => 'rgba(217, 119, 6, 0.75)',
                    'borderColor' => 'rgb(217, 119, 6)',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $classes->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'max' => 100,
                    'ticks' => ['stepSize' => 20],
                ],
            ],
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
        ];
    }

    private function averageFor(string $className, SkillType $skill): float
    {
        return (float) (Submission::query()
            ->where('status', SubmissionStatus::Graded)
            ->whereHas('user', fn ($query) => $query->where('class_name', $className))
            ->whereHas('assessment', fn ($query) => $query->where('skill_type', $skill))
            ->avg('total_score') ?? 0.0);
    }
}
