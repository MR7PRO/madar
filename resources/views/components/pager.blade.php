@if ($items->hasPages())
    <div class="pager">
        <span>{{ __('صفحة :page من :last', ['page'=>$items->currentPage(), 'last'=>$items->lastPage()]) }}</span>
        <div class="flex">
            @if ($items->previousPageUrl())
                <a class="btn" href="{{ $items->previousPageUrl() }}">{{ __('السابق') }}</a>
            @endif
            @if ($items->nextPageUrl())
                <a class="btn" href="{{ $items->nextPageUrl() }}">{{ __('التالي') }} <x-i name="chevron-left" /></a>
            @endif
        </div>
    </div>
@endif
