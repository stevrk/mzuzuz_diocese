<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\AboutSectionController;

Route::get('/', [PagesController::class, 'home'])->name('home');

Route::prefix('about')->group(function () {
    Route::get('/history', [AboutSectionController::class, 'history'])->name('about.history');
    Route::get('/mission-vision', [AboutSectionController::class, 'missionVision'])->name('about.mission-vision');
    Route::get('/organizational-structure', [AboutSectionController::class,'organizationalStructure'])->name('about.organizational-structure');
    Route::get('/bishop', [AboutSectionController::class, 'bishopProfile'])->name('about.bishop');
    Route::get('/clergy', [AboutSectionController::class, 'clergyDirectory'])->name('about.clergy');
    Route::get('/deaneries', [AboutSectionController::class, 'deaneries'])->name('about.deaneries');
});






