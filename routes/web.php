<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CounselorController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard or login
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'counselor') {
            return redirect()->route('counselor.dashboard');
        } elseif ($user->role === 'student') {
            return redirect()->route('student.dashboard');
        }
    }
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes Group
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.users.toggle');
});

// Counselor Routes Group
Route::middleware(['auth', 'role:counselor'])->prefix('counselor')->group(function () {
    Route::get('/', [CounselorController::class, 'dashboard'])->name('counselor.dashboard');
    Route::post('/appointments/{appointment}/accept', [CounselorController::class, 'acceptAppointment'])->name('counselor.appointments.accept');
    Route::post('/appointments/{appointment}/reject', [CounselorController::class, 'rejectAppointment'])->name('counselor.appointments.reject');
    Route::get('/schedule', [CounselorController::class, 'schedule'])->name('counselor.schedule');
    Route::post('/schedule', [CounselorController::class, 'storeSlot'])->name('counselor.schedule.store');
    Route::delete('/schedule/{slot}', [CounselorController::class, 'destroySlot'])->name('counselor.schedule.destroy');
});

// Student Routes Group
Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {
    Route::get('/', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::post('/appointments', [StudentController::class, 'book'])->name('student.appointments.book');
    Route::post('/appointments/{appointment}/cancel', [StudentController::class, 'cancel'])->name('student.appointments.cancel');
});

