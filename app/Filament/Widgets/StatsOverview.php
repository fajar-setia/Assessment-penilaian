<?php

namespace App\Filament\Widgets;

use App\Enums\SkillType;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Submission;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $months = $this->lastSixMonths();

        $studentTrend = $months->map(
            fn (Carbon $month): int => User::where('role', UserRole::Student)
                ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])
                ->count()
        )->all();

        $kalamTrend = $months->map(fn (Carbon $month): float => $this->averageFor(SkillType::Kalam, $month))->all();
        $kitabahTrend = $months->map(fn (Carbon $month): float => $this->averageFor(SkillType::Kitabah, $month))->all();

        $pendingTrend = $months->map(
            fn (Carbon $month): int => Submission::where('status', SubmissionStatus::Pending)
                ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])
                ->count()
        )->all();

        $kalamAverage = $this->averageFor(SkillType::Kalam);
        $kitabahAverage = $this->averageFor(SkillType::Kitabah);
        $pendingCount = Submission::where('status', SubmissionStatus::Pending)->count();

        return [
            Stat::make('Total Peserta', (string) User::where('role', UserRole::Student)->count())
                ->description('Siswa terdaftar · 6 bulan terakhir')
                ->descriptionIcon('heroicon-m-user-group')
                ->chart($studentTrend)
                ->chartColor('info')
                ->color('info'),
            Stat::make('Rata-rata Kalam', number_format($kalamAverage, 1))
                ->description('Nilai maharah kalam')
                ->descriptionIcon('heroicon-m-microphone')
                ->chart($kalamTrend)
                ->chartColor('success')
                ->color('success'),
            Stat::make('Rata-rata Kitabah', number_format($kitabahAverage, 1))
                ->description('Nilai maharah kitabah')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->chart($kitabahTrend)
                ->chartColor('warning')
                ->color('warning'),
            Stat::make('Belum Dinilai', (string) $pendingCount)
                ->description($pendingCount > 0 ? 'Menunggu koreksi guru' : 'Semua sudah dinilai')
                ->descriptionIcon('heroicon-m-clock')
                ->chart($pendingTrend)
                ->chartColor('danger')
                ->color($pendingCount > 0 ? 'danger' : 'success'),
        ];
    }

    /**
     * @return Collection<int, Carbon>
     */
    private function lastSixMonths(): Collection
    {
        return collect(range(5, 0))
            ->map(fn (int $monthsAgo): Carbon => now()->subMonths($monthsAgo)->startOfMonth());
    }

    private function averageFor(SkillType $skill, ?Carbon $month = null): float
    {
        $query = Submission::query()
            ->where('status', SubmissionStatus::Graded)
            ->whereHas('assessment', fn ($builder) => $builder->where('skill_type', $skill));

        if ($month !== null) {
            $query->whereBetween('created_at', [$month, $month->copy()->endOfMonth()]);
        }

        return (float) ($query->avg('total_score') ?? 0.0);
    }
}
