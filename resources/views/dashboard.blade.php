@extends('layout')
@section('title', __('نظرة عامة'))
@section('content')
    <div class="heading">
        <div>
            <h1>{{ __('أهلًا، :name', ['name'=>explode(' ', auth()->user()->name)[0]]) }}</h1>
            <p>{{ __('إليك حركة المساحة وأولويات المتابعة اليوم.') }}</p>
        </div>
        <a class="btn" href="{{ route('subscriptions.index', ['status' => 'soon']) }}"><x-i name="calendar-clock" />{{ __('تنتهي خلال أسبوع') }} <b class="count">{{ $soon }}</b></a>
    </div>
    <div class="stats">
        <section class="pulse card">
            <div class="income">
                <span class="trajectory" aria-hidden="true"><i></i></span>
                <div class="stathead"><x-i name="wallet-cards" />{{ __('مقبوضات الشهر') }} · {{ $asOf->locale(app()->getLocale())->translatedFormat('F') }}</div>
                <strong><bdi>{{ money($income) }}</bdi> <em>₪</em></strong>
                <a href="{{ route('payments.index') }}">{{ __('سجل المدفوعات') }} <x-i name="arrow-left" /></a>
            </div>
            <div class="balances">
                <a href="{{ route('members.index') }}">{{ __('المشتركون') }}<b>{{ $total }}</b></a>
                <a href="{{ route('subscriptions.index', ['status'=>'active']) }}">{{ __('الاشتراكات النشطة') }}<b>{{ $counts['active'] }}</b></a>
                <a href="{{ route('subscriptions.index', ['status'=>'due']) }}">{{ __('المستحقات') }}<b><bdi>{{ money($debt) }}</bdi> ₪</b></a>
            </div>
        </section>
        <section class="card follow pad">
            <h2><x-i name="orbit" />{{ __('قائمة المتابعة') }}</h2>
            <div class="queues">
                @foreach(['due'=>['مستحقات',$due], 'soon'=>['تنتهي قريبًا',$soon], 'frozen'=>['مجمّدة',$counts['frozen']]] as $key=>[$label,$count])
                    <a href="{{ route('home', ['range'=>$range,'queue'=>$key]) }}" @if($queue===$key) aria-current="true" @endif>{{ __($label) }} <b>{{ $count }}</b></a>
                @endforeach
            </div>
            @forelse($preview as $item)
                <div class="between followrow">
                    <x-person :member="$item->member" />
                    <bdi>{{ match ($queue) {
                        'due' => money($item->balance).' ₪',
                        'soon' => $item->ends_on->format('d/m/Y'),
                        'frozen' => __('عودة').' '.$item->frozen_until->format('d/m/Y')
                    } }}</bdi>
                </div>
            @empty
                <p>{{ __('لا توجد حالات للمتابعة في هذه القائمة.') }}</p>
            @endforelse
            <a class="link" href="{{ route('subscriptions.index', ['status'=>$queue]) }}">{{ __('عرض القائمة كاملة') }} <x-i name="arrow-left" /></a>
        </section>
    </div>
    <div class="charts">
        <section class="card pad revenue">
            <div class="between">
                <h2>{{ __('حركة المقبوضات') }}</h2>
                <form action="{{ route('home') }}">@if(request()->filled('queue'))<input type="hidden" name="queue" value="{{ $queue }}">@endif
                    <select name="range"  aria-label="{{ __('فترة الرسم') }}" data-submit>
                        @foreach ([7, 14, 30] as $n)
                            <option value="{{ $n }}" @selected($range === $n)>{{ __('آخر :n يوم', ['n'=>$n]) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="sum"><bdi>{{ money(array_sum($series)) }}</bdi> ₪</div>
            @php
                $max = max(10000, ceil(max($series) / 10000) * 10000);
                $points = [];
                foreach (array_values($series) as $i => $v) {
                    $points[] = [($i * 600) / ($range - 1), 160 - (160 * $v) / $max];
                }
                $line = 'M0 ' . $points[0][1];
                for ($i = 1; $i < $range; $i++) {
                    [$x, $y] = $points[$i];
                    [$a, $b] = $points[$i - 1];
                    $mid = ($a + $x) / 2;
                    $line .= " C$mid $b $mid $y $x $y";
                }
            @endphp
            <div class="chart" dir="ltr">
                @for ($i = 0; $i <= 4; $i++)
                    <div class="gridline" style="top:{{ $i * 25 }}%"><span>{{ money((int) (($max * (4 - $i)) / 4)) }}</span>
                    </div>
                @endfor
                <svg viewBox="0 0 600 160" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="fill" x1="0" x2="0" y1="0" y2="1">
                            <stop stop-color="var(--plot)" stop-opacity=".28" />
                            <stop offset="1" stop-color="var(--plot)" stop-opacity=".015" />
                        </linearGradient>
                    </defs>
                    <path d="{{ $line }} L600 160 L0 160Z" fill="url(#fill)" />
                    <path d="{{ $line }}" stroke="var(--plot)" stroke-width="3" fill="none"
                        vector-effect="non-scaling-stroke" />
                </svg>
                @foreach ($series as $date => $v)
                    <span tabindex="0" class="dot"
                        style="left:{{ $points[$loop->index][0] / 6 }}%;top:{{ $points[$loop->index][1] / 1.6 }}%"
                        data-tip="{{ $date }} · {{ money($v) }} ₪"
                        aria-label="{{ $date }} · {{ money($v) }} ₪"></span>
                    @if ($loop->first || $loop->last || ($loop->index % ceil($range / 6) === 0 && $loop->remaining > 1))
                        <small style="left:{{ $points[$loop->index][0] / 6 }}%">{{ $date }}</small>
                    @endif
                @endforeach
            </div>
        </section>
        <section class="card pad distribution">
            <h2>{{ __('حالة الاشتراكات') }}</h2>
            @php($all = array_sum($counts))
            <div class="ring"><svg viewBox="0 0 120 120" aria-hidden="true">
                    <circle r="51" cx="60" cy="60" stroke="#f1f1f7" />
                    @php($offset = 0)
                    @foreach ($counts as $state => $num)
                        @php($part = ($num / max(1, $all)) * 100)
                        @if ($num)
                            <circle class="{{ $state }}" r="51" cx="60" cy="60" pathLength="100"
                                stroke-dasharray="{{ max(0.1, $part - ($part < 100 ? 1 : 0)) }} 100"
                                stroke-dashoffset="{{ -$offset }}" />
                        @endif
                        @php($offset += $part)
                    @endforeach
                </svg>
                <div><strong>{{ $all }}</strong><small>{{ __('اشتراك') }}</small></div>
            </div>
            <div class="legend">
                @foreach ($counts as $state => $num)
                    <a href="{{ route('subscriptions.index', ['status' => $state]) }}"><span
                            class="key {{ $state }}"></span>{{ __(\App\Models\Subscription::STATES[$state]) }}<b>{{ $num }}</b></a>
                @endforeach
            </div>
        </section>
    </div>
    <section class="card">
        <div class="between pad">
            <h2>{{ __('أحدث المدفوعات') }}</h2><a class="link" href="{{ route('payments.index') }}">{{ __('عرض الكل') }} <x-i
                    name="arrow-left" /></a>
        </div>
        @include('payments.table', ['payments' => $latest])
    </section>
@endsection
