<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ErrorLog;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\StreamedResponse;

// Small admin helpers: sidebar badges, Ctrl+K quick search, CSV export of enquiries, cache clearing.
class ToolsController extends Controller
{
    public function badges()
    {
        return [
            'messages' => ContactMessage::whereNull('read_at')->count(),
            'errors' => ErrorLog::where('resolved', false)->count(),
        ];
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 2) {
            return ['results' => []];
        }
        $like = "%$q%";
        $results = [];
        foreach (Project::where('title', 'like', $like)->limit(5)->get(['id', 'title']) as $p) {
            $results[] = ['type' => 'Project', 'title' => $p->title, 'to' => "/admin/projects/{$p->id}"];
        }
        foreach (Post::where('title', 'like', $like)->limit(5)->get(['id', 'title']) as $p) {
            $results[] = ['type' => 'Article', 'title' => $p->title, 'to' => "/admin/posts/{$p->id}"];
        }
        foreach (TeamMember::where('name', 'like', $like)->orWhere('designation', 'like', $like)->limit(5)->get(['id', 'name', 'designation']) as $m) {
            $results[] = ['type' => 'Team', 'title' => $m->name, 'hint' => $m->designation, 'to' => '/admin/team'];
        }
        foreach (Service::where('title', 'like', $like)->limit(5)->get(['id', 'title']) as $s) {
            $results[] = ['type' => 'Service', 'title' => $s->title, 'to' => '/admin/services'];
        }
        foreach (ContactMessage::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like))
            ->latest()->limit(5)->get(['id', 'name', 'phone']) as $m) {
            $results[] = ['type' => 'Message', 'title' => $m->name, 'hint' => $m->phone, 'to' => "/admin/messages?open={$m->id}"];
        }

        return ['results' => $results];
    }

    public function exportMessages(): StreamedResponse
    {
        $name = 'enquiries-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Bangla text correctly
            fputcsv($out, ['Date', 'Name', 'Phone', 'Email', 'Service', 'Subject', 'Message', 'Read']);
            ContactMessage::latest()->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $m) {
                    fputcsv($out, [$m->created_at?->format('Y-m-d H:i'), $m->name, $m->phone, $m->email, $m->service, $m->subject, $m->message, $m->read_at ? 'Yes' : 'No']);
                }
            });
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return ['message' => 'Cache cleared — the website now shows the latest content.'];
    }
}
