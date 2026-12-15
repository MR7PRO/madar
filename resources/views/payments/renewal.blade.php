@extends('layout')
@section('title', __('مراجعة التجديد'))
@section('content')
    <section class="card pad stack review-panel">
        <a class="link" href="{{ route('payments.show', $payment) }}">
            <x-i name="arrow-right" /> {{ __('العودة إلى وصل السداد') }} <bdi>#{{ $payment->id }}</bdi>
        </a>
        <div>
            <h1>{{ __('مراجعة التجديد') }}</h1>
            <p>{{ $s->member->name }} · {{ __('باقة') }} {{ __($s->plan->name) }} · {{ $s->plan->days }} {{ __('يومًا') }}</p>
        </div>
        <div class="notice ok"><x-i name="circle-check" /> {{ __('سُدّدت الذمة بالكامل. هذه دفعة جديدة بوصل مستقل.') }}</div>
        <div class="duo">
            <div><small>{{ __('بداية الدورة') }}</small><strong dir="ltr">{{ $start->format('d/m/Y') }}</strong></div>
            <div><small>{{ __('تاريخ الانتهاء الجديد') }}</small><strong dir="ltr">{{ $end->format('d/m/Y') }}</strong></div>
        </div>
        <form class="stack" method="post" action="{{ route('payments.store', $s) }}">
            @csrf
            <input type="hidden" name="quoted_end" value="{{ $end->toDateString() }}">
            <input type="hidden" name="version" value="{{ $s->version }}">
            <input type="hidden" name="purpose" value="renew">
            <input type="hidden" name="amount" value="{{ $s->plan->fee / 100 }}">
            <label>{{ __('طريقة استلام الدفعة الجديدة') }}
                <select name="method" required>
                    <option value="">{{ __('اختر طريقة الدفع') }}</option>
                    @foreach ($payment::METHODS as $code => $name)
                        <option value="{{ $code }}">{{ __($name) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn primary"><x-i name="wallet-cards" /> {{ __('تأكيد استلام :fee ₪ والتجديد', ['fee'=>money($s->plan->fee)]) }}</button>
            <a href="{{ route('members.show', $s->member) }}" class="btn">{{ __('إنهاء العملية دون تجديد') }}</a>
        </form>
    </section>
@endsection
