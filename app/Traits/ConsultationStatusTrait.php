<?php

namespace App\Traits;

trait ConsultationStatusTrait
{
    public function isCompleted(): bool
    {
        return $this->status === 'concluida';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelada';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'em_andamento';
    }
}