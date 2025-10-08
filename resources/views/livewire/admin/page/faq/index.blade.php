<div class="space-y-6">
    {{-- Flash message --}}
    <livewire:admin.components.flash-message />

    {{--  Header --}}
    <livewire:admin.components.page-header
        title="FAQs"
        subtitle="Manage your FAQ content efficiently"
        addAction="addFaq"
        addLabel="Add FAQ">
        <div>
            <flux:input size="md" placeholder="Search FAQs..."
                class="w-full" wire:model.lazy="search" />
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-gray-100 dark:border-gray-800">
            <button type="button"
                class="text-xs text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white"
                wire:click="resetFilters">
                Clear filters
            </button>
            <button type="button"
                class="flex items-center px-3 py-1 text-xs font-medium text-white bg-slate-800 border border-transparent rounded-lg shadow-sm hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2"
                wire:click="addFaq">
                <flux:icon name="plus" class="w-4 h-4 mr-1"/>
                Add product
            </button>
        </div>
    </livewire:admin.components.page-header>

    {{-- Statistics --}}
    <livewire:admin.partials.statistic />

    {{-- FAQs Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table wire:loading.class="opacity-50 cursor-not-allowed" wire:target="search, addFaq, confirmDelete, deleteFaq">
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Question</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Answer</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Order</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection"
                        wire:click="sort('created_at')" class="px-4 py-3">Date</flux:table.heading>
                    <flux:table.heading class="px-4 py-3 text-right">Actions</flux:table.heading>
                </flux:table.row>
            </flux:table.head>

            <flux:table.body>
                @forelse ($faqs as $faq)
                    <flux:table.row :key="$faq->id"
                        class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-200">
                        
                        {{-- Number --}}
                        <flux:table.cell>
                            {{ ($faqs->currentPage() - 1) * $faqs->perPage() + $loop->iteration }}
                        </flux:table.cell>

                        {{-- Question --}}
                        <flux:table.cell class="font-medium text-gray-900 dark:text-gray-200">
                            {{ Str::limit($faq->question, 50) }}
                        </flux:table.cell>

                        {{-- Answer --}}
                        <flux:table.cell class="text-gray-600 dark:text-gray-400">
                            {{ Str::limit($faq->answer, 100) }}
                        </flux:table.cell>

                        {{-- Order --}}
                        <flux:table.cell>
                            {{ $faq->order }}
                        </flux:table.cell>

                        {{-- Date --}}
                        <flux:table.cell class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $faq->created_at->format('Y-m-d') }}
                        </flux:table.cell>

                        {{-- Actions --}}
                        <flux:table.cell>
                            <div class="flex justify-end">
                                <x-admin.components.action-dropdown>
                                    <flux:menu.item href="{{ route('admin.faqs.edit', $faq) }}" icon="pencil">
                                        Edit
                                    </flux:menu.item>
                                    <flux:menu.item as="button" wire:click="confirmDelete({{ $faq->id }})" icon="trash">
                                        Delete
                                    </flux:menu.item>
                                </x-admin.components.action-dropdown>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <livewire:admin.components.empty-state
                        icon="archive-box"
                        title="No FAQs found"
                        message="Get started by creating your first FAQ."
                        action="addFaq"
                        actionLabel="Add FAQ"
                        colspan="6" />
                @endforelse
            </flux:table.body>
        </flux:table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $faqs->links() }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <x-admin.components.delete-modal
        model="confirmingDelete"
        itemType="FAQ"
        deleteAction="deleteFaq" />
</div>
