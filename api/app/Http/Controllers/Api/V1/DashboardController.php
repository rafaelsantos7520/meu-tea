<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ArticleResource;
use App\Http\Resources\Api\V1\ChildSummaryResource;
use App\Models\Child;
use App\Services\AppCache;
use App\Services\DashboardService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function show(Request $request, Child $child, DashboardService $dashboardService): JsonResponse
    {
        Gate::authorize('view', $child);

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = isset($validated['date'])
            ? CarbonImmutable::parse($validated['date'])
            : CarbonImmutable::today();

        $payload = AppCache::rememberChild($child->id, "dashboard:{$date->toDateString()}", function () use ($request, $child, $date, $dashboardService): array {
            $data = $dashboardService->build($request->user(), $child, $date);

            return [
                'date' => $data['date'],
                'child' => (new ChildSummaryResource($data['child']))->resolve($request),
                'appointments' => $data['appointments'],
                'medications_summary' => $data['medications_summary'],
                'growth_summary' => $data['growth_summary'],
                'featured_articles' => ArticleResource::collection($data['featured_articles'])->resolve($request),
                'unread_notifications_count' => $data['unread_notifications_count'],
            ];
        });

        return response()->json($payload);
    }
}
