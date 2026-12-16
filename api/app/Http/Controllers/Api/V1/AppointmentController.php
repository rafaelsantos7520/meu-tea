<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Appointment\ListAppointmentsRequest;
use App\Http\Requests\Api\V1\Appointment\StoreAppointmentRequest;
use App\Http\Requests\Api\V1\Appointment\UpdateAppointmentRequest;
use App\Http\Resources\Api\V1\AppointmentResource;
use App\Models\Appointment;
use App\Models\Child;
use App\Services\AppCache;
use App\Services\AppointmentScheduleService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class AppointmentController extends Controller
{
    public function index(
        ListAppointmentsRequest $request,
        Child $child,
        AppointmentScheduleService $scheduleService
    ): JsonResponse {
        Gate::authorize('view', $child);

        $data = $request->validated();

        $start = isset($data['start'])
            ? CarbonImmutable::parse($data['start'])
            : CarbonImmutable::today()->startOfWeek(Carbon::SUNDAY);

        $end = isset($data['end'])
            ? CarbonImmutable::parse($data['end'])
            : $start->addDays(6);

        $startStr = $start->toDateString();
        $endStr = $end->toDateString();

        $payload = AppCache::rememberChild($child->id, "appointments:{$startStr}:{$endStr}", function () use ($child, $start, $end, $scheduleService, $startStr, $endStr): array {
            $schedule = $scheduleService->forRange($child, $start, $end);

            return [
                'start' => $startStr,
                'end' => $endStr,
                'occurrences' => $schedule['occurrences'],
                'days_with_appointments' => $schedule['days_with_appointments'],
            ];
        });

        return response()->json($payload);
    }

    public function store(StoreAppointmentRequest $request, Child $child): JsonResponse
    {
        Gate::authorize('update', $child);

        $appointment = $child->appointments()->create($request->validated());
        AppCache::invalidateChild($child->id);

        return (new AppointmentResource($appointment))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): AppointmentResource
    {
        Gate::authorize('update', $appointment);

        $appointment->update($request->validated());
        AppCache::invalidateChild($appointment->child_id);

        return new AppointmentResource($appointment);
    }

    public function destroy(Appointment $appointment): JsonResponse
    {
        Gate::authorize('delete', $appointment);

        $childId = $appointment->child_id;
        $appointment->delete();
        AppCache::invalidateChild($childId);

        return response()->json([
            'message' => 'Compromisso removido com sucesso.',
        ]);
    }
}
