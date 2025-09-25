@props([
    'paginate' => null,
    'striped' => false,
    'hover' => true
])

@php
    $baseClasses = 'min-w-full divide-y divide-gray-200 dark:divide-gray-700';
    $tableClasses = $striped ? $baseClasses . ' table-striped' : $baseClasses;
    $tableClasses = $hover ? $tableClasses . ' table-hover' : $tableClasses;
@endphp

<div class="overflow-x-auto bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
    <table {{ $attributes->merge(['class' => $tableClasses]) }}>
        {{ $columns ?? '' }}

        {{ $rows ?? '' }}
    </table>

    @if($paginate)
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $paginate }}
        </div>
    @endif
</div>

<style>
.table-striped tbody tr:nth-child(even) {
    background-color: #f9fafb;
}

.dark .table-striped tbody tr:nth-child(even) {
    background-color: #1f2937;
}

.table-hover tbody tr:hover {
    background-color: #f3f4f6;
}

.dark .table-hover tbody tr:hover {
    background-color: #374151;
}
</style>
