<flux:container>
    <div class="mb-6">
        <flux:heading size="lg">Order Management</flux:heading>
    </div>

    <div class="mb-4 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <flux:input wire:model.live="search" placeholder="Search by customer name or order ID..." />
        </div>
        <div class="w-full sm:w-48">
            <flux:select wire:model.live="statusFilter" placeholder="All Statuses">
                <flux:option value="">All Statuses</flux:option>
                <flux:option value="pending">Pending</flux:option>
                <flux:option value="processing">Processing</flux:option>
                <flux:option value="shipped">Shipped</flux:option>
                <flux:option value="delivered">Delivered</flux:option>
                <flux:option value="cancelled">Cancelled</flux:option>
            </flux:select>
        </div>
    </div>

    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($orders as $order)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">#{{ $order->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $order->user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <flux:badge :color="$this->getStatusColor($order->status)">
                            {{ ucfirst($order->status) }}
                        </flux:badge>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">${{ number_format($order->total_amount, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <flux:button wire:click="showDetails({{ $order->id }})" variant="ghost" size="sm">
                                View
                            </flux:button>
                            <select wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                                    class="text-xs rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

    <!-- Order Details Modal -->
    <div x-show="showModal" x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showModal" x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                                Order Details #{{ $selectedOrder?->id ?? '' }}
                            </h3>
                            <div class="mt-4 space-y-4">
                                @if($selectedOrder)
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Customer Information</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Name: {{ $selectedOrder->user->name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Email: {{ $selectedOrder->user->email }}</p>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Order Information</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Status: <flux:badge :color="$this->getStatusColor($selectedOrder->status)">{{ ucfirst($selectedOrder->status) }}</flux:badge></p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Total: ${{ number_format($selectedOrder->total_amount, 2) }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Shipping: {{ $selectedOrder->shipping_method }} (${{ number_format($selectedOrder->shipping_cost, 2) }})</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Date: {{ $selectedOrder->created_at->format('M d, Y H:i') }}</p>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Items</h4>
                                    <div class="space-y-2">
                                        @foreach($selectedOrder->orderItems as $item)
                                        <div class="flex justify-between text-sm">
                                            <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                                            <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                @if($selectedOrder->payment)
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Payment</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Method: {{ $selectedOrder->payment->payment_method }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Status: {{ $selectedOrder->payment->status }}</p>
                                </div>
                                @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <flux:button wire:click="closeDetails" variant="primary" size="sm">
                        Close
                    </flux:button>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif
</flux:container>
