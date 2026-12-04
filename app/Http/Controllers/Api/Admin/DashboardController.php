<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Models\TeamMember;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return [
            'stats' => [
                'projects' => Project::count(),
                'photos' => ProjectImage::count(),
                'services' => Service::count(),
                'team' => TeamMember::count(),
                'posts' => Post::count(),
                'unread' => ContactMessage::whereNull('read_at')->count(),
            ],
            'messages' => ContactMessage::latest()->take(6)->get(),
            'projects' => Project::with('category:id,name')->withCount('images')->latest('updated_at')->take(5)->get(),
        ];
    }
}
