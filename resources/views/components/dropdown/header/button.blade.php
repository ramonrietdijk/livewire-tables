@props(['disabled' => false])

<button
    {{
        $attributes->merge([
            'type' => 'button',
        ])->class([
            'flex items-center gap-3 w-full text-sm px-4 py-3 border transition',
            'bg-gray-50 dark:bg-gray-700',
            'border-gray-50 dark:border-gray-700',
            'text-gray-600 dark:text-gray-300',
            'first:rounded-tl-md last:rounded-tr-md',
        ])->when($disabled, fn ($bag) => $bag->merge([
            'disabled' => '',
        ]), fn ($bag) => $bag->class([
            'cursor-pointer',
            'ring-blue-300 dark:ring-blue-400',
            'focus:outline-none focus:ring focus:z-10',
            'hover:bg-gray-100 dark:hover:bg-gray-600 active:bg-gray-100 dark:active:bg-gray-600',
            'hover:border-gray-100 dark:hover:border-gray-600 focus:border-blue-300 dark:focus:border-blue-400',
            'hover:text-gray-700 dark:hover:text-white active:text-gray-700 dark:active:text-white',
        ]))
    }}
>
    {{ $slot }}
</button>
