@extends('layout')
@section('title', __('وصل قبض'))
@section('content')
    @php($s = $payment->cycle->subscription)
    @if ($offer)
        <section class="handoff" aria-label="{{ __('ملخص السداد') }}">
            <div>
                <h2>{{ __('تم سداد :paid ₪ · المتبقي 0 ₪', ['paid'=>money($payment->amount)]) }}</h2>
                <p>{{ __('لم يمدّد السداد الاشتراك. الانتهاء عند السداد :date.', ['date'=>$payment->coverage_until->format('d/m/Y')]) }}</p>
            </div>
            <a class="btn primary" data-review-renewal href="{{ route('payments.renewal', $payment) }}">
                {{ __('مراجعة التجديد بـ:fee ₪', ['fee'=>money($s->plan->fee)]) }} <x-i name="arrow-left" />
            </a>
        </section>
    @endif
    <div class="receipt card pad">
        <div class="between"><x-brand /><span class="chip active">{{ __('تم القبض') }}</span></div>
        <div class="center">
            <h1>{{ __('وصل قبض') }} <bdi>#{{ $payment->id }}</bdi></h1><strong>{{ money($payment->amount) }} ₪</strong>
        </div>
        @foreach (['المشترك' => $payment->payer_name, 'الباقة' => $payment->plan_name, 'العملية' => __($payment::PURPOSES[$payment->purpose]), 'طريقة الدفع' => __($payment::METHODS[$payment->method]), 'وقت التسجيل' => $payment->created_at->format('d/m/Y H:i'), 'المستحق بعد الدفعة' => money($payment->balance_after) . ' ₪', 'الانتهاء عند القبض' => $payment->coverage_until->format('d/m/Y'), 'الموظف' => $payment->cashier_name] as $key => $value)
            <div class="between row"><span>{{ __($key) }}</span><bdi>{{ $value }}</bdi></div>
        @endforeach
        <div class="between actions"><a href="{{ route('members.show', $s->member) }}" class="link"><x-i
                    name="arrow-right" />{{ __('ملف المشترك') }}</a><button class="btn primary" data-print><x-i name="printer" />{{ __('طباعة الوصل') }}</button></div>
    </div>
@endsection
