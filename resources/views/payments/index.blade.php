@extends('layout')
@section('title', __('المدفوعات'))
@section('content')
    <div class="heading">
        <div>
            <h1>{{ __('المدفوعات') }}</h1>
            <p>{{ __('راجع المقبوضات أو افتح وصلًا لطباعته.') }}</p>
        </div><a class="btn" href="{{ route('subscriptions.index') }}"><x-i name="plus" />{{ __('اختيار اشتراك للدفع') }}</a>
    </div>
    <section class="card">
        <form class="filters pad"><input name="q" value="{{ request('q') }}" aria-label="{{ __('بحث') }}"
                placeholder="{{ __('الاسم، الهاتف أو رقم الوصل') }}">
            <select name="purpose" aria-label="{{ __('العملية') }}">
                <option value="">{{ __('كل العمليات') }}</option>
                <option value="settle" @selected(request('purpose') === 'settle')>{{ __('سداد') }}</option>
                <option value="renew" @selected(request('purpose') === 'renew')>{{ __('تجديد') }}</option>
            </select>
            <select name="method" aria-label="{{ __('الطريقة') }}">
                <option value="">{{ __('كل طرق الدفع') }}</option>
                <option value="cash" @selected(request('method') === 'cash')>{{ __('نقدي') }}</option>
                <option value="transfer" @selected(request('method') === 'transfer')>{{ __('تحويل بنكي') }}</option>
            </select>
            <button class="btn primary"><x-i name="search" />{{ __('بحث') }}</button><a href="{{ route('payments.index') }}"
                class="btn">{{ __('مسح') }}</a>
        </form>
        <div class="between pad slim">
            <h2>{{ __('الدفعات') }} <b class="count">{{ $payments->total() }}</b></h2><b>{{ __('المجموع') }} &nbsp; {{ money($total) }} ₪</b>
        </div>
        @include('payments.table')<x-pager :items="$payments" />
    </section>
@endsection
