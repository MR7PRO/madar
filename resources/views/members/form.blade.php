@extends('layout')
@section('title', $member->exists ? __('تعديل البيانات') : __('مشترك جديد'))
@section('content')
    <div class="heading">
        <div><a class="link" href="{{ route('members.index') }}"><x-i name="arrow-right" />{{ __('المشتركون') }}</a>
            <h1>@yield('title')</h1>
        </div>
    </div>
    <form method="post" action="{{ $member->exists ? route('members.update', $member) : route('members.store') }}"
        class="card pad stack formcard">
        @csrf
        @if ($member->exists)
            @method('PUT')
        @endif
        <label>{{ __('اسم المشترك') }}<input required name="name" minlength="3" maxlength="100" value="{{ old('name', $member->name) }}"
                placeholder="{{ __('الاسم الكامل') }}"></label>
        <div class="duo">
            <label>{{ __('رقم الهاتف') }}<input name="phone" required dir="ltr" inputmode="tel" placeholder="0590000000"
                    maxlength="10" aria-describedby="phone-help" pattern="05[69][0-9]{7}" value="{{ old('phone', $member->phone) }}">
                <small id="phone-help">{{ __('أدخل 10 أرقام تبدأ بـ 056 أو 059.') }}</small></label>
            <label>{{ __('البريد الإلكتروني (اختياري)') }}<input type="email" dir="ltr" name="email" maxlength="200"
                    value="{{ old('email', $member->email) }}" placeholder="name@example.com"></label>
        </div>
        @if (!$member->exists)
            @include('members.plans', ['optional' => true])
        @endif
        <div class="flex"><button class="btn primary"><x-i
                    name="check" />{{ $member->exists ? __('حفظ التعديلات') : __('حفظ المشترك') }}</button>
            <a class="btn" href="{{ $member->exists ? route('members.show', $member) : route('members.index') }}">{{ __('إلغاء') }}</a>
        </div>
    </form>
@endsection
