@props([
    'key' => null
])

<tr {{ $attributes->merge([
    'class' => 'hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150'
]) }}>
    {{ $slot }}
</tr>
