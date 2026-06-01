<?php

use App\Http\Controllers\CandidateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\VoterController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('elections', ElectionController::class);
    Route::resource('positions', PositionController::class);
    Route::resource('voters', VoterController::class);
    Route::resource('candidates', CandidateController::class);
    Route::resource('votes', VoteController::class)->except(['edit', 'update']);
});

require __DIR__.'/settings.php';
