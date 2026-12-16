<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Health\StoreMedicalRecordRequest;
use App\Http\Resources\Api\V1\MedicalRecordResource;
use App\Models\Child;
use App\Models\MedicalRecord;
use App\Services\AppCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MedicalRecordController extends Controller
{
    public function index(Request $request, Child $child): JsonResponse
    {
        Gate::authorize('view', $child);

        $type = $request->filled('type') ? $request->string('type')->toString() : 'all';

        $payload = AppCache::rememberChild($child->id, "medical-records:{$type}", function () use ($request, $child, $type): array {
            $records = $child->medicalRecords()
                ->when($type !== 'all', fn ($query) => $query->where('type', $type))
                ->orderByDesc('record_date')
                ->orderByDesc('id')
                ->get();

            return ['data' => MedicalRecordResource::collection($records)->resolve($request)];
        });

        return response()->json($payload);
    }

    public function store(StoreMedicalRecordRequest $request, Child $child): JsonResponse
    {
        Gate::authorize('update', $child);

        $data = $request->validated();
        $fileData = [];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store("child_{$child->id}", 'medical_records');

            $fileData = [
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ];
        }

        $record = $child->medicalRecords()->create([
            'type' => $data['type'],
            'title' => $data['title'],
            'record_date' => $data['record_date'],
            'location' => $data['location'] ?? null,
            'notes' => $data['notes'] ?? null,
            ...$fileData,
        ]);

        AppCache::invalidateChild($child->id);

        return (new MedicalRecordResource($record))
            ->response()
            ->setStatusCode(201);
    }

    public function downloadFile(MedicalRecord $medicalRecord): StreamedResponse|JsonResponse
    {
        Gate::authorize('view', $medicalRecord);

        if (! $medicalRecord->file_path || ! Storage::disk('medical_records')->exists($medicalRecord->file_path)) {
            return response()->json([
                'message' => 'Arquivo não encontrado.',
            ], 404);
        }

        return Storage::disk('medical_records')->download(
            $medicalRecord->file_path,
            $medicalRecord->file_name ?? 'documento'
        );
    }

    public function destroy(MedicalRecord $medicalRecord): JsonResponse
    {
        Gate::authorize('delete', $medicalRecord);

        if ($medicalRecord->file_path) {
            Storage::disk('medical_records')->delete($medicalRecord->file_path);
        }

        $childId = $medicalRecord->child_id;
        $medicalRecord->delete();
        AppCache::invalidateChild($childId);

        return response()->json([
            'message' => 'Registro médico removido com sucesso.',
        ]);
    }
}
