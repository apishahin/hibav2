<?php

namespace App\Http\Controllers;

use App\Models\HibaNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('pages.notifications.index', [
            'notifications' => HibaNotification::where('user_id', $user->id)
                ->with('listing')
                ->orderByDesc('created_at')
                ->get(),
            'unread' => HibaNotification::where('user_id', $user->id)->unread()->count(),
        ]);
    }

    /** "done_all Clear Unread" in the original header. */
    public function clear(Request $request): RedirectResponse
    {
        HibaNotification::where('user_id', $request->user()->id)
            ->unread()
            ->update(['is_read' => true]);

        return back()->with('status', 'সব নোটিফিকেশন পড়া হয়েছে।');
    }

    /** Opening a notification marks just that one read. */
    public function markRead(Request $request, HibaNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $notification->update(['is_read' => true]);

        return redirect($notification->action_url ?: route('notifications.index'));
    }
}
