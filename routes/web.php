<?php

use App\Http\Controllers\SeoController;
use App\Http\Controllers\SpaController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('robots.txt', [SeoController::class, 'robots']);

// Old site URLs → new URLs (301) so existing Google rankings & shared links keep working.
Route::permanentRedirect('service-details', '/services');
Route::permanentRedirect('login', '/admin/login');
Route::permanentRedirect('dashboard', '/admin');

// Everything else is rendered by the Vue SPA; SpaController injects per-page SEO meta server-side.
Route::get('{any?}', SpaController::class)->where('any', '^(?!api|storage|build|up).*$')->middleware(SetLocale::class);
