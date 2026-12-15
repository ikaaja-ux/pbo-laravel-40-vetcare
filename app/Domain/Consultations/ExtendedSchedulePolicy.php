<?php

namespace App\Domain\Consultations;

use App\Models\Consultation;
use Carbon\CarbonInterface;

final class ExtendedSchedulePolicy extends AbstractSchedulePolicy
{
    public function __construct()
    {
        parent::__construct(60);
    }

    public function hasConflict(
        int $veterinarianId,
        CarbonInterface $requestedAt,
        ?int $ignoredConsultationId = null
    ): bool {
        $buffer = $this->minimumGapMinutes() - 1;

        return Consultation::query()
            ->where('veterinarian_id', $veterinarianId)
            ->where('status', '!=', 'cancelada')
            ->when(
                $ignoredConsultationId,
                fn ($query) => $query->where('id', '!=', $ignoredConsultationId)
            )
            ->whereBetween('date_time', [
                $requestedAt->copy()->subMinutes($buffer),
                $requestedAt->copy()->addMinutes($buffer),
            ])
            ->exists();
    }
}