<?php

namespace Database\Seeders;

use App\Enums\AssessmentLevel;
use App\Enums\SkillType;
use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Ustadz Ahmad Fauzi',
            'email' => 'admin@arabic.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
        ]);

        $student = User::create([
            'name' => 'Muhammad Rizki',
            'email' => 'siswa@arabic.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Student,
            'class_name' => 'Kelas 10 A',
            'student_id_number' => '2026001234',
        ]);

        $assessments = [
            [
                'title' => 'Perkenalan Diri (التَّعْرِيفُ بِالنَّفْسِ)',
                'skill_type' => SkillType::Kalam,
                'mode' => 'practice',
                'level' => AssessmentLevel::Mubtadi,
                'prompt_ar' => 'قَدِّمْ نَفْسَكَ: اذْكُرِ اسْمَكَ، عُمْرَكَ، وَمَدْرَسَتَكَ.',
                'prompt_id' => 'Perkenalkan dirimu: sebutkan nama, umur, dan sekolahmu.',
                'keywords' => ['اسمي', 'عمري', 'مدرستي', 'طالب'],
                'duration_seconds' => 90,
            ],
            [
                'title' => 'Keluargaku (عَائِلَتِي)',
                'skill_type' => SkillType::Kalam,
                'mode' => 'exam',
                'level' => AssessmentLevel::Mutawassit,
                'prompt_ar' => 'تَحَدَّثْ عَنْ عَائِلَتِكَ: كَمْ عَدَدُ أَفْرَادِهَا؟ وَمَاذَا يَعْمَلُ أَبُوكَ وَأُمُّكَ؟',
                'prompt_id' => 'Bicarakan tentang keluargamu: berapa jumlah anggotanya? Apa pekerjaan ayah dan ibumu?',
                'keywords' => ['عائلتي', 'أبي', 'أمي', 'أخي'],
                'duration_seconds' => 120,
            ],
            [
                'title' => 'Rutinitas Harian (رُوتِينِي اليَوْمِيّ)',
                'skill_type' => SkillType::Kalam,
                'mode' => 'exam',
                'level' => AssessmentLevel::Mutaqaddim,
                'prompt_ar' => 'تَحَدَّثْ عَنْ رُوتِينِكَ اليَوْمِيِّ مِنَ الصَّبَاحِ إِلَى المَسَاءِ، وَاذْكُرْ مَا تُحِبُّ أَنْ تَفْعَلَهُ فِي وَقْتِ الفَرَاغِ.',
                'prompt_id' => 'Ceritakan rutinitas harianmu dari pagi hingga sore, dan sebutkan apa yang ingin kamu lakukan di waktu luang.',
                'keywords' => ['أستيقظ', 'الفجر', 'المدرسة', 'الفراغ'],
                'duration_seconds' => 180,
            ],
            [
                'title' => 'Hari Sekolahku (يَوْمِي فِي المَدْرَسَةِ)',
                'skill_type' => SkillType::Kitabah,
                'mode' => 'practice',
                'level' => AssessmentLevel::Mubtadi,
                'prompt_ar' => 'اكْتُبْ ثَلَاثَةَ أَسْطُرٍ عَنْ يَوْمِكَ فِي المَدْرَسَةِ.',
                'prompt_id' => 'Tuliskan tiga baris tentang harimu di sekolah.',
                'keywords' => ['المدرسة', 'الدرس', 'الأصدقاء'],
                'duration_seconds' => 300,
            ],
            [
                'title' => 'Undangan untuk Sahabat (رِسَالَةُ دَعْوَةٍ)',
                'skill_type' => SkillType::Kitabah,
                'mode' => 'exam',
                'level' => AssessmentLevel::Mutawassit,
                'prompt_ar' => 'اكْتُبْ رِسَالَةً قَصِيرَةً إِلَى صَدِيقِكَ تَدْعُوهُ فِيهَا لِزِيَارَةِ بَيْتِكَ.',
                'prompt_id' => 'Tulis surat singkat kepada sahabatmu untuk mengundangnya berkunjung ke rumahmu.',
                'keywords' => ['صديقي', 'زيارة', 'بيتي', 'أهلا'],
                'duration_seconds' => 420,
            ],
            [
                'title' => 'Pentingnya Bahasa Arab (أَهَمِّيَّةُ اللُّغَةِ العَرَبِيَّةِ)',
                'skill_type' => SkillType::Kitabah,
                'mode' => 'exam',
                'level' => AssessmentLevel::Mutaqaddim,
                'prompt_ar' => 'اكْتُبْ فَقْرَةً عَنْ أَهَمِّيَّةِ تَعَلُّمِ اللُّغَةِ العَرَبِيَّةِ وَفَوَائِدِهَا.',
                'prompt_id' => 'Tulis satu paragraf tentang pentingnya belajar bahasa Arab dan manfaatnya.',
                'keywords' => ['اللغة العربية', 'التعلم', 'الفوائد', 'المستقبل'],
                'duration_seconds' => 600,
            ],
        ];

        foreach ($assessments as $assessment) {
            Assessment::create($assessment);
        }

        $kalam = Assessment::where('skill_type', SkillType::Kalam)->orderBy('id')->first();
        $kitabah = Assessment::where('skill_type', SkillType::Kitabah)->orderBy('id')->first();

        Submission::create([
            'user_id' => $student->id,
            'assessment_id' => $kalam->id,
            'transcript_ar' => 'اسْمِي مُحَمَّد رِزْكِي، عُمْرِي سِتَّةَ عَشَرَ عَامًا، وَأَنَا طَالِبٌ فِي المَدْرَسَةِ الثَّانَوِيَّةِ.',
            'duration_used' => 64,
            'status' => 'pending',
        ]);

        Submission::create([
            'user_id' => $student->id,
            'assessment_id' => $kitabah->id,
            'transcript_ar' => 'فِي الصَّبَاحِ أَذْهَبُ إِلَى المَدْرَسَةِ، وَأَتَعَلَّمُ الدُّرُوسَ مَعَ الأَصْدِقَاءِ. أُحِبُّ حِصَّةَ اللُّغَةِ العَرَبِيَّةِ كَثِيرًا.',
            'duration_used' => 245,
            'score_fluency' => 88,
            'score_grammar' => 82,
            'score_pronunciation' => 90,
            'total_score' => 87,
            'teacher_feedback' => 'كِتَابَةٌ جَمِيلَةٌ. انْتَبِهْ إِلَى الهَمْزَةِ فِي كَلِمَةِ "الأَصْدِقَاءِ".',
            'status' => 'graded',
        ]);
    }
}
