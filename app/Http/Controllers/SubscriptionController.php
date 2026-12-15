<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\MembershipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(private MembershipService $service) {}

    public function store(Request $request, Member $member): RedirectResponse
    {
        $request->validate(['plan_id' => 'required|integer|exists:plans,id']);
        $this->service->open($member, Plan::findOrFail($request->integer('plan_id')));

        return back()->with('success', __('بدأ الاشتراك وأُضيفت رسوم الدورة الأولى إلى المستحقات.'));
    }

    public function freeze(Request $request, Subscription $subscription): RedirectResponse
    {
        $request->validate(['days' => 'required|integer|between:1,90', 'version' => 'required|integer|min:1']);
        $this->service->freeze($subscription, $request->integer('version'), $request->integer('days'), $request->user());

        return back()->with('success', __('تم التجميد وحفظ الأيام المتبقية.'));
    }

    public function resume(Request $request, Subscription $subscription): RedirectResponse
    {
        $request->validate(['version' => 'required|integer|min:1']);
        $this->service->resume($subscription, $request->integer('version'));

        return back()->with('success', __('استؤنف الاشتراك واحتُسبت أيام التجميد الفعلية.'));
    }
}
