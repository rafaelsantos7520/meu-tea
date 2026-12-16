<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\DiaryCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Health\StoreDiaryEntryRequest;
use App\Http\Requests\Api\V1\Health\UpdateDiaryEntryRequest;
use App\Http\Resources\Api\V1\DiaryEntryResource;
use App\Models\Child;
use App\Models\DiaryEntry;
use App\Services\AppCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DiaryEntryController extends Controller
{
    public function index(Request $request, Child $child): JsonResponse
    {
        Gate::authorize('view', $child);

        $validated = $request->validate([
            'category' => ['nullable', Rule::enum(DiaryCategory::class)],
        ]);

        $cat = $validated['category'] ?? 'all';

        $payload = AppCache::rememberChild($child->id, "diary:{$cat}", function () use ($request, $child, $cat): array {
            $entries = $child->diaryEntries()
                ->when($cat !== 'all', fn ($query) => $query->where('category', $cat))
                ->orderByDesc('entry_date')
                ->orderByDesc('id')
                ->get();

            return ['data' => DiaryEntryResource::collection($entries)->resolve($request)];
        });

        return response()->json($payload);
    }

    public function store(StoreDiaryEntryRequest $request, Child $child): JsonResponse
    {
        Gate::authorize('update', $child);

        $entry = $child->diaryEntries()->create($request->validated());
        AppCache::invalidateChild($child->id);

        return (new DiaryEntryResource($entry))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateDiaryEntryRequest $request, DiaryEntry $diaryEntry): DiaryEntryResource
    {
        Gate::authorize('update', $diaryEntry);

        $diaryEntry->update($request->validated());
        AppCache::invalidateChild($diaryEntry->child_id);

        return new DiaryEntryResource($diaryEntry);
    }

    public function destroy(DiaryEntry $diaryEntry): JsonResponse
    {
        Gate::authorize('delete', $diaryEntry);

        $childId = $diaryEntry->child_id;
        $diaryEntry->delete();
        AppCache::invalidateChild($childId);

        return response()->json([
            'message' => 'Registro do diário removido com sucesso.',
        ]);
    }
}
