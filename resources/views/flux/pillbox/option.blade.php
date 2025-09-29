@props([
    'value' => '',
    'selected' => false,
    'disabled' => false
])

<ui-option {{ $attributes->merge([
    'value' => $value,
    'selected' => $selected,
    'disabled' => $disabled,
    'class' => 'dark:bg-neutral-800 dark:text-neutral-100'
]) }}>
    {{ $slot }}
</ui-option>
