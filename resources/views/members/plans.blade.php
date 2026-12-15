<fieldset class="plans">
    <legend>{{ __('اختيار الباقة') }}</legend>
    @foreach ($plans as $plan)
        <label><input type="radio" name="plan_id" value="{{ $plan->id }}" @checked(old('plan_id') == $plan->id) required>
            <span>{{ __($plan->name) }}<small>{{ __('المدة بالأيام ·') }} {{ $plan->days }}</small></span><b>{{ money($plan->fee) }}
                ₪</b></label>
    @endforeach
    @if ($optional)
        <label><input type="radio" name="plan_id" value="" @checked(!old('plan_id'))>{{ __('تحديد الباقة لاحقًا') }}</label>
    @endif
</fieldset>
<p class="hint">{{ __('عند اختيار باقة تبدأ الدورة اليوم وتظهر قيمتها كمبلغ مستحق حتى تسجيل السداد.') }}</p>
