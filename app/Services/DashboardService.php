<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Child;
use App\Models\User;
use Carbon\CarbonImmutable;

class DashboardService
{
    public function __construct(
        private readonly AppointmentScheduleService $scheduleService,
        private readonly MedicationSummaryService $medicationSummaryService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function build(User $user, Child $child, ?CarbonImmutable $date = null): array
    {
        $targetDate = ($date ?? CarbonImmutable::today())->startOfDay();

        $schedule = $this->scheduleService->forRange($child, $targetDate, $targetDate);
        $medicationData = $this->medicationSummaryService->forDate($child, $targetDate);

        $latestGrowth = $child->growthRecords()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();

        $previousMonthGrowth = $child->growthRecords()
            ->whereDate('recorded_at', '<', $targetDate->startOfMonth()->toDateString())
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();

        $currentWeight = $latestGrowth?->weight_kg !== null
            ? (float) $latestGrowth->weight_kg
            : ($child->weight_kg !== null ? (float) $child->weight_kg : null);

        $weightDeltaMonth = ($currentWeight !== null && $previousMonthGrowth?->weight_kg !== null)
            ? round($currentWeight - (float) $previousMonthGrowth->weight_kg, 2)
            : null;

        $bookmarkedIds = $user->bookmarkedArticles()->pluck('articles.id')->all();

        $featuredArticles = Article::query()
            ->where('is_featured', true)
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get()
            ->each(function (Article $article) use ($bookmarkedIds): void {
                $article->setAttribute('is_bookmarked', in_array($article->id, $bookmarkedIds, true));
            });

        return [
            'date' => $targetDate->toDateString(),
            'child' => $child,
            'appointments' => $schedule['occurrences'],
            'medications_summary' => $medicationData['summary'],
            'growth_summary' => [
                'weight_kg' => $currentWeight,
                'height_cm' => $latestGrowth?->height_cm !== null
                    ? (float) $latestGrowth->height_cm
                    : ($child->height_cm !== null ? (float) $child->height_cm : null),
                'weight_delta_month' => $weightDeltaMonth,
                'medical_records_count' => $child->medicalRecords()->count(),
            ],
            'featured_articles' => $featuredArticles,
            'unread_notifications_count' => $user->appNotifications()->whereNull('read_at')->count(),
        ];
    }
}
