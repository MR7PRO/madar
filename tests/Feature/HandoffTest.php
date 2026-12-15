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
use Tests\TestCase;

class HandoffTest extends TestCase
{
    use RefreshDatabase;

    private Subscription $account;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-15 10:00'));
        $this->actingAs(User::factory()->create());
        $member = Member::create(['name' => 'سارة سالم', 'phone' => '0560000099']);
        $plan = Plan::create(['name' => 'ثابت', 'days' => 30, 'fee' => 18000]);
        $this->account = app(MembershipService::class)->open($member, $plan);
        $this->pay('120')->assertRedirect('/payments/1');
    }

    private function pay(string $amount, string $purpose = 'settle', ?int $version = null)
    {
        return $this->post(route('payments.store', $this->account), [
            'amount' => $amount, 'method' => 'cash', 'purpose' => $purpose,
            'version' => $version ?? $this->account->refresh()->version,
        ]);
    }

    private function ledger(): array
    {
        $s = $this->account->refresh();

        return [$s->balance, $s->ends_on->toDateString(), $s->version,
            $s->cycles()->count(), Payment::count(), Payment::sum('amount')];
    }

    public function test_operator_can_stop_after_clearing_the_balance(): void
    {
        $this->pay('240')->assertSessionHasErrors('amount');
        $this->assertSame([6000, '2027-01-14', 2, 1, 1, 12000], $this->ledger());
        $this->pay('60')->assertRedirect('/payments/2');
        $this->get('/payments/2')->assertOk()->assertSee('data-review-renewal', false)
            ->assertSee('60 ₪')->assertSee('180 ₪')->assertSee('14/01/2027');
        foreach ([1, 2] as $attempt) {
            $this->get('/payments/2/renewal')->assertOk()->assertSee('13/02/2027');
        }
        $this->assertSame([0, '2027-01-14', 3, 1, 2, 18000], $this->ledger());
    }

    public function test_separate_renewal_retires_the_old_offer(): void
    {
        $this->pay('60');
        $this->pay('180', 'renew', 3)->assertRedirect('/payments/3');
        $this->pay('180', 'renew', 3)->assertSessionHasErrors('version');
        foreach ([1, 2, 3] as $id) {
            $this->get("/payments/$id")->assertOk()->assertDontSee('data-review-renewal', false);
            $this->get("/payments/$id/renewal")->assertRedirect("/payments/$id");
        }
        $this->assertSame([0, '2027-02-13', 4, 2, 3, 36000], $this->ledger());
    }

    public function test_pause_rechecks_a_previously_visible_offer(): void
    {
        $this->pay('60');
        $this->get('/payments/2')->assertSee('data-review-renewal', false);
        $this->post('/subscriptions/1/freeze', ['version' => 3, 'days' => 7])->assertSessionHasNoErrors();
        $this->get('/payments/2')->assertDontSee('data-review-renewal', false);
        $this->get('/payments/2/renewal')->assertRedirect('/payments/2');
        $this->pay('180', 'renew', 3)->assertSessionHasErrors('version');
        $this->assertSame([0, '2027-01-21', 4, 1, 2, 18000], $this->ledger());
    }

    public function test_late_review_starts_today_and_requires_authentication(): void
    {
        $this->pay('60');
        $this->travelTo(Carbon::parse('2027-01-19 00:00'));
        $this->get('/payments/2/renewal')->assertOk()->assertSee('19/01/2027')->assertSee('18/02/2027');
        $this->post('/logout');
        $this->get('/payments/2/renewal')->assertRedirect('/login');
    }
}
