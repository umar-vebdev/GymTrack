<?php

declare(strict_types=1);

namespace App\Modules\Workouts\Presentation;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ClientWorkoutCalendarController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $monthParam = $request->query('month');
        $fromParam = $request->query('from_date');
        $toParam = $request->query('to_date');
        $now = CarbonImmutable::now('UTC');

        if (
            is_string($fromParam) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromParam) === 1
            && is_string($toParam) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $toParam) === 1
        ) {
            $monthStart = CarbonImmutable::createFromFormat('Y-m-d', $fromParam, 'UTC')->startOfDay();
            $monthEnd = CarbonImmutable::createFromFormat('Y-m-d', $toParam, 'UTC')->endOfDay();
            if ($monthStart->greaterThan($monthEnd)) {
                [$monthStart, $monthEnd] = [$monthEnd->startOfDay(), $monthStart->endOfDay()];
            }
        } else {
            $monthStart = is_string($monthParam) && preg_match('/^\d{4}-\d{2}$/', $monthParam) === 1
                ? CarbonImmutable::createFromFormat('Y-m', $monthParam, 'UTC')->startOfMonth()
                : $now->startOfMonth();
            $monthEnd = $monthStart->endOfMonth();
        }

        $sessions = DB::table('workouts_sessions')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereBetween('started_at', [$monthStart->toDateTimeString(), $monthEnd->toDateTimeString()])
            ->orderByDesc('started_at')
            ->get();

        $sessionIds = $sessions->pluck('id')->all();
        $setsBySession = $sessionIds !== []
            ? DB::table('workouts_sets')
                ->whereIn('session_id', $sessionIds)
                ->selectRaw('session_id, COUNT(*) as sets_count, COALESCE(SUM(weight_grams * reps), 0) as volume_grams')
                ->groupBy('session_id')
                ->get()
                ->keyBy('session_id')
            : collect();

        $clientIds = DB::table('clients')
            ->where('user_id', $user->id)
            ->pluck('id')
            ->all();

        $visitsByDate = $clientIds !== []
            ? DB::table('visits_visits')
                ->whereIn('client_id', $clientIds)
                ->where('status', 'completed')
                ->whereBetween('visit_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                ->selectRaw('visit_date, COUNT(*) as visits_count')
                ->groupBy('visit_date')
                ->pluck('visits_count', 'visit_date')
                ->all()
            : [];

        $daysMap = [];
        $sessionItems = [];

        foreach ($sessions as $s) {
            $dateKey = substr((string) $s->started_at, 0, 10);
            $stats = $setsBySession->get($s->id);
            $setsCount = $stats !== null ? (int) $stats->sets_count : 0;
            $volumeGrams = $stats !== null ? (int) $stats->volume_grams : 0;

            if (!isset($daysMap[$dateKey])) {
                $daysMap[$dateKey] = [
                    'date' => $dateKey,
                    'sessions_count' => 0,
                    'total_sets' => 0,
                    'visits_count' => (int) ($visitsByDate[$dateKey] ?? 0),
                ];
            }
            $daysMap[$dateKey]['sessions_count']++;
            $daysMap[$dateKey]['total_sets'] += $setsCount;

            $sessionItems[] = [
                'id' => (int) $s->id,
                'public_id' => (string) $s->public_id,
                'plan_id' => $s->plan_id !== null ? (int) $s->plan_id : null,
                'title' => (string) $s->title,
                'date' => $dateKey,
                'sets_count' => $setsCount,
                'volume_grams' => $volumeGrams,
            ];
        }

        foreach ($visitsByDate as $visitDate => $count) {
            $dateKey = (string) $visitDate;
            if (!isset($daysMap[$dateKey])) {
                $daysMap[$dateKey] = [
                    'date' => $dateKey,
                    'sessions_count' => 0,
                    'total_sets' => 0,
                    'visits_count' => (int) $count,
                ];
            }
        }

        ksort($daysMap);

        return response()->json([
            'data' => [
                'month' => $monthStart->format('Y-m'),
                'completed_days_count' => count($daysMap),
                'days' => array_values($daysMap),
                'sessions' => $sessionItems,
            ],
        ]);
    }
}

