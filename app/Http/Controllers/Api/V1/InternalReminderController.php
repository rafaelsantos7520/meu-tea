<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class InternalReminderController extends Controller
{
    public function dispatch(Request $request): JsonResponse
    {
        $configured = (string) config('services.cron.secret');
        $provided = (string) $request->header('X-Cron-Secret', '');

        if ($configured === '' || ! hash_equals($configured, $provided)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        Artisan::call('reminders:dispatch');

        return response()->json([
            'ok' => true,
            'output' => trim(Artisan::output()),
        ]);
    }
}
