<?php

declare(strict_types=1);

namespace App\Modules\Workouts\Application;

use App\Modules\Workouts\Domain\PlanLevel;

final readonly class UpdateClientPlanCommand
{
    /**
     * @param  list<PlanItemInput>  $items
     * @param  list<string>|null  $scheduleDays
     */
    public function __construct(
        public int $userId,
        public int $planId,
        public string $title,
        public ?string $description,
        public PlanLevel $level,
        public array $items,
        public ?array $scheduleDays = null,
        public ?bool $isPrimary = null,
    ) {}
}
