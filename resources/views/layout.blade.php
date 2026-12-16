<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') | {{ __('مدار') }}</title>
    <link rel="icon" href="{{ asset('assets/mark.png') }}">
    <script>
        try {
            if (localStorage.getItem('madar.theme') === 'dark') document.documentElement.dataset.theme = 'dark';
            const motion = localStorage.getItem('madar.motion');
            if (motion === 'reduce' || motion === 'full') document.documentElement.dataset.motion = motion;
        } catch {}
    </script>
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/desk.css') }}">
    <script defer src="{{ asset('assets/app.js') }}"></script>
</head>
<body>
    @auth
        <aside id="side">
            <a href="{{ route('home') }}"><x-brand /></a>
            <div class="workspace"><x-i name="building-2" /><span>{{ __('مساحة مدار') }}<small>{{ __('الفرع الرئيسي') }}</small></span></div>
            <nav aria-label="{{ __('التنقل الرئيسي') }}">
                @foreach ([['home', 'layout-dashboard', 'نظرة عامة'], ['members.index', 'users-round', 'المشتركون'], ['subscriptions.index', 'layers-3', 'الاشتراكات'], ['payments.index', 'wallet-cards', 'المدفوعات']] as [$r, $icon, $label])
                    <a href="{{ route($r) }}" @if (request()->routeIs(explode('.', $r)[0] . '*')) aria-current="page" @endif>
                        <x-i :name="$icon" />{{ __($label) }}
                    </a>
                @endforeach
            </nav>
            <x-preferences motion />
            <div class="sidefooter">
                <span class="avatar">{{ mb_substr(auth()->user()->name,0,1) }}</span>
                <span>{{ auth()->user()->name }}<small>{{ __('مدير المساحة') }}</small></span>
                <form action="{{ route('logout') }}" method="post">@csrf
                    <button class="plain" aria-label="{{ __('تسجيل الخروج') }}" title="{{ __('تسجيل الخروج') }}"><x-i name="log-out" /></button>
                </form>
            </div>
        </aside>
        <button aria-label="{{ __('إغلاق القائمة') }}" id="shade"></button>
        <div class="shell">
            <header>
                <button class="plain mobile" aria-controls="side" aria-expanded="false" id="toggle" aria-label="{{ __('القائمة') }}"><x-i name="menu" /></button>
                <button type="button" class="topsearch" aria-haspopup="dialog" aria-controls="finder" aria-label="{{ __('بحث سريع') }}">
                    <x-i name="search" /><span>{{ __('البحث عن مشترك أو وصل') }}</span><kbd dir="ltr">Ctrl K</kbd>
                </button>
                <div class="today"><x-i name="calendar-days" />{{ ($asOf ?? today())->locale(app()->getLocale())->translatedFormat('j F Y') }}</div>
                <x-preferences />
                <a class="btn primary" href="{{ route('members.create') }}"><x-i name="plus" />{{ __('مشترك جديد') }}</a>
            </header>
            <dialog id="finder" aria-labelledby="search-title">
                <div class="between"><h2 id="search-title"><x-i name="search" /> {{ __('بحث سريع') }}</h2>
                    <button type="button" class="plain" data-close aria-label="{{ __('إغلاق') }}"><x-i name="x" /></button>
                </div>
                <form method="get" action="{{ route('members.index') }}" class="stack">
                    <input name="q" maxlength="100" autofocus aria-label="{{ __('بحث') }}" placeholder="{{ __('الاسم، الهاتف أو رقم الوصل') }}">
                    <div class="duo">
                        <button class="btn primary"><x-i name="users-round" />{{ __('المشتركون') }}</button>
                        <button class="btn" formaction="{{ route('payments.index') }}"><x-i name="receipt-text" />{{ __('المدفوعات') }}</button>
                    </div>
                </form>
                <a class="link" href="{{ route('subscriptions.index',['status'=>'due']) }}">{{ __('عليهم مستحقات') }} <x-i name="arrow-left" /></a>
            </dialog>
            <main><x-messages />@yield('content')</main>
        </div>
    @else
        @yield('login')
    @endauth
    <div id="post-status" role="status" data-message="{{ __('جارٍ الإرسال…') }}"></div>
</body>
</html>
