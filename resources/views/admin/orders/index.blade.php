@extends('frontend.layouts.main')

@section('content')
<section class="py-10 px-6">
    <div class="max-w-7xl mx-auto">
        <h1 class="font-display text-3xl mb-6 text-gray-900 dark:text-white">Orders</h1>

        <div class="overflow-x-auto bg-white dark:bg-luxury-charcoal border border-gray-200 dark:border-luxury-gray">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-black">
                    <tr class="text-left text-gray-600 dark:text-luxury-silver">
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Order #</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Created</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-luxury-gray">
                    @forelse($orders as $order)
                        <tr class="text-gray-900 dark:text-white">
                            <td class="px-4 py-3">{{ $order->id }}</td>
                            <td class="px-4 py-3">{{ $order->order_number }}</td>
                            <td class="px-4 py-3">{{ $order->user->name ?? 'Guest' }}</td>
                            <td class="px-4 py-3">${{ number_format($order->total ?? 0, 2) }}</td>
                            <td class="px-4 py-3 capitalize">{{ $order->status }}</td>
                            <td class="px-4 py-3">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="text-xs underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500 dark:text-luxury-silver">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</section>
@endsection

