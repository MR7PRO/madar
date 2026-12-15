@if (session('success'))
    <div class="notice ok" role="status">
        <x-i name="circle-check" />{{ session('success') }}
    </div>
@endif
@if ($errors->any())
    <div class="notice danger" role="alert" tabindex="-1"><x-i name="circle-alert" />
        <div>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
@endif
