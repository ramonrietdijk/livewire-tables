@php($columns = $this->resolveColumns())

<x-livewire-table::dropdown.section section="columns">
    <x-livewire-table::dropdown.header :label="__('Columns')" icon="chevron-left" navigate="configuration">
        @if($this->canSelectAllColumns())
            <x-livewire-table::dropdown.header.button
                :title="__('Select all columns')"
                :aria-label="__('Select all columns')"
                wire:click="selectAllColumns(true)"
                class="w-auto!"
            >
                <x-livewire-table::icon class="text-gray-500 dark:text-gray-400 size-5 transition" icon="list-bullet" />
            </x-livewire-table::dropdown.header.button>
        @else
            <x-livewire-table::dropdown.header.button
                :title="__('Deselect all columns')"
                :aria-label="__('Deselect all columns')"
                wire:click="selectAllColumns(false)"
                class="w-auto!"
            >
                <x-livewire-table::icon class="text-gray-500 dark:text-gray-400 size-5 transition" icon="list-bullet" />
            </x-livewire-table::dropdown.header.button>
        @endif
    </x-livewire-table::dropdown.header>
    <x-livewire-table::dropdown.content>
        <x-livewire-table::dropdown.menu>
            @foreach($columns as $column)
                <li wire:key="{{ $column->code() }}">
                    <label
                        x-data="LivewireTableColumn(@js(['code' => $column->code()]), $wire)"
                        class="flex items-center gap-2 px-4 py-1 cursor-grab text-gray-700 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                        draggable="true"
                        x-on:dragstart="dragstart"
                        x-on:dragover.prevent=""
                        x-on:drop="drop"
                    >
                        <x-livewire-table::form.checkbox value="{{ $column->code() }}" wire:model.live="columns" />
                        <span class="flex-1 truncate" title="{{ $column->label() }}">{{ $column->label() }}</span>
                        <x-livewire-table::icon class="size-5" icon="arrows-up-down" />
                    </label>
                </li>
            @endforeach
        </x-livewire-table::dropdown.menu>
        <x-livewire-table::dropdown.footer>
            @lang('Select the columns you want to see. Drag them to change order.')
        </x-livewire-table::dropdown.footer>
    </x-livewire-table::dropdown.content>
</x-livewire-table::dropdown.section>
