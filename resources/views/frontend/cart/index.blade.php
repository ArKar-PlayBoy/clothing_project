@extends('frontend.layouts.main')

@section('content')
<div class="bg-black min-h-screen py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="mb-32 text-center">
            <h1 class="font-display text-7xl text-white font-bold tracking-tighter uppercase leading-none italic">MANIFEST</h1>
            <p class="font-sans font-black text-xs text-white/40 tracking-[0.5em] uppercase mt-8">Archival Acquisition Pending</p>
        </div>

        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">
                <!-- Cart Items -->
                <div class="lg:col-span-8">
                    <div class="space-y-px bg-white/5 border-2 border-white/5 overflow-hidden">
                        @foreach($cartItems as $item)
                            <div class="bg-black p-12 flex flex-col md:flex-row gap-12 group">
                                <div class="w-40 h-40 bg-neutral-900 border-2 border-white/5 overflow-hidden shrink-0">
                                    @if($item->product->primaryImage)
                                        <img src="{{ $item->product->primaryImage->url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                                    @endif
                                </div>
                                <div class="flex-grow flex flex-col justify-between">
                                    <div class="space-y-4">
                                        <h3 class="font-sans font-black text-xl text-white tracking-tight uppercase leading-tight">{{ $item->product->name }}</h3>
                                        <p class="font-sans font-black text-xs text-white/40 tracking-widest uppercase">
                                            Variant: {{ $item->variant->size ?? $item->variant->color ?? 'Standard' }}
                                        </p>
                                    </div>
                                    <div class="mt-8 flex items-center justify-between">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex border-2 border-white/10">
                                            @csrf @method('PUT')
                                            <button name="quantity" value="{{ $item->quantity - 1 }}" class="px-6 py-2 text-white hover:bg-white hover:text-black transition-all">-</button>
                                            <span class="px-8 py-2 font-sans font-black text-xs text-white border-x-2 border-white/10">{{ $item->quantity }}</span>
                                            <button name="quantity" value="{{ $item->quantity + 1 }}" class="px-6 py-2 text-white hover:bg-white hover:text-black transition-all">+</button>
                                        </form>
                                        <div class="text-right">
                                            <p class="font-sans font-black text-xl text-white tracking-tighter">${{ number_format($item->subtotal(), 2) }}</p>
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="mt-4">
                                                @csrf @method('DELETE')
                                                <button class="font-sans font-black text-[10px] text-red-600 hover:text-red-400 tracking-widest uppercase italic">Discard Artifact</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Summary -->
                <div class="lg:col-span-4">
                    <div class="bg-neutral-900 border-4 border-white/5 p-12 sticky top-32">
                        <h2 class="font-display text-4xl text-white font-bold tracking-tighter mb-12 uppercase italic">SUMMARY</h2>
                        
                        <div class="space-y-8 mb-12">
                            <div class="flex justify-between font-sans font-black text-xs tracking-widest uppercase opacity-40">
                                <span>Subtotal</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-sans font-black text-base tracking-tighter uppercase border-t-2 border-white/10 pt-8">
                                <span class="text-white/60">Total Value</span>
                                <span class="text-white text-2xl font-black">${{ number_format($subtotal, 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout') }}" class="block w-full bg-white text-black py-8 text-center font-display font-bold text-sm tracking-[0.5em] uppercase hover:bg-neutral-200 transition-all">
                            CHECKOUT
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="py-60 text-center font-display font-black text-white/5 text-4xl tracking-widest italic">
                ARCHIVE EMPTY
            </div>
        @endif
    </div>
</div>
@endsection
