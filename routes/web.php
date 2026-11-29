<?php

use App\Http\Controllers\Auth\GitHubController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GitHubRepositoryController;
use App\Http\Controllers\ProjectConfigController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectRepositoryController;
use App\Http\Controllers\ProjectRuleController;
use App\Http\Controllers\RegenerateProjectTokenController;
use App\Support\ConfigCatalog;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::inertia('/docs', 'Docs')->name('docs');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::put('projects/{project}/rules', [ProjectRuleController::class, 'update'])->name('projects.rules.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::patch('projects/{project}/repository', [ProjectRepositoryController::class, 'update'])->name('projects.repository.update');

    Route::get('github/repositories', [GitHubRepositoryController::class, 'index'])->name('github.repositories');

    Route::post('projects/{project}/token', RegenerateProjectTokenController::class)
        ->middleware('throttle:6,1')
        ->name('projects.token.regenerate');

    Route::prefix('projects/{project}/configs')->name('projects.configs.')->group(function () {
        Route::get('/', [ProjectConfigController::class, 'index'])->name('index');

        // Unknown tool ids never reach the controller: they 404 at the router.
        Route::put('{tool}', [ProjectConfigController::class, 'update'])
            ->whereIn('tool', array_keys(ConfigCatalog::all()))
            ->name('update');
        Route::delete('{tool}', [ProjectConfigController::class, 'destroy'])
            ->whereIn('tool', array_keys(ConfigCatalog::all()))
            ->name('destroy');
    });

});

Route::get('auth/github/repo-access', [GitHubController::class, 'requestRepoAccess'])
    ->middleware('auth')
    ->name('auth.github.repo-access');

Route::get('auth/github/redirect', [GitHubController::class, 'redirect'])->name('auth.github.redirect');
Route::get('auth/github/callback', [GitHubController::class, 'callback'])->name('auth.github.callback');

require __DIR__.'/settings.php';
