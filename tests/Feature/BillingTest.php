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
use RuntimeException;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    protected Subscription $sub;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-15 09:00:00'));
        $this->actingAs($this->user = User::factory()->create());
        $member = Member::create(['name' => 'سلمى سالم', 'phone' => '0590000001']);
        $plan = Plan::create(['name' => 'ثابت', 'fee' => 18000, 'days' => 30]);
        $this->sub = app(MembershipService::class)->open($member, $plan);
    }

    private function payment(string $amount, string $purpose = 'settle', ?int $version = null)
    {
        return $this->post(route('payments.store', $this->sub), ['amount' => $amount, 'method' => 'cash', 'purpose' => $purpose, 'version' => $version ?? $this->sub->refresh()->version]);
    }

    private function snapshot(): array
    {
        $s = $this->sub->refresh();

        return [$s->balance, $s->ends_on->toDateString(), $s->version, $s->cycles()->count(), Payment::count()];
    }

    public function test_debt_blocks_renewal_until_a_separate_full_payment(): void
    {
        $this->payment('120')->assertSessionHasNoErrors();
        $this->assertSame([6000, '2027-01-14', 2, 1, 1], $this->snapshot());
        $this->payment('180', 'renew')->assertSessionHasErrors('amount');
        $this->assertSame([6000, '2027-01-14', 2, 1, 1], $this->snapshot());
        $this->payment('60')->assertSessionHasNoErrors();
        $this->assertSame([0, '2027-01-14', 3, 1, 2], $this->snapshot());
        $this->payment('180', 'renew')->assertSessionHasNoErrors();
        $this->assertSame([0, '2027-02-13', 4, 2, 3], $this->snapshot());
        $this->assertEquals(36000, Payment::sum('amount'));
    }

    public function test_receipt_failure_rolls_back_cycle_and_version(): void
    {
        $this->payment('180');
        $before = $this->snapshot();
        Payment::creating(function () {
            throw new RuntimeException('receipt failure');
        });
        try {
            app(MembershipService::class)->pay($this->sub, 2, 'renew', 18000, 'cash', $this->user);
            $this->fail('Payment was not interrupted');
        } catch (RuntimeException $e) {
            $this->assertSame('receipt failure', $e->getMessage());
        }
        $this->assertSame($before, $this->snapshot());
    }

    public function test_invalid_and_excess_amounts_leave_no_trace(): void
    {
        $before = $this->snapshot();
        foreach (['0', '-1', '1.001', '181', '1e2', '12,50', ''] as $value) {
            $this->payment($value)->assertSessionHasErrors('amount');
            $this->assertSame($before, $this->snapshot());
        }
        $this->payment('179.99');
        $this->assertSame(1, $this->snapshot()[0]);
        $this->payment('0.01');
        $this->assertSame(0, $this->snapshot()[0]);
    }

    public function test_fee_and_actor_cannot_be_overridden(): void
    {
        $this->payment('180');
        $before = $this->snapshot();
        foreach (['179.99', '180.01'] as $amount) {
            $this->payment($amount, 'renew')->assertSessionHasErrors('amount');
            $this->assertSame($before, $this->snapshot());
        }
        $this->post(route('payments.store', $this->sub), ['version' => 2, 'purpose' => 'renew', 'amount' => '180', 'method' => 'transfer', 'user_id' => 999, 'ends_on' => '2099-11-11', 'balance' => 200])->assertRedirect('/payments/2');
        $this->assertSame([0, '2027-02-13', 3, 2, 2], $this->snapshot());
        $this->assertDatabaseHas('payments', ['id' => 2, 'user_id' => $this->user->id, 'method' => 'transfer']);
        $this->get('/payments/2')->assertOk()->assertSee('13/02/2027');
    }

    public function test_replay_cannot_charge_twice(): void
    {
        $this->payment('180');
        $this->payment('180', 'renew', 2);
        $before = $this->snapshot();
        $this->payment('180', 'renew', 2)->assertSessionHasErrors('version');
        $this->assertSame($before, $this->snapshot());
    }

    private function pause(int $days)
    {
        return $this->post(route('subscriptions.freeze', $this->sub), ['days' => $days, 'version' => $this->sub->refresh()->version]);
    }

    private function resume()
    {
        return $this->post(route('subscriptions.resume', $this->sub), ['version' => $this->sub->refresh()->version]);
    }

    public function test_frozen_debt_can_be_paid_but_renewal_and_double_freeze_fail(): void
    {
        $this->pause(7)->assertSessionHasNoErrors();
        $this->assertSame('frozen', $this->sub->refresh()->state());
        $this->payment('180')->assertSessionHasNoErrors();
        $before = $this->snapshot();
        $this->payment('180', 'renew')->assertSessionHasErrors('amount');
        $this->pause(2)->assertSessionHasErrors('days');
        $this->assertSame($before, $this->snapshot());
        $this->assertDatabaseCount('freezes', 1);
    }

    public function test_auto_resume_at_midnight_and_no_extra_extension(): void
    {
        $this->pause(7);
        $this->travelTo(Carbon::parse('2026-12-21 23:59:59'));
        $this->assertSame('frozen', $this->sub->refresh()->state());
        $this->travelTo(Carbon::parse('2026-12-22 00:00:00'));
        $this->assertSame('active', $this->sub->state());
        $this->assertSame(1, Subscription::stateIs('active')->count());
        $this->resume()->assertSessionHasErrors('days');
        $this->assertSame([18000, '2027-01-21', 2, 1, 0], $this->snapshot());
    }

    public function test_prepaid_boundaries_survive_early_resume(): void
    {
        $this->payment('180');
        $this->payment('180', 'renew');
        $this->pause(10);
        $this->travel(3)->days();
        $this->resume()->assertSessionHasNoErrors();
        $this->assertSame([0, '2027-02-16', 5, 2, 2], $this->snapshot());
        [$first,$next] = $this->sub->cycles()->orderBy('id')->get();
        $this->assertTrue($first->ends_on->eq($next->starts_on));
        $this->assertSame('2027-01-17', $next->starts_on->toDateString());
        $this->assertSame('2027-02-13', Payment::find(2)->coverage_until->toDateString());
    }

    public function test_invalid_freeze_or_resume_does_not_change_active_contract(): void
    {
        $this->pause(0)->assertSessionHasErrors('days');
        $this->pause(91)->assertSessionHasErrors('days');
        $this->resume()->assertSessionHasErrors('days');
        $this->assertSame([18000, '2027-01-14', 1, 1, 0], $this->snapshot());
    }

    public function test_expired_contract_restarts_from_payment_day(): void
    {
        $this->payment('180');
        $this->travelTo(Carbon::parse('2027-01-14 00:00:00'));
        $this->assertSame('expired', $this->sub->refresh()->state());
        $this->assertSame(1, Subscription::stateIs('expired')->count());
        $this->pause(4)->assertSessionHasErrors('days');
        $this->travel(5)->days();
        $this->payment('180', 'renew')->assertSessionHasNoErrors();
        $this->assertSame([0, '2027-02-18', 3, 2, 2], $this->snapshot());
    }

    public function test_last_day_never_disappears_when_resumed_immediately(): void
    {
        $this->travelTo(Carbon::parse('2027-01-13 20:00:00'));
        $this->pause(90);
        $this->resume();
        $this->assertSame([18000, '2027-01-14', 3, 1, 0], $this->snapshot());
    }

    public function test_a_receipt_keeps_the_name_at_collection_time(): void
    {
        $this->payment('100');
        $this->sub->member->update(['name' => 'سلمى محمود']);
        $this->get('/payments/1')->assertOk()->assertSee('سلمى سالم')->assertDontSee('سلمى محمود');
    }
}
