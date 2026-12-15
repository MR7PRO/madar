@extends('layout')
@section('title', $contracts ? __('الاشتراكات') : __('المشتركون'))
@section('content')
    <div class="heading">
        <div>
            <h1>@yield('title')</h1>
            <p>{{ $contracts ? __('تابع صلاحية الباقات، وجدّد الاشتراكات أو جمّدها من ملف المشترك.') : __('اختر اسم المشترك لعرض ملفه وإدارة دفعاته.') }}
            </p>
        </div>
        @if ($contracts)
            <a class="btn" href="{{ route('members.index', ['status' => 'none']) }}"><x-i name="plus" />{{ __('تفعيل اشتراك لعضو') }}</a>
        @endif
    </div>
    <section class="card">
        <form class="filters pad">
            <input name="q" placeholder="{{ __('الاسم أو رقم الهاتف') }}" aria-label="{{ __('بحث') }}" value="{{ request('q') }}">
            <select name="status" aria-label="{{ __('الحالة') }}">
                <option value="">{{ __('جميع الحالات') }}</option>
                @foreach ($filters as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ __($label) }}</option>
                @endforeach
            </select>
            <select name="plan_id" aria-label="{{ __('الباقة') }}">
                <option value="">{{ __('كل الباقات') }}</option>
                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}" @selected(request('plan_id') == $plan->id)>{{ __($plan->name) }}</option>
                @endforeach
            </select>
            <button class="btn primary"><x-i name="search" />{{ __('بحث') }}</button><a href="{{ url()->current() }}"
                class="btn">{{ __('مسح') }}</a>
        </form>
        <div class="between pad slim">
            <h2>{{ __('نتائج البحث') }} <b class="count">{{ $members->total() }}</b></h2>
        </div>
        <div class="scroll">
            <table class="mobile-rows membersrows">
                <thead>
                    <tr>
                        <th>{{ __('المشترك') }}</th>
                        <th>{{ __('الباقة') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('تاريخ الانتهاء') }}</th>
                        <th>{{ __('المستحق') }}</th>
                        <th>{{ __('الملف') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        @php($sub = $member->subscription)
                        <tr>
                            <td><x-person :member="$member" /></td>
                            <td>{{ $sub ? __($sub->plan->name) : '—' }}</td>
                            <td><x-state :state="$sub?->state($asOf) ?? 'none'" /></td>
                            <td dir="ltr">{{ $sub?->ends_on->format('d/m/Y') ?? '—' }}</td>
                            <td class="{{ $sub?->balance ? 'debt' : '' }}">{{ money($sub?->balance ?? 0) }} ₪</td>
                            <td><a class="link" href="{{ route('members.show', $member) }}">{{ __('إدارة') }} <x-i
                                        name="chevron-left" /></a></td>
                        </tr>
                    @empty<tr>
                            <td colspan="6" class="empty">{{ __('لا توجد ملفات مطابقة. جرّب تغيير عوامل البحث.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div><x-pager :items="$members" />
    </section>
@endsection
