<?php

namespace App\Filament\Resources\SubmissionResource\Pages;

use App\Enums\SubmissionStatus;
use App\Filament\Resources\SubmissionResource;
use Filament\Resources\Pages\EditRecord;

class EditSubmission extends EditRecord
{
    protected static string $resource = SubmissionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['total_score'] = (int) round((
            (int) $data['score_fluency'] +
            (int) $data['score_grammar'] +
            (int) $data['score_pronunciation']
        ) / 3);

        $data['status'] = SubmissionStatus::Graded->value;

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Nilai dan catatan koreksi berhasil disimpan';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
