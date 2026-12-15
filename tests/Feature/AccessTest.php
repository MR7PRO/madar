<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_throttle_blocks_attempt_seven_and_releases_after_window(): void
    {
        $u = User::factory()->create();
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => $u->email, 'password' => 'invalid'])->assertSessionHasErrors('email');
        }
        $valid = ['email' => $u->email, 'password' => 'password'];
        $this->post('/login', $valid)->assertStatus(429);
        $this->assertGuest();
        $this->travel(61)->seconds();
        $this->post('/login', $valid)->assertRedirect('/');
        $this->assertAuthenticatedAs($u);
        $this->post('/logout')->assertRedirect('/login');
        $this->get('/payments/1')->assertRedirect('/login');
    }

    public function test_display_escapes_names_and_excludes_unvalidated_fields(): void
    {
        $this->actingAs(User::factory()->create());
        $name = "O'Neil <em>Test</em>";
        $this->post('/members', ['name' => $name, 'phone' => '0591112244', 'id' => 22, 'balance' => 100, 'version' => 99])->assertRedirect('/members/1');
        $this->assertDatabaseCount('subscriptions', 0);
        $this->get('/members?q='.urlencode("O'Neil"))->assertSee($name)->assertDontSee($name, false);
        $this->assertSame(1, Member::first()->id);
    }

    public function test_production_does_not_seed_the_demo_account(): void
    {
        $this->app->instance('env', 'production');
        try {
            app()->call([app(DatabaseSeeder::class), 'run']);
            $this->assertDatabaseCount('users', 0);
            $this->assertDatabaseCount('members', 0);
        } finally {
            $this->app->instance('env', 'testing');
        }
    }

    public function test_form_tokens_while_csrf_is_actually_enabled(): void
    {
        $this->app->instance('env', 'local');
        try {
            $this->post('/language', ['locale' => 'en'])->assertStatus(419);
            $this->withSession(['_token' => 'fixture'])->post('/language', ['locale' => 'en', '_token' => 'fixture'])->assertSessionHas('locale', 'en');
        } finally {
            $this->app->instance('env','testing');
        }
    }
}
