@extends('frontend.layouts.main')

@section('content')
<div class="bg-black min-h-screen py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <!-- Collection Header -->
        <div class="mb-32">
            <p class="font-mono text-xs text-white/40 tracking-[0.8em] uppercase mb-8 italic">Collection Archival</p>
            <h1 class="font-display text-7xl md:text-[10rem] text-white font-bold tracking-tighter uppercase leading-none">{{ $collection->name }}</h1>
            <div class="mt-12 max-w-2xl">
                <p class="font-sans text-xl text-white/60 leading-relaxed">{{ $collection->description }}</p>
            </div>
        </div>

        <!-- Associated Hardware Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-12">
            @foreach($products as $product)
                <div class="group flex flex-col">
                    <a href="{{ route('products.show', $product->slug) }}" class="block mb-10 relative aspect-square bg-neutral-900 border-2 border-white/5 group-hover:border-white transition-all duration-500 overflow-hidden">
                        @if($product->primaryImage)
                            <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover grayscale brightness-90 group-hover:grayscale-0 group-hover:scale-110 transition-all duration-1000">
                        @endif
                    </a>
                    <div class="space-y-4">
                        <h3 class="font-sans font-black text-base text-white tracking-tight uppercase leading-tight">{{ $product->name }}</h3>
                        <p class="font-sans font-black text-xl text-white tracking-tighter">${{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
