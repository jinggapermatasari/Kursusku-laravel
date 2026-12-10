<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuditLogController;


// ==========================================
// HALAMAN BERANDA (PUBLIK)
// ==========================================

Route::get('/', function () {

    $featured = [
        [
            'code' => 'WEB-01',
            'name' => 'Web Dasar',
            'description' => 'Belajar HTML, CSS, dan dasar pembuatan website.',
            'fee' => 150000,
            'quota' => 20,
            'registered' => 8,
        ],
        [
            'code' => 'PHP-01',
            'name' => 'PHP Dasar',
            'description' => 'Belajar PHP untuk membangun aplikasi web.',
            'fee' => 200000,
            'quota' => 20,
            'registered' => 12,
        ],
        [
            'code' => 'LAR-01',
            'name' => 'Laravel Dasar',
            'description' => 'Membangun aplikasi web dengan Laravel.',
            'fee' => 250000,
            'quota' => 20,
            'registered' => 16,
        ],
    ];

    return view('home', [
        'siteName' => 'KursusKu',
        'tagline' => 'Tingkatkan kemampuan digitalmu',
        'featured' => $featured,
    ]);

})->name('home');


// ==========================================
// LOGIN, REGISTER, DAN LUPA PASSWORD
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');
});


// ==========================================
// HALAMAN SETELAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/profil', [AuthController::class, 'profile'])
        ->name('profile');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// ==========================================
// PENDAFTARAN KURSUS (PUBLIK)
// ==========================================

Route::get('/pendaftaran', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

Route::post('/pendaftaran/preview', [EnrollmentController::class, 'preview'])
    ->name('enrollments.preview');

Route::post('/pendaftaran', [EnrollmentController::class, 'store'])
    ->name('enrollments.store');


// ==========================================
// CEK KETERSEDIAAN KURSI (PUBLIK)
// ==========================================

Route::get('/courses/{course}/availability', [EnrollmentController::class, 'availability'])
    ->name('courses.availability');


// ==========================================
// PENDAFTARAN INTERNAL
// ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::get('/pendaftaran-internal', [EnrollmentController::class, 'createInternal'])
        ->name('enrollments.internal.create');

    Route::post('/pendaftaran-internal', [EnrollmentController::class, 'storeInternal'])
        ->name('enrollments.internal.store');

});


// ==========================================
// EXPORT DATA CSV DAN PDF
// ADMIN DAN OPERATOR
// LETAKKAN SEBELUM ROUTE RESOURCE
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // EXPORT KURSUS
    Route::get('/courses/export/csv', [ExportController::class, 'coursesCsv'])
        ->name('courses.export.csv');

    Route::get('/courses/export/pdf', [ExportController::class, 'coursesPdf'])
        ->name('courses.export.pdf');


    // EXPORT PESERTA
    Route::get('/participants/export/csv', [ExportController::class, 'participantsCsv'])
        ->name('participants.export.csv');

    Route::get('/participants/export/pdf', [ExportController::class, 'participantsPdf'])
        ->name('participants.export.pdf');


    // EXPORT PENDAFTARAN
    Route::get('/enrollments/export/csv', [ExportController::class, 'enrollmentsCsv'])
        ->name('enrollments.export.csv');

    Route::get('/enrollments/export/pdf', [ExportController::class, 'enrollmentsPdf'])
        ->name('enrollments.export.pdf');

});


// ==========================================
// LAPORAN PENDAFTARAN
// ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::get('/enrollments', [EnrollmentController::class, 'index'])
        ->name('enrollments.index');

});


// ==========================================
// PENGELOLAAN KURSUS
// ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::resource('courses', CourseController::class)
        ->except(['destroy']);

});


// ==========================================
// HAPUS KURSUS
// KHUSUS ADMIN
// ==========================================

Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('courses.destroy');


// ==========================================
// PENGELOLAAN PESERTA
// ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::resource('participants', ParticipantController::class)
        ->except(['destroy']);

});


// ==========================================
// HAPUS PESERTA
// KHUSUS ADMIN
// ==========================================

Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('participants.destroy');


// ==========================================
// AUDIT LOG
// ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

});


// ==========================================
// HALAMAN MULAI BELAJAR
// ==========================================

Route::view('/belajar', 'belajar')
    ->name('belajar');
