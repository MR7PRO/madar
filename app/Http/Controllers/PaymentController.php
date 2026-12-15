<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\MembershipService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['q' => 'nullable|string|max:100', 'method' => 'nullable|in:cash,transfer', 'purpose' => 'nullable|in:settle,renew']);
        $query = Payment::with('cycle.subscription.member')->latest('id');
        $q = trim($request->input('q') ?? '');
        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->whereHas('cycle.subscription.member', fn ($member) => $member
                    ->where('name', 'like', "%$q%")
                    ->orWhere('phone', 'like', "%$q%"))
                    ->orWhere('payer_name', 'like', "%$q%");
                if (ctype_digit($q)) {
                    $builder->orWhere('id', (int) $q);
                }
            });
        }
        foreach (['method', 'purpose'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }

        return view('payments.index', ['total' => (clone $query)->sum('amount'), 'payments' => $query->paginate(12)->withQueryString()]);
    }

    public function store(PaymentRequest $request, Subscription $subscription, MembershipService $service): RedirectResponse
    {
        $data = $request->validated();
        // Legacy submissions may omit the field. Keep a same-version review as a fallback.
        $quote = $request->session()->get("review.$subscription->id");
        $end = $data['quoted_end'] ?? (($quote['version'] ?? null) === (int) $data['version'] ? $quote['end'] : null);
        $payment = $service->pay($subscription, $data['version'], $data['purpose'], Money::parse($data['amount']), $data['method'], $request->user(), $end);
        $request->session()->forget("review.$subscription->id");

        return to_route('payments.show', $payment)->with('success', $payment->purpose === 'renew' ? __('تم تسجيل الدفعة وتجديد الاشتراك تلقائيًا.') : __('تم تسجيل السداد وتحديث الرصيد.'));
    }

    public function show(Payment $payment): View
    {
        $payment->load('cycle.subscription.member', 'cycle.subscription.plan');

        return view('payments.show', [
            'payment' => $payment,
            'offer' => $payment->canOfferRenewal(),
        ]);
    }

    public function renewal(Payment $payment): View|RedirectResponse
    {
        $payment->load('cycle.subscription.member', 'cycle.subscription.plan');
        if (! $payment->canOfferRenewal()) {
            return to_route('payments.show', $payment)
                ->withErrors(['receipt' => __('لم يعد التجديد متاحًا من هذا الوصل. راجع حالة الاشتراك الحالية.')]);
        }

        $s = $payment->cycle->subscription;
        $day = today()->toImmutable();

        $end = $s->renewalEnd($day);
        session()->put("review.$s->id", ['version' => $s->version, 'end' => $end->toDateString()]);

        return view('payments.renewal', ['payment' => $payment, 's' => $s, 'start' => $s->renewalStart($day), 'end' => $end, 'asOf' => $day]);
    }
}
