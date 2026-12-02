<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        $filename = 'hasil-penilaian-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            $number = 0;

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nama Siswa',
                'NIM/NISN',
                'Kelas',
                'Judul Soal',
                'Maharah',
                'Mode',
                'Level',
                'Kelancaran',
                'Qawaid',
                'Makhraj/Imla',
                'Nilai Total',
                'Status',
                'Catatan Guru',
                'Waktu Pengumpulan',
            ]);

            Submission::query()
                ->with(['user', 'assessment'])
                ->orderBy('created_at', 'desc')
                ->chunk(200, function ($submissions) use (&$handle, &$number): void {
                    foreach ($submissions as $submission) {
                        $number++;

                        fputcsv($handle, [
                            $number,
                            $submission->user?->name,
                            $submission->user?->student_id_number,
                            $submission->user?->class_name,
                            $submission->assessment?->title,
                            $submission->assessment?->skill_type?->label(),
                            $submission->assessment?->mode?->label(),
                            $submission->assessment?->level?->label(),
                            $submission->score_fluency,
                            $submission->score_grammar,
                            $submission->score_pronunciation,
                            $submission->total_score,
                            $submission->status?->label(),
                            $submission->teacher_feedback,
                            $submission->created_at?->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
