<?php

namespace App\Domain\Consultations;

use Carbon\CarbonInterface;
use InvalidArgumentException;

abstract class AbstractSchedulePolicy implements ScheduleConflictPolicy
{
    private int $minimumGapMinutes;

    public function __construct(int $minimumGapMinutes)
    {
        if ($minimumGapMinutes < 1) {
            throw new InvalidArgumentException('Jarak antar pemeriksaan harus lebih dari 0 menit.');
        }

        $this->minimumGapMinutes = $minimumGapMinutes;
    }

    public static function standard(): ConsultationSchedulePolicy
    {
        return new ConsultationSchedulePolicy(30);
    }

    protected function minimumGapMinutes(): int
    {
        return $this->minimumGapMinutes;
    }

    abstract public function hasConflict(
        int $veterinarianId,
        CarbonInterface $requestedAt,
        ?int $ignoredConsultationId = null
    ): bool;
}
