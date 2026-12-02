<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SubmissionExportController;
use App\Livewire\Student\AssessmentBrowser;
use App\Livewire\Student\Dashboard;
use App\Livewire\Student\KalamWorkspace;
use App\Livewire\Student\KitabahWorkspace;
use App\Livewire\Student\SubmissionHistory;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    Route::get('/register', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegistration'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', Dashboard::class)->name('student.dashboard');
    Route::get('/learn', AssessmentBrowser::class)->name('student.learn');
    Route::get('/learn/kalam/{assessment}', KalamWorkspace::class)->name('student.kalam');
    Route::get('/learn/kitabah/{assessment}', KitabahWorkspace::class)->name('student.kitabah');
    Route::get('/riwayat', SubmissionHistory::class)->name('student.history');

    Route::get('/exports/submissions', SubmissionExportController::class)
        ->name('submissions.export');
});
