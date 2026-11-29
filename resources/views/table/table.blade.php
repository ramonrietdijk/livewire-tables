@php($columns = $this->resolveColumns()->findMany($this->columns))
@php($isReordering = $this->isReordering())
@php($canSelect = $this->canSelect())

<x-livewire-table::table x-data="{ selected: $wire.entangle('selected') }">
    @if($columns->isNotEmpty())
        <x-livewire-table::table.thead>
            <x-livewire-table::table.tr>
                @if($canSelect)
                    <x-livewire-table::table.th class="px-3">
                        <x-livewire-table::form.checkbox wire:model.live="selectedPage" />
                    </x-livewire-table::table.th>
                @endif
                @foreach($columns as $column)
                    <x-livewire-table::table.th wire:key="{{ $column->code() }}">
                        {{ $column->renderHeader() }}
                    </x-livewire-table::table.th>
                @endforeach
            </x-livewire-table::table.tr>
            @if($this->canSearch())
                <x-livewire-table::table.tr>
                    @if($canSelect)
                        <x-livewire-table::table.td />
                    @endif
                    @foreach($columns as $column)
                        <x-livewire-table::table.td wire:key="{{ $column->code() }}">
                            @if($column->isSearchable())
                                {{ $column->renderSearch() }}
                            @endif
                        </x-livewire-table::table.td>
                    @endforeach
                </x-livewire-table::table.td>
            @endif
        </x-livewire-table::table.thead>
    @endif

    <x-livewire-table::table.tbody>
        @if($columns->isEmpty())
            <x-livewire-table::table.tr class="bg-gray-50 dark:bg-gray-700 transition">
                <x-livewire-table::table.td>
                    <x-livewire-table::table.message>
                        @lang('Select at least one column')
                    </x-livewire-table::table.message>
                </x-livewire-table::table.td>
            </x-livewire-table::table.tr>
        @elseif($this->deferLoading && ! $this->initialized)
            @for($i = 0; $i < $this->perPage(); $i++)
                <x-livewire-table::table.tr
                    wire:key="placeholder-{{ $i }}"
                    class="bg-gray-100 dark:bg-gray-800 odd:bg-gray-50 dark:odd:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition motion-safe:animate-pulse"
                >
                    @if($canSelect)
                        <x-livewire-table::table.td class="px-3">
                            <x-livewire-table::form.checkbox disabled />
                        </x-livewire-table::table.td>
                    @endif
                    @foreach($columns as $column)
                        <td wire:key="{{ $column->code() }}">
                            <div class="px-3 py-2">
                                <span class="block w-full rounded-full min-w-8 h-2 my-2 bg-gray-300 dark:bg-gray-500 transition"></span>
                            </div>
                        </td>
                    @endforeach
                </x-livewire-table::table.tr>
            @endfor
        @else
            @forelse($paginator->items() as $item)
                @php($modelKey = $this->getModelKey($item))
                @php($link = $this->link($item))
                <tr
                    x-data="LivewireTableRow(@js(['item' => (string) $modelKey]), $wire)"
                    x-bind:class="~selected.indexOf(item)
                        ? 'bg-blue-100 dark:bg-blue-900 hover:bg-blue-200 dark:hover:bg-blue-800 transition'
                        : 'bg-gray-100 dark:bg-gray-800 odd:bg-gray-50 dark:odd:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition'
                    "
                    wire:key="row-{{ $modelKey }}"

                    @if($isReordering)
                        draggable="true"
                        x-on:dragstart="dragstart"
                        x-on:dragover.prevent=""
                        x-on:drop="drop"
                    @endif
                >
                    @if($canSelect)
                        <x-livewire-table::table.td class="px-3">
                            <x-livewire-table::form.checkbox x-ref="checkbox" wire:model="selected" value="{{ $modelKey }}" />
                        </x-livewire-table::table.td>
                    @endif
                    @foreach($columns as $column)
                        @php($isClickable = $column->isClickable())
                        <td
                            wire:key="{{ $column->code() }}"
                            @class([
                                'group/column relative' => true,
                                'select-none cursor-pointer' => $isClickable || $isReordering,
                            ])
                            @if($isClickable && ! $isReordering)
                                @if($link !== null)
                                    @if($this->useNavigate)
                                        x-on:click.prevent="Livewire.navigate(@js($link))"
                                    @else
                                        x-on:click.prevent="window.location.href = @js($link)"
                                    @endif
                                @elseif($canSelect)
                                    x-on:click="$refs.checkbox.click()"
                                @endif
                            @endif
                        >
                            @includeWhen($column->isCopyable(), 'livewire-table::columns.buttons.copy')
                            <div x-ref="content">
                                {{ $column->render($item) }}
                            </div>
                        </td>
                    @endforeach
                </tr>
            @empty
                <x-livewire-table::table.tr class="bg-gray-50 dark:bg-gray-700 transition">
                    <x-livewire-table::table.td colspan="{{ $columns->count() + 1 }}">
                        <x-livewire-table::table.message>
                            @lang('No results')
                        </x-livewire-table::table.message>
                    </x-livewire-table::table.td>
                </x-livewire-table::table.tr>
            @endforelse
        @endif
    </x-livewire-table::table.tbody>

    @if($columns->isNotEmpty())
        <x-livewire-table::table.tfoot>
            <x-livewire-table::table.tr>
                @if($canSelect)
                    <x-livewire-table::table.th />
                @endif
                @foreach($columns as $column)
                    <x-livewire-table::table.th wire:key="{{ $column->code() }}">
                        {{ $column->renderFooter() }}
                    </x-livewire-table::table.th>
                @endforeach
            </x-livewire-table::table.tr>
        </x-livewire-table::table.tfoot>
    @endif
</x-livewire-table::table>
