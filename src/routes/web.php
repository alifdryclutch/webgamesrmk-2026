<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiceGameController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemoryCardGameController;
use App\Http\Controllers\SnakeGameController;
use App\Http\Controllers\TicTacToeController;
// AdController removed
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});
/*
/ END
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/games', [GameController::class, 'index'])
    ->name('games.index');

Route::get('/games/dice', [DiceGameController::class, 'index'])
    ->name('games.dice');

Route::get('/games/tic-tac-toe', [TicTacToeController::class, 'index'])
    ->name('games.tic-tac-toe');

Route::get('/games/snake', [SnakeGameController::class, 'index'])
    ->name('games.snake');

Route::get('/games/memory-card', [MemoryCardGameController::class, 'index'])
    ->name('games.memory-card');

Route::post('/games/result', [GameController::class, 'storeResult'])
    ->middleware('auth')
    ->name('games.result');

Route::get('/games/{game}/leaderboard', [GameController::class, 'leaderboard'])
    ->name('games.leaderboard');

Route::get('/leaderboard/players', [GameController::class, 'topPlayers'])
    ->name('leaderboard.players');

// Ads feature removed

Route::redirect('/profilehalaman', '/profile');

// Profile Routes
Route::middleware('auth')->prefix('profile')->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
