<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhotographyCollectionController;
use App\Http\Controllers\PhotographyController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Rate limiting : middleware groupe « api » (throttle:api, voir bootstrap/app.php et config/rate_limiting.php)

Route::get('/', [HomeController::class, 'index']);
Route::get('/health', function () {
    $database = rescue(
        fn () => DB::connection()->getPdo() ? 'connected' : 'disconnected',
        'disconnected',
        false,
    );

    $healthy = $database === 'connected';

    return response()->json([
        'status' => $healthy ? 'healthy' : 'unhealthy',
        'timestamp' => now()->toISOString(),
        'database' => $database,
    ], $healthy ? 200 : 503);
});
Route::get('/cameras', [CameraController::class, 'index']);
Route::get('/camera/{camera:slug}', [CameraController::class, 'show']);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/project/{project:slug}', [ProjectController::class, 'show']);
Route::get('/photographies', [PhotographyController::class, 'index']);
Route::get('/photography/{photography:slug}', [PhotographyController::class, 'show']);
Route::get('/collections', [PhotographyCollectionController::class, 'index']);
Route::get('/collection/{photographyCollection:slug}', [PhotographyCollectionController::class, 'show']);
Route::get('/experiences', [ExperienceController::class, 'index']);
Route::get('/experience/{experience:slug}', [ExperienceController::class, 'show']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/article/{article:slug}', [ArticleController::class, 'show']);
Route::post('/article/{article:slug}/read', [ArticleController::class, 'read']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/category/{category:slug}', [CategoryController::class, 'show']);
Route::get('/blocks', [BlockController::class, 'index']);
Route::get('/block/{block:slug}', [BlockController::class, 'show']);
