@extends('frontend.layouts.main')

@section('content')
<section class="py-10 px-6">
    <div class="max-w-5xl mx-auto space-y-8">
        <div class="flex items-center justify-between">
            <h1 class="font-display text-3xl text-gray-900 dark:text-white">
                Order #{{ $order->order_number ?? $order->id }}
            </h1>
            @can('updateStatus', $order)
                <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="flex items-center gap-3">
                    @csrf
                    @method('PATCH')
                    <select name="status"
                            class="bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-sm text-gray-900 dark:text-white">
                        @foreach(['pending','paid','processing','shipped','completed','cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="bg-luxury-gold text-luxury-black px-4 py-2 text-sm tracking-wide">
                        Update Status
                    </button>
                </form>
            @endcan
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-4">
                <h2 class="font-semibold text-lg text-gray-900 dark:text-white">Items</h2>
                <div class="bg-white dark:bg-luxury-charcoal border border-gray-200 dark:border-luxury-gray">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-black">
                            <tr class="text-left text-gray-600 dark:text-luxury-silver">
                                <th class="px-4 py-3">Product</th>
                                <th class="px-4 py-3">Variant</th>
                                <th class="px-4 py-3">Qty</th>
                                <th class="px-4 py-3">Price</th>
                                <th class="px-4 py-3">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-luxury-gray">
                            @foreach($order->items as $item)
                                <tr class="text-gray-900 dark:text-white">
                                    <td class="px-4 py-3">
                                        {{ $item->product->name ?? 'Unknown' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->variant->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-4 py-3">
                                        ${{ number_format($item->price ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        ${{ number_format(($item->price ?? 0) * $item->quantity, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-white dark:bg-luxury-charcoal border border-gray-200 dark:border-luxury-gray p-4">
                    <h2 class="font-semibold mb-3 text-gray-900 dark:text-white">Customer</h2>
                    <p class="text-sm text-gray-900 dark:text-white">
                        {{ $order->user->name ?? 'Guest' }}<br>
                        {{ $order->user->email ?? '' }}
                    </p>
                </div>

                <div class="bg-white dark:bg-luxury-charcoal border border-gray-200 dark:border-luxury-gray p-4">
                    <h2 class="font-semibold mb-3 text-gray-900 dark:text-white">Payment</h2>
                    <p class="text-sm text-gray-900 dark:text-white">
                        Status: {{ $order->payment->status ?? 'n/a' }}<br>
                        Method: {{ $order->payment->method ?? 'n/a' }}
                    </p>
                </div>

                <div class="bg-white dark:bg-luxury-charcoal border border-gray-200 dark:border-luxury-gray p-4">
                    <h2 class="font-semibold mb-3 text-gray-900 dark:text-white">Totals</h2>
                    <p class="text-sm text-gray-900 dark:text-white">
                        Subtotal: ${{ number_format($order->subtotal ?? $order->total ?? 0, 2) }}<br>
                        Total: ${{ number_format($order->total ?? 0, 2) }}
                    </p>
                </div>
            </div>
        </div>

        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-600 dark:text-luxury-silver underline">
                ← Back to orders
            </a>
        </div>
    </div>
</section>
@endsection

