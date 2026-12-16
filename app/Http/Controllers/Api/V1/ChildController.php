<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Child\StoreChildRequest;
use App\Http\Requests\Api\V1\Child\UpdateAllergiesRequest;
use App\Http\Requests\Api\V1\Child\UpdateChildRequest;
use App\Http\Requests\Api\V1\Child\UploadChildPhotoRequest;
use App\Http\Resources\Api\V1\ChildResource;
use App\Models\Child;
use App\Services\AppCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ChildController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $children = $request->user()
            ->children()
            ->orderBy('id')
            ->get();

        return ChildResource::collection($children);
    }

    public function store(StoreChildRequest $request): JsonResponse
    {
        $data = $request->validated();

        /** @var Child $child */
        $child = $request->user()->children()->create($data);

        if (isset($data['weight_kg']) || isset($data['height_cm'])) {
            $child->growthRecords()->create([
                'recorded_at' => now()->toDateString(),
                'weight_kg' => $data['weight_kg'] ?? null,
                'height_cm' => $data['height_cm'] ?? null,
                'notes' => 'Registro inicial do perfil',
            ]);
        }

        return (new ChildResource($child))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Child $child): ChildResource
    {
        Gate::authorize('view', $child);

        return new ChildResource($child);
    }

    public function update(UpdateChildRequest $request, Child $child): ChildResource
    {
        Gate::authorize('update', $child);

        $data = $request->validated();
        $oldWeight = $child->weight_kg;
        $oldHeight = $child->height_cm;

        $child->fill($data);
        $child->save();

        $weightChanged = array_key_exists('weight_kg', $data) && (float) $data['weight_kg'] !== (float) $oldWeight;
        $heightChanged = array_key_exists('height_cm', $data) && (float) $data['height_cm'] !== (float) $oldHeight;

        if (($weightChanged || $heightChanged) && ($child->weight_kg !== null || $child->height_cm !== null)) {
            $child->growthRecords()->create([
                'recorded_at' => now()->toDateString(),
                'weight_kg' => $child->weight_kg,
                'height_cm' => $child->height_cm,
                'notes' => 'Atualização do perfil',
            ]);
        }

        AppCache::invalidateChild($child->id);

        return new ChildResource($child);
    }

    public function destroy(Child $child): JsonResponse
    {
        Gate::authorize('delete', $child);

        if ($child->photo_path) {
            Storage::disk('public')->delete($child->photo_path);
        }

        $childId = $child->id;
        $child->delete();
        AppCache::invalidateChild($childId);

        return response()->json([
            'message' => 'Perfil da criança removido com sucesso.',
        ]);
    }

    public function uploadPhoto(UploadChildPhotoRequest $request, Child $child): ChildResource
    {
        Gate::authorize('update', $child);

        if ($child->photo_path) {
            Storage::disk('public')->delete($child->photo_path);
        }

        $path = $request->file('photo')->store("children/{$child->id}", 'public');
        $child->forceFill(['photo_path' => $path])->save();
        AppCache::invalidateChild($child->id);

        return new ChildResource($child);
    }

    public function updateAllergies(UpdateAllergiesRequest $request, Child $child): ChildResource
    {
        Gate::authorize('update', $child);

        $child->forceFill([
            'allergies' => array_values($request->validated('allergies')),
        ])->save();
        AppCache::invalidateChild($child->id);

        return new ChildResource($child);
    }
}
