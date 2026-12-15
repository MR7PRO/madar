<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class MembershipService
{
    public function open(Member $member, Plan $plan): Subscription
    {
        return DB::transaction(function () use ($member, $plan) {
            // SQLite on older PHP starts a deferred transaction. Claim the writer
            // before checking the unique member relationship, without touching timestamps.
            DB::table('members')->where('id', $member->id)->update(['id' => DB::raw('id')]);
            $day = today()->toImmutable();
            if ($member->subscription()->exists()) {
                $this->reject('plan_id', 'يوجد اشتراك لهذا العضو بالفعل.');
            }
            $end = $day->addDays($plan->days);
            $s = $this->persist($member->subscription()->make(['plan_id' => $plan->id, 'balance' => $plan->fee, 'ends_on' => $end]));
            $this->persist($s->cycles()->make(['starts_on' => $day, 'ends_on' => $end, 'fee' => $plan->fee]));

            return $s->refresh();
        }, 3);
    }

    public function pay(Subscription $subscription, int $version, string $purpose, int $amount, string $method, User $user, ?string $quotedEnd = null): Payment
    {
        return $this->change($subscription, $version, function (Subscription $s, CarbonImmutable $day) use ($purpose, $amount, $method, $user, $quotedEnd) {
            if ($amount <= 0 || ! isset(Payment::METHODS[$method],Payment::PURPOSES[$purpose])) {
                $this->reject('amount', 'تحقّق من بيانات الدفعة.');
            }
            if ($purpose === 'settle') {
                if ($amount > $s->balance) {
                    $this->reject('amount', 'المبلغ أكبر من المستحق. افصل السداد عن التجديد.');
                }
                $cycle = $s->cycles()->latest('id')->firstOrFail();
                $s->balance -= $amount;
            } else {
                if ($s->balance > 0) {
                    $this->reject('amount', 'تعذّر التجديد. سدّد المستحقات السابقة أولًا.');
                }
                if ($s->state($day) === 'frozen') {
                    $this->reject('amount', 'استأنف الاشتراك قبل التجديد.');
                }
                if ($amount !== $s->plan->fee) {
                    $this->reject('amount', 'التجديد يتطلّب دفع سعر الباقة كاملًا بالضبط.');
                }
                $start = $s->renewalStart($day);
                $s->ends_on = $s->renewalEnd($day);
                if ($quotedEnd !== null && $quotedEnd !== $s->ends_on->toDateString()) {
                    $this->reject('quoted_end', 'تغيّر تاريخ التجديد. راجع التواريخ الجديدة قبل التأكيد.');
                }
                $cycle = $this->persist($s->cycles()->make(['starts_on' => $start, 'ends_on' => $s->ends_on, 'fee' => $amount]));
            }
            $this->persist($s);

            return $this->persist($cycle->payments()->make([
                'user_id' => $user->id,
                'payer_name' => $s->member->name,
                'plan_name' => $s->plan->name,
                'cashier_name' => $user->name,
                'amount' => $amount,
                'method' => $method,
                'purpose' => $purpose,
                'balance_after' => $s->balance,
                'coverage_until' => $s->ends_on,
            ]));
        });
    }

    public function freeze(Subscription $subscription, int $version, int $days, User $user): void
    {
        $this->change($subscription, $version, function (Subscription $s, CarbonImmutable $day) use ($days, $user) {
            if ($s->state($day) !== 'active' || $days < 1 || $days > 90) {
                $this->reject('days', 'يمكن تجميد الاشتراك النشط فقط من يوم إلى 90 يومًا.');
            }
            $s->frozen_until = $day->addDays($days);
            $this->persist($s->freezes()->make(['starts_on' => $day, 'until' => $s->frozen_until, 'user_id' => $user->id]));
            $this->shiftCoverage($s, $days, $day);
        });
    }

    public function resume(Subscription $subscription, int $version): void
    {
        $this->change($subscription, $version, function (Subscription $s, CarbonImmutable $day) {
            if ($s->state($day) !== 'frozen') {
                $this->reject('days', 'الاشتراك غير مجمّد حاليًا.');
            }
            $unused = (int) $day->diffInDays($s->frozen_until);
            $freeze = $s->freezes()->latest('id')->firstOrFail();
            $freeze->resumed_on = $day;
            $this->persist($freeze);
            $s->frozen_until = null;
            $this->shiftCoverage($s, -$unused, $day);
        });
    }

    private function shiftCoverage(Subscription $s, int $days, CarbonImmutable $day): void
    {
        // Move future prepaid periods as a unit, preserving each boundary.
        foreach ($s->cycles()->where('ends_on', '>', $day)->orderBy('id')->get() as $cycle) {
            if ($cycle->starts_on->gt($day)) {
                $cycle->starts_on = $cycle->starts_on->addDays($days);
            }
            $cycle->ends_on = $cycle->ends_on->addDays($days);
            $this->persist($cycle);
        }
        $s->ends_on = $s->ends_on->addDays($days);
        $this->persist($s);
    }

    private function change(Subscription $s, int $version, Closure $modify): mixed
    {
        return DB::transaction(function () use ($s, $version, $modify) {
            // First statement acquires the write lock. Every rejected change rolls it back.
            $won = Subscription::whereKey($s->id)->where('version', $version)->increment('version');
            if (! $won) {
                $this->reject('version', 'تغيّرت بيانات الاشتراك. راجع الرصيد قبل تكرار العملية.');
            }

            return $modify(Subscription::findOrFail($s->id), today()->toImmutable());
        }, 3);
    }

    private function persist(Model $model): Model
    {
        // Eloquent observers may cancel a save without an exception.
        if (! $model->save() || ! $model->exists) {
            throw new \RuntimeException('Could not persist the membership transaction.');
        }

        return $model;
    }

    private function reject(string $key, string $message): never
    {
        throw ValidationException::withMessages([$key => __($message)]);
    }
}
