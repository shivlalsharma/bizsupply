<?php

namespace App\Http\Controllers;

use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use JsonResponds;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $notifications = $user->notifications()
            ->latest()
            ->limit(15)
            ->get()
            ->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->data['title'] ?? 'Notification',
                'message' => $n->data['message'] ?? '',
                'category' => $n->data['category'] ?? 'system',
                'action_url' => $n->data['action_url'] ?? null,
                'read_at' => $n->read_at?->toIso8601String(),
                'time_ago' => $n->created_at->diffForHumans(),
            ]);

        return $this->jsonSuccess('Notifications fetched.', [
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return $this->jsonSuccess('Notification marked as read.', [
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return $this->jsonSuccess('All notifications marked as read.', [
            'unread_count' => 0,
        ]);
    }
}
