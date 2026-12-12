<?php

namespace App\Domain\Consultations;

use Carbon\CarbonInterface;

interface ScheduleConflictPolicy
{
    public function hasConflict(
        int $veterinarianId,
        CarbonInterface $requestedAt,
        ?int $ignoredConsultationId = null
    ): bool;
}
