@use('Illuminate\Support\Js')
@use('Illuminate\View\ComponentAttributeBag')

@props(['label', 'icon', 'navigate' => null])

<header class="flex items-center border-b border-gray-200 dark:border-gray-700 transition">
    <x-livewire-table::dropdown.header.button
        :attributes="(new ComponentAttributeBag([
            'disabled' => $navigate === null,
        ]))->when($navigate, fn ($bag) => $bag->merge([
            'x-data' => Js::from(['navigate' => $navigate]),
            'x-on:click' => 'current = navigate',
        ]))"
    >
        <x-livewire-table::icon class="text-gray-500 dark:text-gray-400 size-5 transition" :icon="$icon" />
        <span>{{ $label }}</span>
    </x-livewire-table::dropdown.header.button>
    {{ $slot }}
</header>
