<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Child;
use App\Models\DeviceToken;
use App\Models\User;
use App\Services\AppCache;
use App\Services\ExpoPushService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::query()->where('is_admin', false)->count(),
            'devices' => DeviceToken::query()->count(),
        ];

        $recentBroadcasts = AppNotification::query()
            ->where('type', NotificationType::AdminBroadcast)
            ->latest('id')
            ->limit(20)
            ->get()
            ->unique(fn (AppNotification $item): string => $item->title.'|'.$item->body)
            ->take(8)
            ->values();

        return view('admin.notifications.index', compact('stats', 'recentBroadcasts'));
    }

    public function broadcast(Request $request, ExpoPushService $expoPush): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:500'],
        ]);

        $userIds = User::query()
            ->where('is_admin', false)
            ->pluck('id');

        $now = now();
        $rows = [];

        foreach ($userIds as $userId) {
            $rows[] = [
                'user_id' => $userId,
                'child_id' => null,
                'type' => NotificationType::AdminBroadcast->value,
                'title' => $validated['title'],
                'body' => $validated['body'],
                'data' => json_encode(['source' => 'admin_broadcast'], JSON_THROW_ON_ERROR),
                'read_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            AppNotification::query()->insert($rows);
        }

        Child::query()->pluck('id')->each(fn (int $childId) => AppCache::invalidateChild($childId));

        $pushSent = 0;
        if ($request->boolean('send_push', true)) {
            $tokens = DeviceToken::query()
                ->whereIn('user_id', $userIds)
                ->pluck('token')
                ->all();

            $pushSent = $expoPush->sendToTokens($tokens, $validated['title'], $validated['body'], [
                'source' => 'admin_broadcast',
            ]);
        }

        return redirect()
            ->route('admin.notifications.index')
            ->with('status', "Notificação enviada para {$userIds->count()} usuário(s) ({$pushSent} push(es) disparado(s)).");
    }
}
