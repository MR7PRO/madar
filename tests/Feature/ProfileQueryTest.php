<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Plan;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProfileQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_member_eight_receipts_constant_reads(): void
    {
        $staff = User::factory()->create();
        $this->actingAs($staff);
        $owner = Member::create(['name' => 'Known owner', 'phone' => '0560001001']);
        $plan = Plan::create(['name' => 'Fixed', 'days' => 30, 'fee' => 18000]);
        $service = app(MembershipService::class);
        $s = $service->open($owner, $plan);
        $counts = [];
        for ($i = 1; $i <= 8; $i++) {
            $receipt = $service->pay($s, $i, 'settle', 100, 'cash', $staff);
            if (! in_array($i, [1, 8], true)) {
                continue;
            }
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get(route('members.show', $owner))
                ->assertOk()->assertSee('Known owner')->assertSee(route('payments.show', $receipt));
            $counts[$i] = count(DB::getQueryLog());
            DB::disableQueryLog();
        }
        if (getenv('MADAR_QUERY_REPORT')) {
            fwrite(STDOUT, "profile SQL | one={$counts[1]} eight={$counts[8]}\n");
        }
        $this->assertLessThanOrEqual($counts[1], $counts[8]);
        $this->assertLessThanOrEqual(10, $counts[8]);
    }

    public function test_mixed_ledgers_keep_each_members_own_link(): void
    {
        $this->seed();
        $this->actingAs(User::firstOrFail());
        foreach (['/', '/payments'] as $path) {
            $page = $this->get($path)->assertOk();
            foreach ([41, 42] as $id) {
                $member = Member::findOrFail($id);
                $page->assertSee($member->name)->assertSee(route('members.show', $member));
            }
        }
    }
}
