@props([
    'value' => '',
    'selected' => false,
    'disabled' => false
])

<option {{ $attributes->merge([
    'value' => $value,
    'selected' => $selected,
    'disabled' => $disabled,
    'class' => 'block w-full px-3 py-2 text-sm text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50 disabled:cursor-not-allowed',
]) }}>
    {{ $slot }}
</option>
