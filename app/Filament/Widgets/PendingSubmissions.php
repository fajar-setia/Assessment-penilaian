<?php

namespace App\Filament\Widgets;

use App\Enums\SubmissionStatus;
use App\Filament\Resources\SubmissionResource;
use App\Models\Submission;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendingSubmissions extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Pengumpulan Terbaru yang Belum Dinilai';

    protected ?string $pollingInterval = '30s';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Submission::query()
                    ->where('status', SubmissionStatus::Pending)
                    ->with(['user', 'assessment'])
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Siswa')
                    ->description(fn (Submission $record): ?string => $record->user?->class_name),
                Tables\Columns\TextColumn::make('assessment.title')
                    ->label('Soal')
                    ->wrap(),
                Tables\Columns\TextColumn::make('assessment.skill_type')
                    ->label('Maharah')
                    ->badge(),
                Tables\Columns\TextColumn::make('keyword_score')
                    ->label('Kata Kunci')
                    ->state(fn (Submission $record): string => $record->keywordPercentage().'%')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dikumpulkan')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('grade')
                    ->label('Nilai Sekarang')
                    ->icon('heroicon-m-pencil-square')
                    ->button()
                    ->color('success')
                    ->url(fn (Submission $record): string => SubmissionResource::getUrl('edit', ['record' => $record])),
            ])
            ->recordUrl(fn (Submission $record): string => SubmissionResource::getUrl('edit', ['record' => $record]))
            ->defaultPaginationPageOption(5)
            ->paginated([5])
            ->emptyStateHeading('Tidak ada tugas yang menunggu')
            ->emptyStateDescription('Semua pengumpulan sudah dinilai.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
