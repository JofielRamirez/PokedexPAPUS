<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MinigameController;

// Auth (sin login requerido)
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas (requieren login)
Route::middleware('auth')->group(function () {
    Route::get('/',                  [PokemonController::class, 'home'])->name('home');
    Route::get('/pokemon',           [PokemonController::class, 'index'])->name('pokemon.index');
    Route::get('/pokemon/{name}',    [PokemonController::class, 'show'])->name('pokemon.show');
    Route::get('/about',             [PokemonController::class, 'about'])->name('about');

    // Favoritos
    Route::get('/favorites',         [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{name}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Descargar pokemon
    Route::post('/pokemon/{name}/download', [PokemonController::class, 'download'])->name('pokemon.download');

    // Minijuegos
    Route::get('/minigames',         [MinigameController::class, 'index'])->name('minigames.index');
    Route::get('/minigames/trivia',  [MinigameController::class, 'trivia'])->name('minigames.trivia');
    Route::get('/minigames/runner',  [MinigameController::class, 'runner'])->name('minigames.runner');
});