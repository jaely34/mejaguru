<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/budaya-kerja', function () {
    return view('budaya');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/feedback', function () {
    return view('feedback');
});

Route::get('/donasi', function () {
    return view('donasi');
});

// Rute yang hanya bisa diakses SETELAH LOGIN
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboardUser');

    // Route untuk menampilkan semua kelas (Index)
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update'); // Route untuk simpan editan
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/add-student', [CourseController::class, 'addStudent'])->name('courses.addStudent');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    
});

// Rute yang hanya bisa diakses JIKA BELUM LOGIN (Guest)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
});

Route::post('/feedback/send', [FeedbackController::class, 'store'])->name('feedback.store');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


