<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use Illuminate\Http\Request;

/** Single image upload used by every image field and the rich-text editor. Returns {path,url}. */
class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,webp,gif,svg,ico|max:15360',
            'folder' => 'nullable|alpha_dash|max:40',
        ]);
        $file = $request->file('file');
        $folder = $request->input('folder', 'uploads');

        if (in_array(strtolower($file->getClientOriginalExtension()), ['svg', 'ico', 'gif'])) {
            $path = $file->store($folder.'/'.now()->format('Y/m'), 'public');
            $stored = ['path' => $path, 'width' => null, 'height' => null];
        } else {
            $stored = Media::store($file, $folder);
        }

        return response()->json($stored + ['url' => Media::url($stored['path'])], 201);
    }
}
