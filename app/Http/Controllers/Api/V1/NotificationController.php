<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\NotificationResource;
use App\Models\AppNotification;
use App\Services\AppCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $payload = AppCache::rememberUser($user->id, 'notifications', function () use ($request, $user): array {
            $notifications = $user->appNotifications()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit(50)
                ->get();

            $today = $notifications->filter(fn (AppNotification $n) => $n->created_at?->isToday() ?? false)->values();
            $earlier = $notifications->reject(fn (AppNotification $n) => $n->created_at?->isToday() ?? false)->values();

            return [
                'unread_count' => $user->appNotifications()->whereNull('read_at')->count(),
                'today' => NotificationResource::collection($today)->resolve($request),
                'earlier' => NotificationResource::collection($earlier)->resolve($request),
            ];
        }, 45);

        return response()->json($payload);
    }

    public function markRead(AppNotification $notification): JsonResponse
    {
        Gate::authorize('update', $notification);

        if ($notification->read_at === null) {
            $notification->forceFill(['read_at' => now()])->save();
            AppCache::invalidateUser($notification->user_id);
            foreach ($notification->user->children()->pluck('id') as $childId) {
                AppCache::invalidateChild((int) $childId);
            }
        }

        return response()->json([
            'data' => new NotificationResource($notification),
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()
            ->appNotifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        AppCache::invalidateUser($request->user()->id);
        foreach ($request->user()->children()->pluck('id') as $childId) {
            AppCache::invalidateChild((int) $childId);
        }

        return response()->json([
            'unread_count' => 0,
            'message' => 'Todas as notificações foram marcadas como lidas.',
        ]);
    }
}
