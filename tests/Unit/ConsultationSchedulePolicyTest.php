<?php

namespace Tests\Unit;

use App\Domain\Consultations\AbstractSchedulePolicy;
use App\Domain\Consultations\ConsultationSchedulePolicy;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Tests\TestCase;

class ConsultationSchedulePolicyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('veterinarian_id');
            $table->string('status');
            $table->dateTime('date_time');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('consultations');

        parent::tearDown();
    }

    public function test_it_enforces_the_minimum_interval_between_consultations(): void
    {
        DB::table('consultations')->insert([
            'veterinarian_id' => 7,
            'status' => 'agendada',
            'date_time' => '2026-12-12 09:00:00',
        ]);
        $policy = AbstractSchedulePolicy::standard();

        $this->assertTrue($policy->hasConflict(7, Carbon::parse('2026-12-12 09:29:00')));
        $this->assertFalse($policy->hasConflict(7, Carbon::parse('2026-12-12 09:30:00')));
        $this->assertFalse($policy->hasConflict(8, Carbon::parse('2026-12-12 09:15:00')));
    }

    public function test_cancelled_and_current_consultations_do_not_conflict(): void
    {
        DB::table('consultations')->insert([
            'veterinarian_id' => 7,
            'status' => 'cancelada',
            'date_time' => '2026-12-12 09:00:00',
        ]);
        $activeId = DB::table('consultations')->insertGetId([
            'veterinarian_id' => 7,
            'status' => 'agendada',
            'date_time' => '2026-12-12 10:00:00',
        ]);
        $policy = new ConsultationSchedulePolicy(30);

        $this->assertFalse($policy->hasConflict(7, Carbon::parse('2026-12-12 09:10:00')));
        $this->assertFalse($policy->hasConflict(7, Carbon::parse('2026-12-12 10:10:00'), $activeId));
    }

    public function test_it_rejects_a_non_positive_schedule_interval(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ConsultationSchedulePolicy(0);
    }
}
