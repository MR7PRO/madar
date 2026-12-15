<div class="preferences">
    <button type="button" class="plain" id="theme" aria-label="{{ __('الوضع الليلي') }}" title="{{ __('الوضع الليلي') }}" aria-pressed="false">
        <x-i name="moon" /><x-i name="sun" />
    </button>
    <form action="{{ route('language') }}" method="post" data-language data-warning="{{ __('سيؤدي تغيير اللغة إلى فقدان المدخلات غير المحفوظة. متابعة؟') }}">
        @csrf
        <button class="plain" name="locale" value="{{ app()->isLocale('ar') ? 'en' : 'ar' }}">
            <x-i name="languages" /><span lang="{{ app()->isLocale('ar') ? 'en' : 'ar' }}">{{ app()->isLocale('ar') ? 'English' : 'العربية' }}</span>
        </button>
    </form>
</div>
