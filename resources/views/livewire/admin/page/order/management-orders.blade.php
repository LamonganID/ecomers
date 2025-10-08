<div class="space-y-6">
    {{-- Flash message --}}
    <livewire:admin.components.flash-message />

    {{--  Header --}}
    <livewire:admin.components.page-header
        title="Orders"
        subtitle="Manage customer orders and statuses">
        <div>
            <flux:input size="md" placeholder="Search by customer name or order ID..."
                class="w-full" wire:model.lazy="search" />
        </div>
        <div>
            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Status</label>
            <select
                class="w-full border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 focus:ring-2 focus:ring-sky-500 focus:outline-none transition"
                wire:model.lazy="statusFilter">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-gray-100 dark:border-gray-800">
            <button type="button"
                class="text-xs text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white"
                wire:click="resetFilters">
                Clear filters
            </button>
        </div>
    </livewire:admin.components.page-header>

    {{-- Statistics --}}
    <livewire:admin.partials.statistic />

    {{-- Orders Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table wire:loading.class="opacity-50 cursor-not-allowed">
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Customer</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection"
                        wire:click="sort('created_at')" class="px-4 py-3">Date</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'status'" :direction="$sortDirection"
                        wire:click="sort('status')" class="px-4 py-3">Status</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'total_amount'" :direction="$sortDirection"
                        wire:click="sort('total_amount')" class="px-4 py-3">Amount</flux:table.heading>
                    <flux:table.heading class="px-4 py-3 text-right">Actions</flux:table.heading>
                </flux:table.row>
            </flux:table.head>

            <flux:table.body>
                @forelse ($orders as $order)
                    <flux:table.row :key="$order->id" class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        {{-- Number --}}
                        <flux:table.cell>
                            {{ ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration }}
                        </flux:table.cell>

                        {{-- Customer --}}
                        <flux:table.cell class="flex items-center gap-3">
                            <flux:avatar size="xs" src="{{ $order->user->avatar ?? '' }}" />
                            <span class="font-medium text-gray-800 dark:text-gray-200">
                                {{ $order->user->name ?? '-' }}
                            </span>
                        </flux:table.cell>

                        {{-- Date --}}
                        <flux:table.cell class="whitespace-nowrap text-gray-600 dark:text-gray-400">
                            {{ $order->created_at->format('d M Y') }}
                        </flux:table.cell>

                        {{-- Status --}}
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$this->getStatusColor($order->status)">
                                {{ ucfirst($order->status) }}
                            </flux:badge>

                            <flux:select class="mt-1 w-36"
                                wire:change="updateStatus({{ $order->id }}, $event.target.value)">
                                <flux:select.option value="pending" :selected="$order->status === 'pending'">Pending</flux:select.option>
                                <flux:select.option value="processing" :selected="$order->status === 'processing'">Processing</flux:select.option>
                                <flux:select.option value="shipped" :selected="$order->status === 'shipped'">Shipped</flux:select.option>
                                <flux:select.option value="delivered" :selected="$order->status === 'delivered'">Delivered</flux:select.option>
                                <flux:select.option value="cancelled" :selected="$order->status === 'cancelled'">Cancelled</flux:select.option>
                            </flux:select>
                        </flux:table.cell>

                        {{-- Amount --}}
                        <flux:table.cell variant="strong" class="text-gray-800 dark:text-gray-100">
                            Rp.{{ number_format($order->total_amount, 2) }}
                        </flux:table.cell>

                        {{-- Actions --}}
                        <flux:table.cell class="text-right">
                            <div class="flex justify-end gap-2">
                                <flux:button variant="primary" color="sky" size="sm"
                                    wire:click="showDetails({{ $order->id }})" aria-label="View Order">
                                    <flux:icon name="eye" class="w-4 h-4" />
                                </flux:button>
                                <flux:button variant="danger" size="sm"
                                    wire:click="confirmDelete({{ $order->id }})">
                                    <flux:icon name="trash" class="w-4 h-4" />
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <livewire:admin.components.empty-state
                        icon="archive-box"
                        title="No orders found"
                        message="No orders have been placed yet."
                        colspan="6" />
                @endforelse
            </flux:table.body>
        </flux:table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $orders->links() }}
    </div>

    <!-- Order Details Modal -->
    <flux:modal wire:model="showModal" max-width="4xl">
        @if ($selectedOrder)
            <div class="space-y-6">
                {{-- Header --}}
                <div class="flex items-center justify-between border-b pb-3">
                    <flux:heading size="xl" class="text-gray-800 dark:text-gray-100">
                        Order #{{ $selectedOrder->id }}
                    </flux:heading>
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $selectedOrder->created_at->format('d M Y H:i') }}
                    </span>
                </div>

                {{-- Customer & Payment Info --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm">
                        <flux:heading size="md" class="mb-2"><flux:icon name="user" class="w-4 h-4 mr-2" /> Customer</flux:heading>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Name:</strong> {{ $selectedOrder->user->name ?? '-' }}</p>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Email:</strong> {{ $selectedOrder->user->email ?? '-' }}</p>
                    </div>

                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm">
                        <flux:heading size="md" class="mb-2"><flux:icon name="credit-card" class="w-4 h-4 mr-2" /> Payment</flux:heading>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Status:</strong> {{ ucfirst($selectedOrder->payment->status ?? 'N/A') }}</p>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Amount:</strong> Rp.{{ number_format($selectedOrder->total_amount, 2) }}</p>
                    </div>
                </div>

                {{-- Status Update --}}
                <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm">
                    <flux:heading size="md" class="mb-2"><flux:icon name="pencil" class="w-4 h-4 mr-2" /> Update Status</flux:heading>
                    <div class="flex items-center gap-3">
                        <select wire:model="newStatus"
                            class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-900 focus:ring-2 focus:ring-blue-500">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <flux:button variant="primary"
                            wire:click="updateStatus({{ $selectedOrder->id }}, '{{ $newStatus }}')">
                            Update
                        </flux:button>
                    </div>
                </div>

                {{-- Order Items --}}
                <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm">
                    <flux:heading size="md" class="mb-3"><flux:icon name="shopping-cart" class="w-4 h-4 mr-2" /> Order Items</flux:heading>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2">Product</th>
                                    <th class="px-4 py-2">Quantity</th>
                                    <th class="px-4 py-2">Price</th>
                                    <th class="px-4 py-2">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selectedOrder->orderItems as $item)
                                    <tr class="border-b dark:border-gray-600">
                                        <td class="px-4 py-2">{{ $item->product->name ?? 'Unknown Product' }}</td>
                                        <td class="px-4 py-2">{{ $item->quantity }}</td>
                                        <td class="px-4 py-2">Rp.{{ number_format($item->price, 2) }}</td>
                                        <td class="px-4 py-2">Rp.{{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-right font-bold">Total:</td>
                                    <td class="px-4 py-2 font-bold">
                                        Rp.{{ number_format($selectedOrder->total_amount, 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button wire:click="closeDetails"
                        class="px-4 py-2 bg-gray-300 dark:bg-gray-700 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                        Close
                    </button>
                </div>
            </div>
        @endif
    </flux:modal>

    {{-- Delete Confirmation Modal --}}
    <x-admin.components.delete-modal
        model="confirmingDelete"
        itemType="order"
        deleteAction="deleteOrder" />
</div>
