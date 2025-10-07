<flux:dropdown position="bottom" align="end">
    <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" />
    <flux:menu>
        {{ $slot ?? '' }}
    </flux:menu>
</flux:dropdown>
