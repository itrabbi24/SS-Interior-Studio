<?php

use App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\PublicController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
| Public API (consumed by the Vue SPA)
*/
Route::controller(PublicController::class)->middleware(SetLocale::class)->group(function () {
    Route::get('site', 'site');
    Route::get('home', 'home');
    Route::get('services', 'services');
    Route::get('services/{slug}', 'service');
    Route::get('projects', 'projects');
    Route::get('projects/{slug}', 'project');
    Route::get('team', 'team');
    Route::get('samples', 'samples');
    Route::get('posts', 'posts');
    Route::get('posts/{slug}', 'post');
    Route::post('contact', 'contact')->middleware('throttle:5,1');
});

/*
| Admin API (Sanctum bearer token)
*/
// Visitor analytics beacon (SPA calls this on each page change).
Route::post('track', [AnalyticsController::class, 'track'])->middleware('throttle:60,1');

Route::prefix('admin')->middleware(SetLocale::class.':admin')->group(function () {
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [Admin\AuthController::class, 'me']);
        Route::post('logout', [Admin\AuthController::class, 'logout']);
        Route::put('profile', [Admin\AuthController::class, 'updateProfile']);
        Route::get('dashboard', Admin\DashboardController::class);

        Route::get('settings', [Admin\SettingsController::class, 'index']);
        Route::get('settings/translations', [Admin\SettingsController::class, 'translations']);
        Route::put('settings/translations/{locale}', [Admin\SettingsController::class, 'updateTranslations']);
        Route::put('settings/{group}', [Admin\SettingsController::class, 'update']);
        Route::post('upload', [Admin\UploadController::class, 'store']);

        $crud = [
            'slides' => Admin\HeroSlideController::class,
            'services' => Admin\ServiceController::class,
            'project-categories' => Admin\ProjectCategoryController::class,
            'projects' => Admin\ProjectController::class,
            'team-departments' => Admin\TeamDepartmentController::class,
            'team-members' => Admin\TeamMemberController::class,
            'post-categories' => Admin\PostCategoryController::class,
            'posts' => Admin\PostController::class,
            'testimonials' => Admin\TestimonialController::class,
            'samples' => Admin\SampleController::class,
        ];
        foreach ($crud as $uri => $controller) {
            Route::post("$uri/reorder", [$controller, 'reorder']);
            Route::apiResource($uri, $controller)->parameters([$uri => 'id']);
        }

        Route::post('projects/{project:id}/images', [Admin\ProjectController::class, 'uploadImages']);
        Route::post('projects/{project:id}/images/reorder', [Admin\ProjectController::class, 'reorderImages']);
        Route::put('projects/{project:id}/images/{image}', [Admin\ProjectController::class, 'updateImage']);
        Route::delete('projects/{project:id}/images/{image}', [Admin\ProjectController::class, 'deleteImage']);

        Route::get('analytics', [AnalyticsController::class, 'report']);
        Route::get('badges', [Admin\ToolsController::class, 'badges']);
        Route::get('search', [Admin\ToolsController::class, 'search']);
        Route::get('messages/export', [Admin\ToolsController::class, 'exportMessages']);
        Route::post('tools/clear-cache', [Admin\ToolsController::class, 'clearCache']);
        Route::get('error-logs', [Admin\ErrorLogController::class, 'index']);
        Route::delete('error-logs/resolved', [Admin\ErrorLogController::class, 'clearResolved']);
        Route::get('error-logs/{errorLog}', [Admin\ErrorLogController::class, 'show']);
        Route::post('error-logs/{errorLog}/toggle', [Admin\ErrorLogController::class, 'toggle']);
        Route::delete('error-logs/{errorLog}', [Admin\ErrorLogController::class, 'destroy']);
        Route::get('messages', [Admin\MessageController::class, 'index']);
        Route::get('messages/{message}', [Admin\MessageController::class, 'show']);
        Route::post('messages/{message}/toggle-read', [Admin\MessageController::class, 'toggleRead']);
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy']);
    });
});
