<?php

namespace App\Livewire\Student;

use App\Enums\AssessmentLevel;
use App\Enums\SubmissionStatus;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.student')]
class Dashboard extends Component
{
    /**
     * Bank mufradat harian. Satu set dipilih secara deterministik setiap hari
     * agar setiap siswa melihat kosakata yang sama pada hari yang sama.
     *
     * @var array<int, array{word: string, transliteration: string, meaning: string, example_ar: string, example_id: string, root: string}>
     */
    private const VOCABULARY = [
        [
            'word' => 'مُجْتَهِد',
            'transliteration' => 'mujtahid',
            'meaning' => 'rajin / bersungguh-sungguh',
            'example_ar' => 'الطَّالِبُ الْمُجْتَهِدُ يَحْصُلُ عَلَى نَتِيجَةٍ جَيِّدَةٍ.',
            'example_id' => 'Siswa yang rajin memperoleh hasil yang baik.',
            'root' => 'ج - ه - د',
        ],
        [
            'word' => 'مَكْتَبَة',
            'transliteration' => 'maktabah',
            'meaning' => 'perpustakaan',
            'example_ar' => 'أَقْرَأُ الْكُتُبَ فِي الْمَكْتَبَةِ كُلَّ يَوْمٍ.',
            'example_id' => 'Saya membaca buku di perpustakaan setiap hari.',
            'root' => 'ك - ت - ب',
        ],
        [
            'word' => 'مُعَلِّم',
            'transliteration' => 'muʿallim',
            'meaning' => 'guru',
            'example_ar' => 'الْمُعَلِّمُ يُعَلِّمُنَا اللُّغَةَ الْعَرَبِيَّةَ.',
            'example_id' => 'Guru mengajari kami bahasa Arab.',
            'root' => 'ع - ل - م',
        ],
        [
            'word' => 'صَدَاقَة',
            'transliteration' => 'ṣadāqah',
            'meaning' => 'persahabatan',
            'example_ar' => 'الصَّدَاقَةُ كَنْزٌ لَا يَفْنَى.',
            'example_id' => 'Persahabatan adalah harta yang tidak habis.',
            'root' => 'ص - د - ق',
        ],
        [
            'word' => 'وَاجِب',
            'transliteration' => 'wājib',
            'meaning' => 'tugas / kewajiban',
            'example_ar' => 'أَكْتُبُ الْوَاجِبَ الْمَنْزِلِيَّ فِي الْمَسَاءِ.',
            'example_id' => 'Saya menulis pekerjaan rumah pada malam hari.',
            'root' => 'و - ج - ب',
        ],
        [
            'word' => 'مُوَاظَبَة',
            'transliteration' => 'muwāẓabah',
            'meaning' => 'ketekunan / konsistensi',
            'example_ar' => 'الْمُوَاظَبَةُ عَلَى الْمُذَاكَرَةِ سِرُّ النَّجَاحِ.',
            'example_id' => 'Konsisten belajar adalah rahasia kesuksesan.',
            'root' => 'و - ظ - ب',
        ],
        [
            'word' => 'مُفْرَدَات',
            'transliteration' => 'mufradāt',
            'meaning' => 'kosakata',
            'example_ar' => 'أَحْفَظُ الْمُفْرَدَاتِ الْجَدِيدَةَ كُلَّ صَبَاحٍ.',
            'example_id' => 'Saya menghafal kosakata baru setiap pagi.',
            'root' => 'ف - ر - د',
        ],
        [
            'word' => 'نَشَاط',
            'transliteration' => 'našāṭ',
            'meaning' => 'kegiatan / aktivitas',
            'example_ar' => 'أُشَارِكُ فِي نَشَاطِ الْمَدْرَسَةِ.',
            'example_id' => 'Saya ikut serta dalam kegiatan sekolah.',
            'root' => 'ن - ش - ط',
        ],
        [
            'word' => 'مُنَاظَرَة',
            'transliteration' => 'munāẓarah',
            'meaning' => 'diskusi / debat',
            'example_ar' => 'الْمُنَاظَرَةُ تُقَوِّي مَهَارَةَ الْكَلَامِ.',
            'example_id' => 'Diskusi menguatkan keterampilan berbicara.',
            'root' => 'ن - ظ - ر',
        ],
        [
            'word' => 'إِنْجَاز',
            'transliteration' => 'injāz',
            'meaning' => 'pencapaian',
            'example_ar' => 'أَفْخَرُ بِإِنْجَازِي فِي هَذَا الْفَصْلِ.',
            'example_id' => 'Saya bangga dengan pencapaian saya di semester ini.',
            'root' => 'ن - ج - ز',
        ],
    ];

    public function render(): View
    {
        /** @var User $user */
        $user = auth()->user();

        $submissions = Submission::query()
            ->where('user_id', $user->id)
            ->with('assessment')
            ->latest()
            ->get();

        $graded = $submissions->where('status', SubmissionStatus::Graded);
        $completedAssessments = $graded->pluck('assessment_id')->unique()->count();
        $averageScore = (int) round((float) $graded->avg('total_score'));
        $bestScore = (int) ($graded->max('total_score') ?? 0);
        $pendingCount = $submissions->where('status', SubmissionStatus::Pending)->count();
        $totalAttempts = $submissions->count();

        $level = $this->resolveLevel($completedAssessments, $averageScore);
        $greeting = $this->resolveGreeting();

        $recommended = Assessment::query()
            ->active()
            ->whereNotIn('id', $submissions->pluck('assessment_id'))
            ->limit(3)
            ->get();

        if ($recommended->isEmpty()) {
            $recommended = Assessment::query()->active()->limit(3)->get();
        }

        return view('livewire.student.dashboard', [
            'user' => $user,
            'greeting' => $greeting,
            'level' => $level,
            'completedAssessments' => $completedAssessments,
            'averageScore' => $averageScore,
            'bestScore' => $bestScore,
            'pendingCount' => $pendingCount,
            'totalAttempts' => $totalAttempts,
            'vocabulary' => $this->dailyVocabulary(),
            'recentResults' => $graded->take(3),
            'recommended' => $recommended,
        ]);
    }

    private function resolveGreeting(): string
    {
        return match (true) {
            now()->hour < 11 => 'صَبَاحُ الْخَيْرِ',
            now()->hour < 15 => 'نَهَارُكَ سَعِيد',
            now()->hour < 18 => 'مَسَاءُ الْخَيْرِ',
            default => 'مَسَاءُ الْخَيْرِ',
        };
    }

    private function resolveLevel(int $completedAssessments, int $averageScore): AssessmentLevel
    {
        if ($completedAssessments < 2) {
            return AssessmentLevel::Mubtadi;
        }

        return match (true) {
            $averageScore >= 85 => AssessmentLevel::Mutaqaddim,
            $averageScore >= 70 => AssessmentLevel::Mutawassit,
            default => AssessmentLevel::Mubtadi,
        };
    }

    /**
     * @return Collection<int, array{word: string, transliteration: string, meaning: string, example_ar: string, example_id: string, root: string}>
     */
    private function dailyVocabulary(): Collection
    {
        $dayOfYear = (int) Carbon::now()->dayOfYear;
        $count = 4;
        $start = $dayOfYear % count(self::VOCABULARY);

        return collect(range(0, $count - 1))
            ->map(fn (int $offset): array => self::VOCABULARY[($start + $offset) % count(self::VOCABULARY)]);
    }
}
