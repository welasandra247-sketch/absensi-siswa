@props(['header'])

<x-layouts.app>
    @if (isset($header))
        <div class="mb-4">
            {{ $header }}
        </div>
    @endif

    {{ $slot }}
</x-layouts.app>
