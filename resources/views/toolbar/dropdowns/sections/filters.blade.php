@php($filters = $this->resolveFilters())

<x-livewire-table::dropdown.section section="filters">
    <x-livewire-table::dropdown.header :label="__('Filters')" icon="chevron-left" navigate="configuration">
        @if($this->canClearFilters())
            <x-livewire-table::dropdown.header.button
                :title="__('Reset the filters')"
                :aria-label="__('Reset the filters')"
                wire:click="clearFilters"
                class="w-auto!"
            >
                <x-livewire-table::icon class="text-gray-500 dark:text-gray-400 size-5 transition" icon="backspace" />
            </x-livewire-table::dropdown.header.button>
        @endif
    </x-livewire-table::dropdown.header>
    <x-livewire-table::dropdown.content>
        @foreach($filters as $filter)
            <div wire:key="{{ $filter->code() }}" class="transition">
                {{ $filter->render() }}
            </div>
        @endforeach
        <x-livewire-table::dropdown.footer>
            @lang('Enable filters to narrow down your results.')
        </x-livewire-table::dropdown.footer>
    </x-livewire-table::dropdown.content>
</x-livewire-table::dropdown.section>
