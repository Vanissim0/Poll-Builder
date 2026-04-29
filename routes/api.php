<?php

use App\Http\Controllers\Api\PollController;
use Illuminate\Support\Facades\Route;

Route::prefix('polls')->group(function (): void {
    Route::post('/', [PollController::class, 'store']);
    Route::get('{shortCode}', [PollController::class, 'show']);
    Route::post('{shortCode}/vote', [PollController::class, 'vote']);
});
