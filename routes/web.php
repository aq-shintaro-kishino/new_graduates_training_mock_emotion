<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MatchingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('skills', SkillController::class);
Route::resource('projects', ProjectController::class);

Route::get('/search/skills', [SearchController::class, 'skills'])->name('search.skills');
Route::get('/search/members', [SearchController::class, 'members'])->name('search.members');

Route::get('/profile/{id?}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

// AI-Powered Matching System Routes
Route::get('/ai/recommendations', [MatchingController::class, 'skillRecommendations'])->name('ai.recommendations');
Route::get('/ai/team-builder', [MatchingController::class, 'teamBuilder'])->name('ai.team-builder');
Route::get('/ai/skill-gap-analysis', [MatchingController::class, 'skillGapAnalysis'])->name('ai.skill-gap-analysis');
Route::get('/notifications', [MatchingController::class, 'realTimeNotifications'])->name('notifications');
