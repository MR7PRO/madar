<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DeskTest extends TestCase
{
    use RefreshDatabase;

    private function profile(): array
    {
        return ['name' => 'مريم سالم', 'phone' => '0591234567', 'email' => 'mariam@example.test'];
    }

    public function test_guest_cannot_read_or_write(): void
    {
        foreach (['/', '/members', '/payments', '/subscriptions'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
        foreach (['/members', '/subscriptions/1/payments', '/subscriptions/1/freeze', '/subscriptions/1/resume'] as $path) {
            $this->post($path)->assertRedirect('/login');
        }
        $this->assertDatabaseCount('members', 0);
    }

    public function test_login_failure_success_and_logout(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertOk()->assertSee('حالة الاشتراكات');
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_member_later_subscription_edit_and_search(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/members', $this->profile())->assertRedirect('/members/1');
        $this->assertDatabaseCount('subscriptions', 0);
        $this->get('/members?status=none')->assertSee('مريم سالم');
        $this->put('/members/1', ['name' => 'مريم نور'] + $this->profile())->assertSessionHasNoErrors();
        $this->get('/members?q=059123')->assertSee('مريم نور');
        $this->get('/members?q=5555')->assertDontSee('مريم نور');
        $plan = Plan::create(['name' => 'باقة', 'days' => 7, 'fee' => 5500]);
        $this->post('/members/1/subscription', ['plan_id' => $plan->id])->assertSessionHasNoErrors();
        $this->post('/members/1/subscription', ['plan_id' => $plan->id])->assertSessionHasErrors('plan_id');
        $this->assertDatabaseCount('cycles', 1);
        $this->assertDatabaseHas('subscriptions', ['balance' => 5500]);
        $this->get('/subscriptions?status=due')->assertSee('مريم نور');
        $this->get('/subscriptions?status=soon')->assertSee('مريم نور');
    }

    public function test_invalid_phone_duplicate_and_unknown_plan_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/members', ['phone' => '123'] + $this->profile())->assertSessionHasErrors('phone');
        $this->post('/members', ['plan_id' => 777] + $this->profile())->assertSessionHasErrors('plan_id');
        $this->assertDatabaseCount('members', 0);
        $this->post('/members', $this->profile());
        $this->post('/members', $this->profile())->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('members', 1);
    }

    public function test_dashboard_filters_and_seed_are_consistent(): void
    {
        $this->seed();
        $this->seed();
        $this->actingAs(User::first());
        $this->assertDatabaseCount('members', 42);
        $this->assertDatabaseCount('subscriptions', 41);
        $this->get('/?range=7')->assertOk()->assertViewHas('series', fn ($v) => count($v) === 7 && array_sum($v) === Payment::where('created_at', '>=', today()->subDays(6))->sum('amount'));
        $this->get('/payments?purpose=renew')->assertOk()->assertViewHas('total', 18000);
        $this->get('/payments?method=cash')->assertViewHas('total', Payment::where('method', 'cash')->sum('amount'));
        foreach (['active', 'frozen', 'expired'] as $state) {
            $count = Subscription::all()->filter(fn ($s) => $s->state() === $state)->count();
            $this->get('/subscriptions?status='.$state)->assertViewHas('members', fn ($rows) => $rows->total() === $count);
        }
        $this->get('/subscriptions?status=none')->assertSessionHasErrors('status');
        $this->get('/?range=999')->assertSessionHasErrors('range');
    }

    public function test_directory_query_count_does_not_grow_with_the_page(): void
    {
        $this->seed();
        $this->actingAs(User::first());
        DB::enableQueryLog();
        $this->get('/members?status=none')->assertOk();
        $single = count(DB::getQueryLog());
        DB::flushQueryLog();
        $this->get('/members')->assertOk();
        $full = count(DB::getQueryLog());
        DB::disableQueryLog();
        $this->assertLessThanOrEqual($single + 1, $full);
        $this->assertLessThanOrEqual(6, $full);
    }
}
