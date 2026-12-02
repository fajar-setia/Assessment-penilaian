<?php

namespace App\Http\Controllers;

use App\Enums\SkillType;
use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isStaff()
                ? redirect('/admin')
                : redirect()->route('student.dashboard');
        }

        $activeAssessments = Assessment::where('is_active', true);

        return view('landing', [
            'totalAssessments' => (clone $activeAssessments)->count(),
            'totalKalam' => (clone $activeAssessments)->where('skill_type', SkillType::Kalam)->count(),
            'totalKitabah' => (clone $activeAssessments)->where('skill_type', SkillType::Kitabah)->count(),
            'totalStudents' => User::where('role', UserRole::Student)->count(),
        ]);
    }
}
