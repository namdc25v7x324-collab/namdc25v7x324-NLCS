@php
    $type = $type ?? 'text';
    $required = $required ?? false;
@endphp

<div class="{{ $class ?? 'mb-3' }}">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" class="form-control"
            rows="{{ $rows ?? 3 }}"
            @if (isset($max)) maxlength="{{ $max }}" @endif
            @required($required)>{{ old($name, $value ?? '') }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" class="form-control"
            @if ($type !== 'password' && $type !== 'file')
                value="{{ old($name, $value ?? '') }}"
            @endif
            @if (isset($autocomplete)) autocomplete="{{ $autocomplete }}" @endif
            @if (isset($accept)) accept="{{ $accept }}" @endif
            @if (isset($min)) min="{{ $min }}" @endif
            @if (isset($max) && $type === 'number')
                max="{{ $max }}"
            @elseif (isset($max))
                maxlength="{{ $max }}"
            @endif
            @required($required)>
    @endif
</div>
