<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CareerOpportunityController;
use App\Http\Controllers\FacultyMemberController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\StudentWorkController;
use App\Http\Controllers\AlumnusController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\MediaController;


// Public routes
Route::get('/', [PublicController::class, 'index']);
Route::get('/test', [PublicController::class, 'index']);

// Authentication (simple session based)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Program management (single program) - requires authentication
Route::middleware('auth')->group(function () {
	// show edit form for the single program
	Route::get('program', [ProgramController::class, 'edit'])->name('program.edit');
	// update the single program
	Route::post('program', [ProgramController::class, 'update'])->name('program.update');

    Route::resource('activities', ActivityController::class);
    Route::resource('career-opportunities', CareerOpportunityController::class);
    Route::resource('faculty-members', FacultyMemberController::class);
    Route::resource('laboratories', LaboratoryController::class);
    Route::resource('student-works', StudentWorkController::class);
    Route::resource('alumni', AlumnusController::class);
    Route::resource('videos', VideoController::class);
    Route::resource('media', MediaController::class);
});
