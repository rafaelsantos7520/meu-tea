<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Health\StoreGrowthRecordRequest;
use App\Http\Resources\Api\V1\GrowthRecordResource;
use App\Models\Child;
use App\Services\AppCache;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GrowthRecordController extends Controller
{
    public function index(Request $request, Child $child): JsonResponse
    {
        Gate::authorize('view', $child);

        $payload = AppCache::rememberChild($child->id, 'growth', function () use ($request, $child): array {
            $records = $child->growthRecords()
                ->orderByDesc('recorded_at')
                ->orderByDesc('id')
                ->get();

            $latest = $records->first();
            $previousMonth = $child->growthRecords()
                ->whereDate('recorded_at', '<', CarbonImmutable::today()->startOfMonth()->toDateString())
                ->orderByDesc('recorded_at')
                ->orderByDesc('id')
                ->first();

            $currentWeight = $latest?->weight_kg !== null
                ? (float) $latest->weight_kg
                : ($child->weight_kg !== null ? (float) $child->weight_kg : null);

            $weightDeltaMonth = ($currentWeight !== null && $previousMonth?->weight_kg !== null)
                ? round($currentWeight - (float) $previousMonth->weight_kg, 2)
                : null;

            return [
                'current' => [
                    'weight_kg' => $currentWeight,
                    'height_cm' => $latest?->height_cm !== null
                        ? (float) $latest->height_cm
                        : ($child->height_cm !== null ? (float) $child->height_cm : null),
                    'weight_delta_month' => $weightDeltaMonth,
                ],
                'records' => GrowthRecordResource::collection($records)->resolve($request),
            ];
        });

        return response()->json($payload);
    }

    public function store(StoreGrowthRecordRequest $request, Child $child): JsonResponse
    {
        Gate::authorize('update', $child);

        $data = $request->validated();

        $record = $child->growthRecords()->create($data);

        $updates = [];
        if (isset($data['weight_kg'])) {
            $updates['weight_kg'] = $data['weight_kg'];
        }
        if (isset($data['height_cm'])) {
            $updates['height_cm'] = $data['height_cm'];
        }
        if ($updates !== []) {
            $child->forceFill($updates)->save();
        }

        AppCache::invalidateChild($child->id);

        return (new GrowthRecordResource($record))
            ->response()
            ->setStatusCode(201);
    }
}
