@extends('layout')
@section('title', __('تسجيل الدخول'))
@section('login')
    <main class="login">
        <section class="loginform">
            <div class="between"><x-brand /><x-preferences /></div>
            <h1>{{ __('أهلًا بعودتك') }}</h1>
            <p>{{ __('سجّل دخولك لإدارة مساحة العمل.') }}</p>
            <x-messages />
            <form method="post" action="{{ route('login.store') }}" class="stack">@csrf
                <label>{{ __('البريد الإلكتروني') }}<input type="email" name="email" dir="ltr" autocomplete="username" required
                        value="{{ old('email') }}" placeholder="name@example.com"></label>
                <label>{{ __('كلمة المرور') }}<span class="pass"><input type="password" id="password" name="password" dir="ltr"
                            autocomplete="current-password" required placeholder="••••••••"><button type="button"
                            class="plain" aria-label="{{ __('عرض كلمة المرور') }}" id="eye" aria-pressed="false" data-hide="{{ __('إخفاء كلمة المرور') }}"><x-i
                                name="eye" /></button></span></label>
                <button class="btn primary">{{ __('تسجيل الدخول') }} <x-i name="arrow-left" /></button>
            </form>
            <x-preferences motion />
        </section>
        <div class="cover">
            <span class="trajectory" aria-hidden="true"><i></i></span>
            <img src="{{ asset('assets/studio.png') }}" alt="">
        </div>
    </main>
@endsection
