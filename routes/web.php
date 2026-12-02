<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicRegistrationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| PUBLIK (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pendaftaran', [PublicRegistrationController::class, 'create'])->name('pendaftaran');
Route::post('/pendaftaran', [PublicRegistrationController::class, 'store'])->name('pendaftaran.store');

Route::get('/courses/{course}/availability', function (int $course) {
    $availability = [
        1 => ['course' => 'Web Dasar',     'remaining' => 12],
        2 => ['course' => 'PHP Dasar',     'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);
})->name('courses.availability');

Route::get('/minggu-7', function () {
    return view('week7');
})->name('week7');

/*
|--------------------------------------------------------------------------
| LOGIN (khusus tamu)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

/*
|--------------------------------------------------------------------------
| SUDAH LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Semua user yang login
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/dashboard', function (Request $request) {
    return $request->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('operator.dashboard');
})->name('dashboard');

    // ADMIN & OPERATOR: lihat, tambah, ubah
    Route::middleware('role:admin,operator')->group(function () {
        Route::resource('courses', CourseController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

        Route::resource('enrollments', EnrollmentController::class)
            ->only(['index', 'create', 'store']);
    });

    // ADMIN SAJA: hapus + dashboard admin
    Route::middleware('role:admin')->group(function () {
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    });

    // OPERATOR SAJA: dashboard operator
    Route::middleware('role:operator')->group(function () {
        Route::get('/operator/dashboard', [DashboardController::class, 'operator'])->name('operator.dashboard');
    });
});