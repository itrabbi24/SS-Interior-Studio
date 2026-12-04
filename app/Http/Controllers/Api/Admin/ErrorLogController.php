<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ErrorLog;
use Illuminate\Http\Request;

// Admin -> Error log: search by reference / message, mark resolved, clear.
class ErrorLogController extends Controller
{
    public function index(Request $request)
    {
        $q = ErrorLog::query()->latest('id');
        if ($s = trim((string) $request->query('search'))) {
            $q->where(fn ($w) => $w->where('ref', $s)->orWhere('message', 'like', "%$s%")->orWhere('url', 'like', "%$s%"));
        }
        if ($request->query('status') === 'open') {
            $q->where('resolved', false);
        }

        return $q->select('id', 'ref', 'status', 'type', 'message', 'file', 'line', 'method', 'url', 'ip', 'resolved', 'created_at')
            ->paginate(25)->withQueryString()
            ->through(fn ($e) => $e)
            ->toArray() + ['open' => ErrorLog::where('resolved', false)->count()];
    }

    public function show(ErrorLog $errorLog)
    {
        return $errorLog;
    }

    public function toggle(ErrorLog $errorLog)
    {
        $errorLog->update(['resolved' => ! $errorLog->resolved]);

        return $errorLog;
    }

    public function destroy(ErrorLog $errorLog)
    {
        $errorLog->delete();

        return response()->noContent();
    }

    public function clearResolved()
    {
        return ['deleted' => ErrorLog::where('resolved', true)->delete()];
    }
}
