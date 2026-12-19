@props(['name'])
<svg {{ $attributes->class(['ic']) }} aria-hidden="true" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><use href="{{ asset('hub/icons.svg') }}#{{ $name }}"/></svg>
