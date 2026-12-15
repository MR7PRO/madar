<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\MembershipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        return $this->directory($request, false);
    }

    public function subscriptions(Request $request): View
    {
        return $this->directory($request, true);
    }

    private function directory(Request $request, bool $contracts): View
    {
        $asOf = today()->toImmutable();
        $filters = Subscription::STATES + ['due' => 'عليهم مستحقات', 'soon' => 'تنتهي خلال أسبوع'];
        if ($contracts) {
            unset($filters['none']);
        }
        $request->validate(['q' => 'nullable|string|max:100', 'status' => ['nullable', Rule::in(array_keys($filters))], 'plan_id' => 'nullable|integer|exists:plans,id']);
        $query = Member::with('subscription.plan');
        if ($contracts) {
            $query->has('subscription');
        }
        $q = trim($request->input('q') ?? '');
        if ($q !== '') {
            $query->where(fn ($row) => $row->where('name', 'like', "%$q%")->orWhere('phone', 'like', "%$q%"));
        }
        if ($request->filled('plan_id')) {
            $query->whereHas('subscription', fn ($s) => $s->where('plan_id', $request->integer('plan_id')));
        }
        if ($status = $request->input('status')) {
            if ($status === 'none') {
                $query->doesntHave('subscription');
            } else {
                $query->whereHas('subscription', fn ($s) => $s->stateIs($status, $asOf));
            }
        }
        $members = $query->latest('id')->paginate(10)->withQueryString();

        return view('members.index', compact('asOf', 'filters', 'contracts', 'members') + ['plans' => Plan::all()]);
    }

    public function create(): View
    {
        return view('members.form', ['member' => new Member, 'plans' => Plan::all()]);
    }

    public function store(MemberRequest $request, MembershipService $service): RedirectResponse
    {
        $member = DB::transaction(function () use ($request, $service) {
            $member = Member::create($request->safe()->except('plan_id'));
            if ($request->filled('plan_id')) {
                $service->open($member, Plan::findOrFail($request->integer('plan_id')));
            }

            return $member;
        });

        return to_route('members.show', $member)->with('success', __('تمت إضافة المشترك بنجاح.'));
    }

    public function edit(Member $member): View
    {
        return view('members.form', compact('member'));
    }

    public function update(MemberRequest $request, Member $member): RedirectResponse
    {
        $member->update($request->safe()->except('plan_id'));

        return to_route('members.show', $member)->with('success', __('تم حفظ بيانات المشترك.'));
    }

    public function show(Member $member): View
    {
        $s = $member->subscription?->load('plan');
        $day = today()->toImmutable();

        $end = $s?->renewalEnd($day);
        if ($s && ! $s->balance && $s->state($day) !== 'frozen') {
            session()->put("review.$s->id", ['version' => $s->version, 'end' => $end->toDateString()]);
        }

        return view('members.show', [
            'member' => $member,
            's' => $s,
            'asOf' => $day,
            'state' => $s?->state($day),
            'end' => $end,
            'plans' => $s ? [] : Plan::all(),
            'payments' => $s?->payments()->orderByDesc('payments.id')->paginate(8, ['payments.*'], 'payments'),
            'cycles' => $s?->cycles()->latest('id')->paginate(6, ['*'], 'cycles'),
            'freezes' => $s?->freezes()->latest('id')->paginate(6, ['*'], 'freezes'),
        ]);
    }
}
