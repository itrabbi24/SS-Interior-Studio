<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Support\Locale;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return SiteSettings::all();
    }

    /** Bangla text for settings (Settings → বাংলা tab): current overrides + which keys are translatable. */
    public function translations()
    {
        return ['values' => SiteSettings::translations(), 'fields' => SiteSettings::TRANSLATABLE];
    }

    public function updateTranslations(Request $request, string $locale)
    {
        abort_unless(in_array($locale, Locale::SUPPORTED, true) && $locale !== 'en', 404);
        $request->validate(['values' => 'required|array']);
        SiteSettings::putTranslations($locale, $request->input('values'));

        return $this->translations();
    }

    public function update(Request $request, string $group)
    {
        abort_unless(array_key_exists($group, SiteSettings::defaults()), 404);
        $request->validate(['values' => 'required|array']);
        SiteSettings::put($group, $request->input('values'));

        return SiteSettings::all();
    }
}
