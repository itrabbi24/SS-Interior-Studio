<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use App\Support\SiteSettings;
use Closure;
use Illuminate\Http\Request;

/**
 * Picks the visitor's language: X-Locale header (SPA API calls) → `locale` cookie (set by the language switch)
 * → English. Only when Settings → General → "Enable Bangla" is on. Public routes also turn on translated model output.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next, string $mode = 'public')
    {
        // English is always the default; Bangla only when enabled in Settings and chosen by the visitor.
        $locale = SiteSettings::get('general.enable_bangla') ? ($request->header('X-Locale') ?: $request->cookie('locale') ?: 'en') : 'en';
        app()->setLocale(in_array($locale, Locale::SUPPORTED, true) ? $locale : 'en');
        Locale::$public = $mode === 'public';

        return $next($request);
    }
}
