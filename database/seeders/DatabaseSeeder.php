<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Plan;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(MembershipService $service): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }
        DB::transaction(function () use ($service) {
            $user = User::firstOrCreate(['email' => 'admin@madar.test'], ['name' => 'أيهم الهور', 'password' => 'Madar!684']);
            $plans = [];
            foreach ([['مرن', 7, 5500], ['ثابت', 30, 18000], ['فريق', 90, 45000]] as [$name,$days,$fee]) {
                $plans[] = Plan::firstOrCreate(compact('name'), compact('days', 'fee'));
            }
            if (Member::exists()) {
                return;
            }
            $names = explode('،', 'ليان منصور،آدم خليل،نور حمدان،ياسر سالم،ملك ناصر،سليم محمود،تيم شهاب،مريم يوسف،فرح عمر،سامر أحمد،هدى عدنان،مالك عوض،غيداء حسن،يزن سعيد،ريم خالد،هشام بدر،رنا شادي،باسل نادر،عمر فادي،لمى مراد،كريم سليم،هيا أشرف،رائد جميل،مايا ناجي،تالا علي،أمير راشد،سارة حازم،زيد سامي،جنى ماهر،رامي لطفي،دانا فوزي،أنس منير،رؤى صبري،غيث مصطفى،ورد محمد،عهود يوسف،سيف عادل،سجى حاتم،حسام منصور،ديما رائد،فارس يحيى،سلمى ناصر');
            $clock = Carbon::getTestNow();
            $base = today();
            $instant = now();
            $members = [];
            try {
                foreach ($names as $i => $name) {
                    $age = [48, 40, 39, 36, 33, 32, 31, 30, 29, 28, 27, 26, 25, 24, 23, 22, 21, 20, 19, 18, 17, 16, 15, 14, 13, 12, 12, 11, 10, 9, 9, 8, 7, 6, 5, 4, 4, 3, 2, 1, 0, 0][$i];
                    Carbon::setTestNow($base->copy()->subDays($age)->setTime(9 + ($i % 6), $i)->min($instant));
                    $member = $members[$i + 1] = Member::create(['name' => $name, 'phone' => '059000'.str_pad($i + 1, 4, '0', STR_PAD_LEFT)]);
                    if ($i === 35) {
                        continue;
                    }
                    $plan = $plans[($i % 5 === 0) ? 2 : (($i % 7 === 0) ? 0 : 1)];
                    $s = $service->open($member, $plan);
                    if ($i % 9 !== 0) {
                        $service->pay($s, 1, 'settle', $plan->fee - ($i % 8 === 0 ? 3500 : 0), $i % 3 ? 'cash' : 'transfer', $user);
                    }
                }
                Carbon::setTestNow($base->copy()->subDays(2)->setTime(14, 20));
                foreach ([12, 17, 25, 31, 38] as $id) {
                    $s = $members[$id]->subscription;
                    if ($s->state() === 'active') {
                        $service->freeze($s, $s->version, 7, $user);
                    }
                }
                Carbon::setTestNow($instant);
                $s = $members[3]->subscription;
                $service->pay($s, $s->version, 'renew', $s->plan->fee, 'transfer', $user);
            } finally {
                Carbon::setTestNow($clock);
            }
        });
    }
}
