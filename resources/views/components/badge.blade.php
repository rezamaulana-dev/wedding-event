@props(['tone' => 'neutral', 'icon' => null])

<span {{ $attributes->merge(['class' => 'badge-'.$tone]) }}>
    @if ($icon)
        <x-icon :name="$icon" class="h-3 w-3" />
    @endif
    {{ $slot }}
</span>
