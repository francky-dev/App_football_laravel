<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MatchController;

use function PHPUnit\Framework\matches;

// Page d’accueil (publique)
Route::get('/', [MainController::class, 'index'])->name('home');

// Auth - accès public (invités uniquement)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Déconnexion - uniquement connectés
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard - accessible uniquement aux connectés
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Équipes - CRUD complet (protégé)
Route::resource('teams', TeamController::class);

Route::middleware('auth')->group(function () {
    Route::resource('teams', TeamController::class)->only([
        'edit', 'update', 'destroy', 'create'
    ]);
});

// Joueurs - routes protégées
Route::middleware('auth')->group(function () {
    // Liste de tous les joueurs
    
    Route::get('/players/create', [PlayerController::class, 'create'])->name('players.create');
    Route::post('/players', [PlayerController::class, 'store'])->name('players.store');
    Route::get('/players/{player}/edit', [PlayerController::class, 'edit'])->name('players.edit');
    Route::put('/players/{player}', [PlayerController::class, 'update'])->name('players.update');
    Route::delete('/players/{player}', [PlayerController::class, 'destroy'])->name('players.destroy');
});
Route::get('/players', [PlayerController::class, 'index'])->name('players.index');

// Matchs - CRUD complet (protégé)
Route::resource('matches', MatchController::class);

Route::middleware('auth')->group(function () {
    Route::resource('matches', MatchController::class)->only([
        'edit', 'update', 'destroy', 'create'
    ]);
});