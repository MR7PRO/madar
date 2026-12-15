@extends('layout')
@section('title', $member->name)
@section('content')
    <div class="heading">
        <div><a class="link" href="{{ route('members.index') }}"><x-i name="arrow-right" />{{ __('المشتركون') }}</a>
            <h1>{{ $member->name }}</h1>
            <p><bdi>{{ $member->phone }}</bdi>
                @if ($member->email)
                    · <bdi>{{ $member->email }}</bdi>
                @endif
            </p>
        </div>
        <a class="btn" href="{{ route('members.edit', $member) }}"><x-i name="pencil" />{{ __('تعديل البيانات') }}</a>
    </div>
    @if (!$s)
        <form class="card pad stack formcard" method="post" action="{{ route('subscriptions.store', $member) }}">@csrf
            <h2>{{ __('تفعيل اشتراك') }}</h2>@include('members.plans', ['optional' => false])
            <button class="btn primary">{{ __('بدء الاشتراك') }}</button>
        </form>
    @else
        <div class="detail">
            <div class="stack">
                <section class="card pad stack">
                    <div class="between">
                        <h2>{{ __('باقة') }} {{ __($s->plan->name) }}</h2><x-state :state="$state" />
                    </div>
                    <div class="duo">
                        <div><small>{{ __('تاريخ الانتهاء') }}</small><strong dir="ltr">{{ $s->ends_on->format('d/m/Y') }}</strong>
                        </div>
                        <div><small>{{ __('المبلغ المستحق') }}</small><strong @class(['debt' => $s->balance])>{{ money($s->balance) }}
                                ₪</strong></div>
                    </div>
                    <div class="hint">{{ __('سعر الدورة :fee ₪ لمدة :days يومًا. تتوقف التغطية في بداية يوم الانتهاء.', ['fee'=>money($s->plan->fee), 'days'=>$s->plan->days]) }}</div>
                    @if ($state === 'active')
                        <details>
                            <summary>{{ __('تجميد مؤقت') }}</summary>
                            <form action="{{ route('subscriptions.freeze', $s) }}" class="stack" method="post">@csrf<input
                                    type="hidden" name="version" value="{{ $s->version }}">
                                <p>{{ __('يبدأ التجميد اليوم وتُضاف مدته إلى نهاية التغطية. يعود الاشتراك تلقائيًا عند انتهاء المدة.') }}</p>
                                <label>{{ __('عدد الأيام (1 إلى 90)') }}<input type="number" name="days" min="1"
                                        max="90" required value="7"></label><button class="btn"><x-i
                                        name="snowflake" />{{ __('تأكيد التجميد') }}</button>
                            </form>
                        </details>
                    @elseif($state === 'frozen')
                        <form action="{{ route('subscriptions.resume', $s) }}" class="stack" method="post">@csrf<input
                                type="hidden" name="version" value="{{ $s->version }}">
                            <p>{{ __('العودة التلقائية يوم :date. العودة الآن تحتسب أيام التجميد الفعلية فقط.', ['date'=>$s->frozen_until->format('d/m/Y')]) }}</p>
                            <button class="btn"><x-i name="play" />{{ __('استئناف الآن') }}</button>
                        </form>
                    @endif
                </section>
            </div>
            <section class="card pad stack paybox">
                <h2>{{ $s->balance ? __('سداد المستحقات') : __('دفع وتجديد') }}</h2>
                @if ($s->balance || $state !== 'frozen')
                    <form action="{{ route('payments.store', $s) }}" class="stack" method="post">
                        @csrf
                        <input type="hidden" name="version" value="{{ $s->version }}"><input type="hidden"
                            name="purpose" value="{{ $s->balance ? 'settle' : 'renew' }}">
                        @if ($s->balance)
                            <div class="notice warn"><x-i name="lock-keyhole" />{{ __('التجديد متوقف حتى سداد كامل المستحقات. يمكنك تسجيل دفعة جزئية.') }}</div>
                        @else
                            <input type="hidden" name="quoted_end" value="{{ $end->toDateString() }}">
                            <div class="notice ok"><x-i name="calendar-clock"  />{{ __('عند الدفع يتجدّد الاشتراك تلقائيًا حتى') }}
                                {{ $end->format('d/m/Y') }}.
                            </div>
                        @endif
                        <div class="duo"><label>{{ __('المبلغ بالشيكل') }}<input name="amount" type="number" min="0.01"
                                    step="0.01" required max="{{ ($s->balance ?: $s->plan->fee) / 100 }}"
                                    value="{{ ($s->balance ?: $s->plan->fee) / 100 }}" @readonly(!$s->balance)></label>
                            <label>{{ __('طريقة الدفع') }}<select name="method">
                                    <option value="cash">{{ __('نقدي') }}</option>
                                    <option value="transfer">{{ __('تحويل بنكي') }}</option>
                                </select></label>
                        </div>
                        <button class="btn primary"><x-i
                                name="wallet-cards" />{{ $s->balance ? __('تسجيل السداد') : __('تأكيد الدفع والتجديد') }}</button>
                    </form>
                @else<div class="notice warn">{{ __('الاشتراك مجمّد. يُتاح التجديد عند عودة الاشتراك.') }}</div>
                @endif
            </section>
        </div>
        <section class="card history">
            <div class="pad">
                <h2>{{ __('سجل المدفوعات') }}</h2>
            </div>@include('payments.table', ['historyOwner' => $member])<x-pager :items="$payments" />
        </section>
        <div class="duo">
            <section class="card">
                <div class="pad">
                    <h2>{{ __('دورات الاشتراك') }}</h2>
                </div>
                <div class="scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('البداية') }}</th>
                                <th>{{ __('الانتهاء') }}</th>
                                <th>{{ __('السعر') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cycles as $cycle)
                                <tr>
                                    <td>{{ $cycle->starts_on->format('d/m/Y') }}</td>
                                    <td>{{ $cycle->ends_on->format('d/m/Y') }}</td>
                                    <td>{{ money($cycle->fee) }} ₪</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div><x-pager :items="$cycles" />
            </section>
            <section class="card">
                <div class="pad">
                    <h2>{{ __('سجل التجميد') }}</h2>
                </div>
                <div class="scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('البداية') }}</th>
                                <th>{{ __('العودة المقررة') }}</th>
                                <th>{{ __('عودة مبكرة') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($freezes as $freeze)
                                <tr>
                                    <td>{{ $freeze->starts_on->format('d/m/Y') }}</td>
                                    <td>{{ $freeze->until->format('d/m/Y') }}</td>
                                    <td>{{ $freeze->resumed_on?->format('d/m/Y') ?? '—' }}</td>
                                </tr>
                            @empty<tr>
                                    <td colspan="3" class="empty">{{ __('لم يُجمّد هذا الاشتراك.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div><x-pager :items="$freezes" />
            </section>
        </div>
    @endif
@endsection
