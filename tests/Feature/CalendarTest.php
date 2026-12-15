<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Plan;
use App\Models\User;
use App\Services\MembershipService;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    // UTC midnight arithmetic is a second calendar, independent of the app's local Carbon clock.
    private function plus(string $date, int $days): string
    {
        return (new DateTimeImmutable($date, new DateTimeZone('UTC')))
            ->modify("+$days days")->format('Y-m-d');
    }

    public function test_a_freeze_never_mints_or_loses_prepaid_days(): void
    {
        $service = app(MembershipService::class);
        $user = User::factory()->create();
        $number = 0;
        $starts = ['2024-02-27', '2026-03-26', '2026-10-22', '2026-12-30'];
        foreach ([7, 30, 90] as $length) {
            $plan = Plan::create(['name' => "test-$length", 'days' => $length, 'fee' => 12345]);
            foreach ($starts as $start) {
                foreach ([1, 10, 90] as $duration) {
                    foreach (array_unique([0, intdiv($duration, 2), $duration]) as $used) {
                        $this->travelTo(Carbon::parse("$start 10:15:00"));
                        $member = Member::create(['name' => 'Test member', 'phone' => sprintf('059%07d', ++$number)]);
                        $s = $service->open($member, $plan);
                        $service->pay($s, 1, 'settle', 12345, 'cash', $user);
                        $service->pay($s, 2, 'renew', 12345, 'transfer', $user);
                        $this->travelTo(Carbon::parse($this->plus($start, 1).' 09:00'));
                        $service->freeze($s, 3, $duration, $user);
                        $this->travelTo(Carbon::parse($this->plus($start, 1 + $used).' 09:00'));
                        if ($used < $duration) {
                            $service->resume($s, 4);
                        }
                        $s->refresh();
                        [$current,$next] = $s->cycles()->oldest('id')->get();
                        $case = "start=$start length=$length duration=$duration used=$used";
                        $this->assertSame([
                            'active', 0, $this->plus($start, $length + $used),
                            $this->plus($start, $length + $used), $this->plus($start, 2 * $length + $used),
                            $this->plus($start, 2 * $length + $used), 24690,
                        ], [
                            $s->state(), $s->balance, $current->ends_on->toDateString(),
                            $next->starts_on->toDateString(), $next->ends_on->toDateString(),
                            $s->ends_on->toDateString(), $s->payments()->sum('amount'),
                        ], $case);
                    }
                }
            }
        }
        $this->assertSame(96, $number);
    }
}
