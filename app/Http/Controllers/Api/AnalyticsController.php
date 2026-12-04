<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\PageView;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * First-party visitor analytics.
 *  - track():  public, called by the SPA on every page change (bots, admin pages and logged-in admins are skipped)
 *  - report(): admin, aggregated numbers for Admin -> Analytics
 */
class AnalyticsController extends Controller
{
    private const BOTS = '/bot|crawl|spider|slurp|facebookexternalhit|preview|headless|lighthouse|curl|wget|python|monitor/i';

    public function track(Request $request)
    {
        $data = $request->validate([
            'path' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'referrer' => 'nullable|string|max:1000',
        ]);
        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match(self::BOTS, $ua) || Str::startsWith($data['path'], '/admin')) {
            return response()->noContent();
        }

        $data += ['title' => null, 'referrer' => null]; // optional fields may be absent
        $ref = $data['referrer'] ? parse_url($data['referrer'], PHP_URL_HOST) : null;
        $ref = $ref ? preg_replace('/^(www\.|m\.|l\.|lm\.)/', '', strtolower($ref)) : null;
        if ($ref === $request->getHost()) {
            $ref = null; // internal navigation
        }

        PageView::create([
            'path' => Str::limit(strtok($data['path'], '?#'), 250, ''),
            'title' => $data['title'] ? Str::limit($data['title'], 250, '') : null,
            'referrer' => $ref,
            'device' => preg_match('/iPad|Tablet/i', $ua) ? 'tablet' : (preg_match('/Mobi|Android|iPhone/i', $ua) ? 'mobile' : 'desktop'),
            'browser' => $this->browser($ua),
            'visitor' => sha1($request->ip().'|'.$ua.'|'.now()->toDateString().'|'.config('app.key')),
            'created_at' => now(),
        ]);

        return response()->noContent();
    }

    public function report(Request $request)
    {
        $days = in_array((int) $request->query('days'), [7, 30, 90], true) ? (int) $request->query('days') : 30;
        $from = now()->subDays($days - 1)->startOfDay();
        $prevFrom = (clone $from)->subDays($days);
        $range = PageView::where('created_at', '>=', $from);

        $daily = PageView::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as views, COUNT(DISTINCT visitor) as visitors')
            ->groupBy('d')->pluck('views', 'd')->all();
        $dailyVisitors = PageView::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, COUNT(DISTINCT visitor) as visitors')->groupBy('d')->pluck('visitors', 'd')->all();
        $series = [];
        for ($i = 0; $i < $days; $i++) {
            $d = (clone $from)->addDays($i)->toDateString();
            $series[] = ['date' => $d, 'views' => (int) ($daily[$d] ?? 0), 'visitors' => (int) ($dailyVisitors[$d] ?? 0)];
        }

        $top = fn ($col, $limit = 8) => (clone $range)->whereNotNull($col)
            ->select($col.' as label', DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT visitor) as visitors'))
            ->groupBy($col)->orderByDesc('views')->limit($limit)->get();

        $visitors = (clone $range)->distinct('visitor')->count('visitor');
        $prevVisitors = PageView::whereBetween('created_at', [$prevFrom, $from])->distinct('visitor')->count('visitor');
        $enquiries = ContactMessage::where('created_at', '>=', $from)->count();

        return [
            'days' => $days,
            'totals' => [
                'visitors' => $visitors,
                'views' => (clone $range)->count(),
                'today' => PageView::where('created_at', '>=', Carbon::today())->distinct('visitor')->count('visitor'),
                'online' => PageView::where('created_at', '>=', now()->subMinutes(5))->distinct('visitor')->count('visitor'),
                'enquiries' => $enquiries,
                'conversion' => $visitors ? round($enquiries / $visitors * 100, 1) : 0,
                'change' => $prevVisitors ? round(($visitors - $prevVisitors) / $prevVisitors * 100) : null,
            ],
            'series' => $series,
            'pages' => (clone $range)->select('path as label', DB::raw('MAX(title) as title'), DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT visitor) as visitors'))
                ->groupBy('path')->orderByDesc('views')->limit(10)->get(),
            'sources' => $top('referrer'),
            'devices' => $top('device', 3),
            'browsers' => $top('browser', 6),
        ];
    }

    private function browser(string $ua): string
    {
        foreach (['Edg' => 'Edge', 'OPR' => 'Opera', 'SamsungBrowser' => 'Samsung', 'UCBrowser' => 'UC Browser', 'Firefox' => 'Firefox', 'Chrome' => 'Chrome', 'Safari' => 'Safari'] as $k => $v) {
            if (str_contains($ua, $k)) {
                return $v;
            }
        }

        return 'Other';
    }
}
