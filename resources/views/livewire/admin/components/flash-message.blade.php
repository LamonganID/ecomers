<div>
    @if (session()->has('message'))
        <flux:alert type="success" class="shadow-sm max-w-50">
            <flux:icon name="check-circle" class="w-5 h-5 text-green-500" />
            {{ session('message') }}
        </flux:alert>
    @endif
</div>
