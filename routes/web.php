<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\AboutSectionController;
use App\Http\Controllers\DirectoratesController;
use App\Http\Controllers\VacanciesController;
use App\Http\Controllers\ServicesController;

Route::get('/', [PagesController::class, 'home'])->name('home');

Route::prefix('about')->group(function () {
    Route::get('/history', [AboutSectionController::class, 'history'])->name('about.history');
    Route::get('/mission-vision', [AboutSectionController::class, 'missionVision'])->name('about.mission-vision');
    Route::get('/organizational-structure', [AboutSectionController::class,'organizationalStructure'])->name('about.organizational-structure');
    Route::get('/bishop', [AboutSectionController::class, 'bishopProfile'])->name('about.bishop');
    Route::get('/clergy', [AboutSectionController::class, 'clergyDirectory'])->name('about.clergy');
    Route::get('/deaneries', [AboutSectionController::class, 'deaneries'])->name('about.deaneries');
});

// Directorates Routes
Route::prefix('directorates')->group(function () {
    Route::get('/social-development', [DirectoratesController::class, 'socialDevelopment'])->name('directorates.social-development');
    Route::get('/pastoral', [DirectoratesController::class, 'pastoral'])->name('directorates.pastoral');
    
    Route::get('/finance', [DirectoratesController::class, 'finance'])->name('directorates.finance');
});

// Vacancies route
Route::get('/vacancies', [VacanciesController::class, 'vacancies'])->name('vacancies');




// Services routes
Route::prefix('services')->group(function () {
    Route::get('/donations', [ServicesController::class, 'donations'])->name('services.donations');
    Route::get('/mass-intentions', [ServicesController::class, 'massIntentions'])->name('services.mass-intentions');
    
    Route::get('/event-registration', [ServicesController::class, 'eventRegistration'])->name('services.event-registration');
    Route::get('/downloads', [ServicesController::class, 'downloads'])->name('services.downloads');
});


Route::get('/contact', [PagesController::class, 'contact'])->name('contact');

Route::get('/news', [PagesController::class, 'news'])->name('news');
Route::get('/Events', [PagesController::class, 'Events'])->name('events');





