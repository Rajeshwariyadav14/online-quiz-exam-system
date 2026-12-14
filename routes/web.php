<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::redirect('/home', '/dashboard');

Route::get('/dashboard', [\App\Http\Controllers\HomeController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Custom Test Routes
    Route::get('tests/{test}/instructions', [\App\Http\Controllers\TestsController::class, 'instructions'])->name('tests.instructions');
    Route::get('tests/{test}/start', [\App\Http\Controllers\TestsController::class, 'start'])->name('tests.start');
    Route::post('tests/{test}/submit', [\App\Http\Controllers\TestsController::class, 'submit'])->name('tests.submit');

    // Mass Destroy Routes
    Route::post('users_mass_destroy', [\App\Http\Controllers\UsersController::class, 'massDestroy'])->name('users.mass_destroy');
    Route::post('topics_mass_destroy', [\App\Http\Controllers\TopicsController::class, 'massDestroy'])->name('topics.mass_destroy');
    Route::post('questions_mass_destroy', [\App\Http\Controllers\QuestionsController::class, 'massDestroy'])->name('questions.mass_destroy');
    Route::post('roles_mass_destroy', [\App\Http\Controllers\RolesController::class, 'massDestroy'])->name('roles.mass_destroy');
    Route::post('questions_options_mass_destroy', [\App\Http\Controllers\QuestionsOptionsController::class, 'massDestroy'])->name('questions_options.mass_destroy');

    // Admin Features
    Route::resource('tests', \App\Http\Controllers\TestsController::class);
    Route::resource('questions', \App\Http\Controllers\QuestionsController::class);
    Route::resource('users', \App\Http\Controllers\UsersController::class);
    Route::resource('results', \App\Http\Controllers\ResultsController::class);
    Route::resource('topics', \App\Http\Controllers\TopicsController::class);
    Route::resource('roles', \App\Http\Controllers\RolesController::class);
    Route::resource('questions_options', \App\Http\Controllers\QuestionsOptionsController::class);
    
    // New Features
    Route::resource('settings', \App\Http\Controllers\SettingsController::class);
    Route::resource('feedback', \App\Http\Controllers\FeedbackController::class);
    Route::resource('reports', \App\Http\Controllers\ReportsController::class);
    
    // Student Features
    Route::resource('support', \App\Http\Controllers\SupportController::class);
    Route::resource('leaderboard', \App\Http\Controllers\LeaderboardController::class);
});

require __DIR__.'/auth.php';
