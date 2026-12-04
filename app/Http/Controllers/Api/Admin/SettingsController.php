<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return SiteSettings::all();
    }

    public function update(Request $request, string $group)
    {
        abort_unless(array_key_exists($group, SiteSettings::defaults()), 404);
        $request->validate(['values' => 'required|array']);
        SiteSettings::put($group, $request->input('values'));

        return SiteSettings::all();
    }
}
