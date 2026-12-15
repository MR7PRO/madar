<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BoundaryTest extends TestCase
{
    use RefreshDatabase;

    private Subscription $s;

    private User $user;

    private MembershipService $desk;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-15 10:00'));
        $this->actingAs($this->user = User::factory()->create());
        $this->desk = app(MembershipService::class);
        $this->s = $this->desk->open(Member::create(['name' => 'Demo', 'phone' => '0591230000']), Plan::create(['name' => 'Fixed', 'days' => 30, 'fee' => 18000]));
        $this->desk->pay($this->s, 1, 'settle', 18000, 'cash', $this->user);
    }

    private function snapshot(): array
    {
        $s = $this->s->refresh();

        return [$s->balance, $s->version, $s->ends_on->toDateString(), $s->cycles()->count(), Payment::count(), Payment::sum('amount')];
    }

    public function test_a_vetoed_receipt_cannot_commit_an_unpaid_cycle(): void
    {
        Payment::creating(fn () => false);
        try {
            $this->desk->pay($this->s, 2, 'renew', 18000, 'cash', $this->user);
            $this->fail('The veto was ignored.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('persist', $e->getMessage());
        }
        $this->assertSame([0, 2, '2027-01-14', 1, 1, 18000], $this->snapshot());
    }

    public function test_daily_boundary_during_freeze_preserves_cycle_join(): void
    {
        $this->travelTo(Carbon::parse('2027-01-13 23:59:59'));
        DB::listen(function ($event) {
            if (str_contains($event->sql, 'insert into "freezes"')) {
                $this->travelTo(Carbon::parse('2027-01-14 00:00:00'));
            }
        });
        $this->desk->freeze($this->s, 2, 1, $this->user);
        $this->assertSame('2027-01-14', today()->toDateString());
        $this->assertSame('2027-01-15', $this->s->cycles()->first()->ends_on->toDateString());
        $this->assertSame([0, 3, '2027-01-15', 1, 1, 18000], $this->snapshot());
        $this->assertSame('active', $this->s->state());
    }

    public function test_late_quote_crossing_midnight_requires_fresh_review(): void
    {
        $this->travelTo(Carbon::parse('2027-01-19 23:59:59'));
        $this->get('/payments/1/renewal')->assertSee('18/02/2027');
        $this->travelTo(Carbon::parse('2027-01-20 00:00:00'));
        $data = ['purpose' => 'renew', 'version' => 2, 'amount' => '180', 'method' => 'cash'];
        $this->post('/subscriptions/1/payments', $data)->assertSessionHasErrors('quoted_end');
        $this->assertSame([0, 2, '2027-01-14', 1, 1, 18000], $this->snapshot());
        $this->post('/subscriptions/1/payments', $data + ['quoted_end' => '2027-02-18'])->assertSessionHasErrors('quoted_end');
        $this->assertSame([0, 2, '2027-01-14', 1, 1, 18000], $this->snapshot());
        foreach (['/members/1', '/payments/1/renewal'] as $path) {
            $this->get($path)->assertSee('name="quoted_end" value="2027-02-19"', false);
        }
        $this->post('/subscriptions/1/payments', $data + ['quoted_end' => '2027-02-19'])->assertSessionHasNoErrors();
        $this->assertSame([0, 3, '2027-02-19', 2, 2, 36000], $this->snapshot());
    }

    public function test_two_pauses_across_three_cycles_and_expiry(): void
    {
        foreach ([2, 3] as $v) {
            $this->desk->pay($this->s, $v, 'renew', 18000, 'cash', $this->user);
        }
        $this->desk->freeze($this->s, 4, 10, $this->user);
        $this->travelTo(Carbon::parse('2026-12-18 10:00'));
        $this->desk->resume($this->s, 5);
        $this->travelTo(Carbon::parse('2027-01-17 00:00'));
        $this->desk->freeze($this->s, 6, 2, $this->user);
        $this->travelTo(Carbon::parse('2027-01-19 00:00'));
        $this->assertSame('active', $this->s->refresh()->state());
        $this->assertSame([0, 7, '2027-03-20', 3, 3, 54000], $this->snapshot());
        $this->assertSame(['2026-12-15/2027-01-17', '2027-01-17/2027-02-18', '2027-02-18/2027-03-20'],
            $this->s->cycles()->orderBy('id')->get()->map(fn ($c) => $c->starts_on->toDateString().'/'.$c->ends_on->toDateString())->all());
        $this->travelTo(Carbon::parse('2027-03-20 00:00'));
        $this->assertSame('expired', $this->s->state());
        $this->post('/subscriptions/1/freeze', ['version' => 7, 'days' => 1])->assertSessionHasErrors('days');
        $this->assertSame([0, 7, '2027-03-20', 3, 3, 54000], $this->snapshot());
        $this->assertSame('2027-01-14', Payment::first()->coverage_until->toDateString());
    }

    public function test_open_straddling_midnight_keeps_thirty_days(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 23:59:59'));
        DB::listen(function ($event) {
            if (str_contains($event->sql, 'insert into "subscriptions"')) {
                $this->travelTo(Carbon::parse('2026-12-16 00:00:00'));
            }
        });
        $s = $this->desk->open(Member::create(['name' => 'Later', 'phone' => '0591230002']), $this->s->plan);
        $this->assertSame('2026-12-15', $s->cycles()->first()->starts_on->toDateString());
        $this->assertSame('2027-01-14', $s->ends_on->toDateString());
    }

    public function test_resume_uses_the_same_day_for_credit_and_history(): void
    {
        $this->desk->freeze($this->s, 2, 7, $this->user);
        $this->travelTo(Carbon::parse('2026-12-15 23:59:59'));
        DB::listen(function ($event) {
            if (str_contains($event->sql, 'from "freezes"')) {
                $this->travelTo(Carbon::parse('2026-12-16 00:00:00'));
            }
        });
        $this->desk->resume($this->s, 3);
        $this->assertSame('2026-12-15', $this->s->freezes()->first()->resumed_on->toDateString());
        $this->assertSame([0, 4, '2027-01-14', 1, 1, 18000], $this->snapshot());
    }

    public function test_dashboard_uses_one_day_for_preview_and_totals(): void
    {
        $this->desk->freeze($this->s, 2, 1, $this->user);
        DB::listen(function ($event) {
            if (str_contains($event->sql, 'from "subscriptions"') && str_contains($event->sql, 'limit 3')) {
                $this->travelTo(Carbon::parse('2026-12-16 00:00:00'));
            }
        });
        $this->get('/?queue=frozen')->assertOk()->assertViewHas('preview', fn ($p) => $p->count() === 1)
            ->assertViewHas('counts', fn ($counts) => $counts['frozen'] === 1);
        $this->get('/?queue=frozen')->assertViewHas('counts', fn ($counts) => $counts['frozen'] === 0);
    }

    public function test_directory_does_not_label_a_frozen_result_active_mid_request(): void
    {
        $this->desk->freeze($this->s, 2, 1, $this->user);
        $this->travelTo(Carbon::parse('2026-12-15 23:59:59'));
        DB::listen(function ($event) {
            if (str_contains($event->sql, 'from "members"') && str_contains($event->sql, 'limit 10')) {
                $this->travelTo(Carbon::parse('2026-12-16 00:00:00'));
            }
        });
        $this->get('/subscriptions?status=frozen')->assertOk()->assertSee('chip frozen', false);
        $this->assertSame('2026-12-16', today()->toDateString());
        $this->get('/subscriptions?status=frozen')->assertDontSee('chip frozen', false);
    }
}
