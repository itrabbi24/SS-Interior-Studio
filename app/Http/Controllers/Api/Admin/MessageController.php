<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        return ContactMessage::query()
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%")->orWhere('phone', 'like', "%$t%")->orWhere('message', 'like', "%$t%")))
            ->when($request->query('status') === 'unread', fn ($q) => $q->whereNull('read_at'))
            ->latest()->paginate(15);
    }

    public function show(ContactMessage $message)
    {
        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return $message;
    }

    public function toggleRead(ContactMessage $message)
    {
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return $message;
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return response()->noContent();
    }
}
