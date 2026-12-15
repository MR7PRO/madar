<div class="scroll">
    <table class="mobile-rows payrows">
        <thead>
            <tr>
                <th>{{ __('المشترك') }}</th>
                <th>{{ __('العملية') }}</th>
                <th>{{ __('طريقة الدفع') }}</th>
                <th>{{ __('التاريخ') }}</th>
                <th>{{ __('المبلغ') }}</th>
                <th>{{ __('الوصل') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td><x-person :member="$historyOwner ?? $payment->cycle->subscription->member" /></td>
                    <td><span class="tag {{ $payment->purpose }}">{{ __($payment::PURPOSES[$payment->purpose]) }}</span></td>
                    <td>{{ __($payment::METHODS[$payment->method]) }}</td>
                    <td dir="ltr">{{ $payment->created_at->format('d/m/Y') }}</td>
                    <td><b>{{ money($payment->amount) }} ₪</b></td>
                    <td><a class="link" href="{{ route('payments.show', $payment) }}"><x-i
                                name="receipt-text" /><bdi>#{{ $payment->id }}</bdi></a></td>
                </tr>
            @empty<tr>
                    <td colspan="6" class="empty">{{ __('لا توجد مدفوعات مطابقة.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
