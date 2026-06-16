<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CMS\AnswerController;
use App\Http\Controllers\CMS\AssessmentSettingController;
use App\Http\Controllers\CMS\QuestionController;
use App\Http\Controllers\CMS\RecommendationTemplateController;
use App\Http\Controllers\FreedomwallController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\SeederController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Auth::routes(['login' => false, 'register' => false]);
Route::get('/main', [PublicController::class, 'index'])
    ->name('main.page');
Route::get('well-being', [PublicController::class, 'wellBeing'])
    ->name('well.being');
// registration
Route::get('/registration', [RegisterController::class, 'index'])
    ->name('registration');
Route::post('/registration/store', [RegisterController::class, 'store'])
    ->name('register.store');
// login
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');
Route::post('Login/check', [LoginController::class, 'login'])
    ->name('login.check');
// freedom wall
Route::resource('/freedomwall', FreedomwallController::class);
// Game
Route::get('game/endless', [GameController::class, 'endless'])
    ->name('game.endless');
Route::get('game/flappy', [GameController::class, 'flappy'])
    ->name('game.flappy');
Route::get('game/tictactoe', [GameController::class, 'tictactoe'])
    ->name('game.tictactoe');

// answer again
Route::post('/answeragain', [HomeController::class, 'answerAgain'])->name('assessment.reset');
// Superadmin
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'index'])
            ->name('dashboard');
        Route::resource('question', QuestionController::class)->except(['create', 'show']);
        Route::resource('answer', AnswerController::class)->except(['create', 'show']);
        Route::resource('assessment-setting', AssessmentSettingController::class)
            ->except(['show', 'create']);
        Route::resource('recommendation-template', RecommendationTemplateController::class)
            ->except(['show', 'create']);
        Route::resource('response', ResponseController::class)->only('store');
        Route::post('/table-seed', [SeederController::class, 'seeder'])
            ->name('table.seed');
    });

// Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'index'])
            ->name('dashboard');
        Route::resource('question', QuestionController::class)->except(['create', 'show']);
        Route::resource('answer', AnswerController::class)->except(['create', 'show']);
        Route::resource('assessment-setting', AssessmentSettingController::class)
            ->except(['show', 'create']);
        Route::resource('recommendation-template', RecommendationTemplateController::class)
            ->except(['show', 'create']);
        Route::resource('response', ResponseController::class)->only('store');
    });

// User
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'index'])
            ->name('dashboard');
        Route::resource('response', ResponseController::class)->only('store');

    });
