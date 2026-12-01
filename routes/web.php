<?php

use App\Http\Controllers\IdeaController;
use App\Models\Idea;
use Illuminate\Support\Facades\Route;

Route::get('/', [IdeaController::class, 'index']);
Route::middleware('auth')->group(function () {
    Route::get('/ideas/create', [IdeaController::class, 'create']);
    Route::post('ideas', [IdeaController::class, 'store']);
    Route::get('ideas/{idea}', [IdeaController::class, 'show']);
    Route::get('ideas/{idea}/edit', [IdeaController::class, 'edit']);
    Route::patch('/ideas/{idea}', [IdeaController::class, 'update']);
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy']);

    Route::delete('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [\App\Http\Controllers\AuthController::class, 'register']);
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'store']);
    Route::get('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'authenticate']);

});

Route::get('/admin',function(){
    Gate::authorize('isAdmin');
    return 'private only admin area';
});
