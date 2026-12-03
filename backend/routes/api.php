<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\MusicaController;
use App\Http\Controllers\AlbumsController;
use App\Http\Controllers\ArtisaController;

Route::prefix('musicas')->group(function () {
    Route::get('/',  [MusicaController::class, 'index']);
    Route::post('/', [MusicaController::class, 'store']); // antes apontava para 'index'
});

Route::prefix('artistas')->group(function () {
    Route::post('/',        [ArtisaController::class, 'store']);   // CREATE
    Route::get('/',         [ArtisaController::class, 'index']);   // READ ALL
    Route::get('/{id}',     [ArtisaController::class, 'show']);    // READ ONE
    Route::put('/{id}',     [ArtisaController::class, 'update']);  // UPDATE
    Route::delete('/{id}',  [ArtisaController::class, 'destroy']); // DELETE
});

Route::prefix('albums')->group(function () {
    Route::post('/',        [AlbumsController::class, 'store']);
    Route::get('/',         [AlbumsController::class, 'index']);
    Route::get('/{id}',     [AlbumsController::class, 'show']);
    Route::put('/{id}',     [AlbumsController::class, 'update']);
    Route::delete('/{id}',  [AlbumsController::class, 'destroy']); // antes estava sem {id}
});

// ===================== PÚBLICAS (sem token) =====================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);


// ===================== PROTEGIDAS (exigem Bearer token) =====================

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/playlists',         [PlaylistController::class, 'index']);
    Route::post('/playlists',        [PlaylistController::class, 'store']);
    Route::delete('/playlists/{id}', [PlaylistController::class, 'destroy']);
});