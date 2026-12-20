<?php

declare(strict_types=1);

namespace App\Modules\Workouts\Presentation;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Workouts\Application\CompleteWorkoutSession;
use App\Modules\Workouts\Application\CompleteWorkoutSessionCommand;
use App\Modules\Workouts\Application\LogWorkoutSet;
use App\Modules\Workouts\Application\LogWorkoutSetCommand;
use App\Modules\Workouts\Application\StartWorkoutSession;
use App\Modules\Workouts\Application\StartWorkoutSessionCommand;
use App\Modules\Workouts\Domain\Exceptions\WorkoutResourceNotFound;
use App\Modules\Workouts\Presentation\Resources\WorkoutSessionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ClientWorkoutQuickLogController extends Controller
{
    public function __construct(
        private readonly StartWorkoutSession $startSession,
        private readonly LogWorkoutSet $logSet,
        private readonly CompleteWorkoutSession $completeSession,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{
         *   plan_id?: int|null,
         *   title?: string|null,
         *   notes?: string|null,
         *   entries: list<array{exercise_id: int, sets: int, reps: int, weight_grams?: int|null}>
         * } $data
         */
        $data = $request->validate([
            'plan_id' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'title' => ['sometimes', 'nullable', 'string', 'max:100'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'entries' => ['required', 'array', 'min:1', 'max:50'],
            'entries.*.exercise_id' => ['required', 'integer', 'min:1'],
            'entries.*.sets' => ['required', 'integer', 'min:1', 'max:20'],
            'entries.*.reps' => ['required', 'integer', 'min:1', 'max:500'],
            'entries.*.weight_grams' => ['sometimes', 'nullable', 'integer', 'min:0'],
        ]);

        $idempotencyKey = $request->header('Idempotency-Key');

        try {
            $view = DB::transaction(function () use ($user, $data, $idempotencyKey) {
                $started = $this->startSession->execute(new StartWorkoutSessionCommand(
                    userId: $user->id,
                    planId: isset($data['plan_id']) ? (int) $data['plan_id'] : null,
                    title: $data['title'] ?? null,
                    idempotencyKey: is_string($idempotencyKey) && $idempotencyKey !== '' ? $idempotencyKey : null,
                ));

                $sessionId = $started->session->id();

                foreach ($data['entries'] as $entry) {
                    $setsCount = (int) $entry['sets'];
                    $reps = (int) $entry['reps'];
                    $weightGrams = (int) ($entry['weight_grams'] ?? 0);
                    $exerciseId = (int) $entry['exercise_id'];

                    for ($i = 0; $i < $setsCount; $i++) {
                        $this->logSet->execute(new LogWorkoutSetCommand(
                            userId: $user->id,
                            sessionId: $sessionId,
                            exerciseId: $exerciseId,
                            weightGrams: $weightGrams,
                            reps: $reps,
                            idempotencyKey: null,
                        ));
                    }
                }

                return $this->completeSession->execute(new CompleteWorkoutSessionCommand(
                    userId: $user->id,
                    sessionId: $sessionId,
                    cancel: false,
                    notes: $data['notes'] ?? null,
                ));
            });
        } catch (WorkoutResourceNotFound $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => $e->getMessage()],
            ], 404);
        }

        return response()->json(['data' => WorkoutSessionResource::toArray($view)], 201);
    }
}
