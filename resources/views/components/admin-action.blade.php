@props(['action', 'method' => 'POST', 'confirm' => null])
{{-- A button that changes data. Uses a form so the request carries a CSRF token. --}}
<form action="{{ $action }}" method="POST" style="display:inline" @if($confirm) onsubmit="return confirm('{{ $confirm }}')" @endif>
    @csrf
    @method($method)
    <button type="submit" {{ $attributes->merge(['class' => 'border-0']) }}>{{ $slot }}</button>
</form>
