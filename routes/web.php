<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/messages', [MessageController::class, 'store'])->middleware('throttle:30,1')->name('messages.store');
    Route::get('/messages/{message}/edit', [MessageController::class, 'edit'])->name('messages.edit');
    Route::patch('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->whereNumber('assignment')->name('assignments.show');
    Route::get('/assignments/{assignment}/download', [AssignmentController::class, 'download'])->name('assignments.download');
    Route::get('/challenges', [ChallengeController::class, 'index'])->name('challenges.index');
    Route::get('/challenges/{challenge}', [ChallengeController::class, 'show'])->whereNumber('challenge')->name('challenges.show');

    Route::middleware('role:teacher')->group(function () {
        Route::get('/students/create', [UserController::class, 'create'])->name('students.create');
        Route::post('/students', [UserController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [UserController::class, 'edit'])->name('students.edit');
        Route::patch('/students/{student}', [UserController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [UserController::class, 'destroy'])->name('students.destroy');
        Route::get('/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('submissions.index');
        Route::get('/submissions/{submission}/download', [AssignmentController::class, 'downloadSubmission'])->name('submissions.download');
        Route::get('/challenges/create', [ChallengeController::class, 'create'])->name('challenges.create');
        Route::post('/challenges', [ChallengeController::class, 'store'])->name('challenges.store');
    });
    Route::middleware('role:student')->group(function () {
        Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('submissions.store');
        Route::post('/challenges/{challenge}/guess', [ChallengeController::class, 'guess'])->middleware('throttle:30,1')->name('challenges.guess');
    });
});
