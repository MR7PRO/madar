<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_is_available_before_login_and_survives_sign_in(): void
    {
        $this->seed();
        $this->get('/login')->assertSee('lang="ar" dir="rtl"', false);
        $this->from('/login')->post('/language', ['locale' => 'en'])->assertRedirect('/login')->assertSessionHas('locale', 'en');
        $this->get('/login')->assertSee('lang="en" dir="ltr"', false)->assertSee('Sign in');
        $this->post('/login', ['email' => 'admin@madar.test', 'password' => 'Madar!684'])->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Membership status')->assertSee('Quick search');
        $this->get('/members/create')->assertSee('Full name');
        $this->post('/language', ['locale' => 'ar'])->assertSessionHas('locale', 'ar');
        $this->get('/')->assertSee('حالة الاشتراكات');
    }

    public function test_invalid_locale_does_not_replace_the_last_valid_choice(): void
    {
        $this->withSession(['locale' => 'en'])->post('/language', ['locale' => 'fr'])
            ->assertSessionHasErrors('locale')->assertSessionHas('locale', 'en');
        $this->post('/login', ['email' => 'wrong@example.org', 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'Incorrect email or password.']);
    }

    public function test_queue_is_a_bounded_preview_of_the_matching_directory(): void
    {
        $this->seed();
        $this->actingAs(User::first());
        foreach (['soon', 'due', 'frozen'] as $state) {
            $expected = Subscription::stateIs($state)->orderBy($state === 'frozen' ? 'frozen_until' : 'ends_on')->orderBy('id')->limit(3)->pluck('id');
            $this->get('/?range=7&queue='.$state)->assertOk()
                ->assertViewHas('preview', fn ($rows) => $rows->pluck('id')->all() === $expected->all())
                ->assertSee(route('subscriptions.index', ['status' => $state]));
        }
        $this->get('/?queue=other')->assertSessionHasErrors('queue');
    }

    public function test_receipt_translation_never_translates_a_name_or_posts_money(): void
    {
        $this->seed();
        $this->actingAs(User::first());
        $p = Payment::first();
        $p->payer_name = 'نقدي';
        $p->save();
        $account = $p->cycle->subscription;
        $before = [$account->getAttributes(), Payment::count(), Payment::sum('amount')];
        $this->get('/payments/'.$p->id)->assertOk()->assertSee('وصل قبض');
        $this->post('/language', ['locale' => 'en']);
        $this->get('/payments/'.$p->id)->assertOk()->assertSee('Payment receipt')
            ->assertSee('نقدي')->assertSee($p->plan_name)->assertSee($p->cashier_name)
            ->assertSee($p->method === 'cash' ? 'Cash' : 'Bank transfer');
        $this->assertSame($before, [$account->refresh()->getAttributes(), Payment::count(), Payment::sum('amount')]);
    }

    public function test_field_and_debt_errors_change_language_without_changing_the_ledger(): void
    {
        $this->seed();
        $this->actingAs(User::first());
        $s = Subscription::stateIs('due')->firstOrFail();
        $before = [$s->getAttributes(), Payment::count()];
        foreach (['en', 'ar'] as $locale) {
            $this->post('/language', compact('locale'));
            $this->post('/members', ['name' => 'Desk User', 'phone' => '123'])
                ->assertSessionHasErrors(['phone' => $locale === 'en' ? 'Enter a ten-digit number starting with 059 or 056.' : 'أدخل رقمًا من 10 خانات يبدأ بـ059 أو 056.']);
            $this->post(route('payments.store', $s), [
                'purpose' => 'renew', 'amount' => (string) ($s->plan->fee / 100), 'method' => 'cash', 'version' => $s->version,
            ])->assertSessionHasErrors(['amount' => $locale === 'en' ? 'Clear the outstanding balance before renewing.' : 'تعذّر التجديد. سدّد المستحقات السابقة أولًا.']);
            $this->assertSame($before, [$s->refresh()->getAttributes(), Payment::count()]);
        }
    }
}
