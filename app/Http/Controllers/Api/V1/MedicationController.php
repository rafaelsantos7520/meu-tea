<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Health\StoreMedicationRequest;
use App\Http\Requests\Api\V1\Health\ToggleDoseRequest;
use App\Http\Requests\Api\V1\Health\UpdateMedicationRequest;
use App\Http\Resources\Api\V1\MedicationResource;
use App\Models\Child;
use App\Models\Medication;
use App\Services\AppCache;
use App\Services\MedicationSummaryService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MedicationController extends Controller
{
    public function index(
        Request $request,
        Child $child,
        MedicationSummaryService $summaryService
    ): JsonResponse {
        Gate::authorize('view', $child);

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = isset($validated['date'])
            ? CarbonImmutable::parse($validated['date'])
            : CarbonImmutable::today();

        $dateStr = $date->toDateString();

        $payload = AppCache::rememberChild($child->id, "medications:{$dateStr}", function () use ($request, $child, $date, $dateStr, $summaryService): array {
            $result = $summaryService->forDate($child, $date);

            return [
                'date' => $dateStr,
                'summary' => $result['summary'],
                'medications' => MedicationResource::collection($result['medications'])->resolve($request),
            ];
        });

        return response()->json($payload);
    }

    public function store(StoreMedicationRequest $request, Child $child): JsonResponse
    {
        Gate::authorize('update', $child);

        $medication = $child->medications()->create($request->validated());
        AppCache::invalidateChild($child->id);

        return (new MedicationResource($medication))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateMedicationRequest $request, Medication $medication): MedicationResource
    {
        Gate::authorize('update', $medication);

        $medication->update($request->validated());
        AppCache::invalidateChild($medication->child_id);

        return new MedicationResource($medication);
    }

    public function destroy(Medication $medication): JsonResponse
    {
        Gate::authorize('delete', $medication);

        $childId = $medication->child_id;
        $medication->delete();
        AppCache::invalidateChild($childId);

        return response()->json([
            'message' => 'Medicação removida com sucesso.',
        ]);
    }

    public function toggleDose(
        ToggleDoseRequest $request,
        Medication $medication,
        MedicationSummaryService $summaryService
    ): JsonResponse {
        Gate::authorize('update', $medication);

        $date = $request->validated('date')
            ? CarbonImmutable::parse($request->validated('date'))
            : CarbonImmutable::today();

        $dateString = $date->toDateString();

        $existing = $medication->doses()
            ->whereDate('dose_date', $dateString)
            ->first();

        if ($existing) {
            $existing->delete();
            $taken = false;
        } else {
            $medication->doses()->create([
                'dose_date' => $dateString,
                'taken_at' => now(),
            ]);
            $taken = true;
        }

        $result = $summaryService->forDate($medication->child, $date);
        AppCache::invalidateChild($medication->child_id);

        return response()->json([
            'medication_id' => $medication->id,
            'dose_date' => $dateString,
            'taken' => $taken,
            'summary' => $result['summary'],
        ]);
    }
}
