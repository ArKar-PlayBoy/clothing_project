@extends('frontend.layouts.main')

@section('content')
<section class="px-6 py-12">
    <div class="max-w-7xl mx-auto">
        <a href="{{ route('orders.index') }}" class="text-luxury-silver hover:text-white mb-6 inline-block">← Back to Orders</a>
        
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="font-display text-4xl mb-2">ORDER {{ $order->order_number }}</h1>
                <p class="text-luxury-silver">{{ $order->created_at->format('F d, Y - h:i A') }}</p>
            </div>
            <span class="px-4 py-2 text-sm mt-4 md:mt-0
                @if($order->status === 'completed') bg-green-900 text-green-300
                @elseif($order->status === 'shipped') bg-blue-900 text-blue-300
                @elseif($order->status === 'processing') bg-yellow-900 text-yellow-300
                @elseif($order->status === 'paid') bg-green-900 text-green-300
                @else bg-luxury-gray text-luxury-silver @endif">
                {{ strtoupper($order->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Items -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($order->items as $item)
                    <div class="bg-luxury-charcoal p-6 flex gap-6">
                        <div class="w-24 aspect-[3/4] bg-luxury-black flex-shrink-0">
                            @if($item->product->primaryImage)
                                <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" 
                                     alt="{{ $item->product_name }}"
                                     class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg mb-1">{{ $item->product_name }}</h3>
                            @if($item->variant_name)
                                <p class="text-luxury-silver text-sm mb-2">{{ $item->variant_name }}</p>
                            @endif
                            <p class="text-luxury-silver text-sm">Qty: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-luxury-gold">${{ number_format($item->price, 2) }}</p>
                            <p class="text-luxury-silver text-sm">${{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-luxury-charcoal p-8 sticky top-24">
                    <h2 class="font-display text-xl mb-6">ORDER SUMMARY</h2>
                    
                    <div class="space-y-4 border-b border-luxury-gray pb-6 mb-6">
                        <div class="flex justify-between">
                            <span class="text-luxury-silver">Subtotal</span>
                            <span>${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-luxury-silver">Tax</span>
                            <span>${{ number_format($order->tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-luxury-silver">Shipping</span>
                            <span>${{ number_format($order->shipping_cost, 2) }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between text-xl mb-8">
                        <span>Total</span>
                        <span class="text-luxury-gold">${{ number_format($order->total, 2) }}</span>
                    </div>

                    @if($order->shipping_address)
                        <div class="border-t border-luxury-gray pt-6">
                            <h3 class="font-display text-lg mb-4">SHIPPING ADDRESS</h3>
                            <p class="text-luxury-silver text-sm whitespace-pre-line">{{ $order->shipping_address }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
