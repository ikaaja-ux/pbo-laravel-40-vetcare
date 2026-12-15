<?php

namespace App\Services;

use App\Models\Consultation;
use App\Domain\Consultations\ScheduleConflictPolicy;
use App\Domain\Consultations\ScheduleConflictException;
use Carbon\Carbon;
use Exception;

class ConsultationService
{
    public function __construct(
        private ScheduleConflictPolicy $schedulePolicy
    ) {
    }

    public function __destruct()
{
    // Destructor dipanggil saat objek tidak lagi digunakan.
}

    public function create(array $data): Consultation
    {
        try {
            if ($this->schedulePolicy->hasConflict(
                (int) $data['veterinarian_id'],
                Carbon::parse($data['date_time'])
            )) {
                throw new ScheduleConflictException(
                    'Dokter hewan sudah memiliki jadwal pemeriksaan pada waktu tersebut.'
                );
            }

            return Consultation::create($data);
        } catch (ScheduleConflictException $exception) {
            throw $exception;
        } catch (Exception $exception) {
            throw new Exception(
                'Gagal menyimpan data pemeriksaan.',
                0,
                $exception
            );
        }
    }

    public function update(Consultation $consultation, array $data): bool
    {
        try {
            if ($this->schedulePolicy->hasConflict(
                (int) $data['veterinarian_id'],
                Carbon::parse($data['date_time']),
                $consultation->id
            )) {
                throw new ScheduleConflictException(
                    'Dokter hewan sudah memiliki jadwal pemeriksaan pada waktu tersebut.'
                );
            }

            return $consultation->update($data);
        } catch (ScheduleConflictException $exception) {
            throw $exception;
        } catch (Exception $exception) {
            throw new Exception(
                'Gagal memperbarui data pemeriksaan.',
                0,
                $exception
            );
        }
    }
}