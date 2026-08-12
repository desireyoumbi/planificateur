<?php

use App\Http\Controllers\taskController;
use App\Http\Controllers\meetingController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

//  Routes publiques (authentification)
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//  Routes protégées (nécessitent authentification)
Route::middleware(['auth'])->group(function () {
    // Tâches
    Route::get('/', [taskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [taskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [taskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [taskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [taskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [taskController::class, 'destroy'])->name('tasks.destroy');
    Route::patch('/tasks/{task}/toggle', [taskController::class, 'toggleComplete'])->name('tasks.toggle');
    Route::get('/tasks/export/pdf', [taskController::class, 'exportPdf'])->name('tasks.export.pdf');


    
    // Réunions
    Route::get('/meetings', [meetingController::class, 'index'])->name('meetings.index');
    Route::get('/meetings/create', [meetingController::class, 'create'])->name('meetings.create');
    Route::post('/meetings', [meetingController::class, 'store'])->name('meetings.store');
    Route::get('/meetings/{meeting}/edit', [meetingController::class, 'edit'])->name('meetings.edit');
    Route::put('/meetings/{meeting}', [meetingController::class, 'update'])->name('meetings.update');
    Route::delete('/meetings/{meeting}', [meetingController::class, 'destroy'])->name('meetings.destroy');
    Route::patch('/meetings/{meeting}/toggle', [meetingController::class, 'toggleActive'])->name('meetings.toggle');
});