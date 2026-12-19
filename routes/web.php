<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PatchNoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('patch-notes.index');
});

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute tulis didaftarkan lebih dulu supaya /games/create dan
    // /patch-notes/create tidak pernah tertangkap sebagai rute detail.
    Route::resource('games', GameController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('patch-notes', PatchNoteController::class)
        ->parameters(['patch-notes' => 'patchNote'])
        ->only(['create', 'store', 'edit', 'update', 'destroy']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Halaman baca publik: tamu boleh melihat, tapi tidak boleh mengubah data.
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show')->whereNumber('game');

Route::get('/patch-notes', [PatchNoteController::class, 'index'])->name('patch-notes.index');
Route::get('/patch-notes/{patchNote}', [PatchNoteController::class, 'show'])
    ->name('patch-notes.show')
    ->whereNumber('patchNote');

Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
