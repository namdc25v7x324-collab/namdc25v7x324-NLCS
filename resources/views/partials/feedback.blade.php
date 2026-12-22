@if (session('notice'))
    <div class="alert alert-success" role="status">{{ session('notice') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        @if ($errors->count() === 1)
            {{ $errors->first() }}
        @else
            <ul class="mb-0">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
    </div>
@endif
