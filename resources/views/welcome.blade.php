@extends('frontend.layouts.main')

@section('content')
<!-- Heavy Impact Hero Section -->
<section class="relative h-[90vh] flex items-center justify-center overflow-hidden bg-black">
    <div class="absolute inset-0 z-10 bg-gradient-to-b from-black/20 via-transparent to-black"></div>
    
    <div class="relative z-20 text-center px-6">
        <p class="font-mono text-xs tracking-[0.8em] text-white/60 mb-12 uppercase italic">Vault Access 2026</p>
        <h1 class="font-display text-7xl md:text-[11rem] text-white leading-none tracking-tighter mb-16 select-none">
            DARK<br>ELITE
        </h1>
        <div class="flex flex-col md:flex-row items-center justify-center gap-10 mt-16">
            <a href="{{ route('products.index') }}" class="group relative px-20 py-6 bg-white text-black font-black text-sm tracking-widest uppercase transition-all duration-500 hover:bg-neutral-200">
                ENTER SHOP
            </a>
            <a href="{{ route('collections.index') }}" class="font-sans font-black text-sm tracking-widest text-white hover:opacity-50 transition-all uppercase border-b-4 border-white pb-2">
                COLLECTIONS
            </a>
        </div>
    </div>
</section>

<!-- Featured Hardware (Ultra-Readable) -->
<section class="py-48 px-6 bg-black">
    <div class="max-w-7xl mx-auto">
        <div class="mb-32 text-center">
            <h2 class="font-display text-6xl md:text-8xl text-white tracking-tighter mb-6 uppercase">ESSENTIALS</h2>
            <div class="w-32 h-2 bg-white mx-auto"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-12 lg:gap-16">
            @foreach($featuredProducts as $product)
                <div class="group flex flex-col">
                    <a href="{{ route('products.show', $product->slug) }}" class="block mb-10 relative aspect-square bg-neutral-900 border-2 border-white/5 group-hover:border-white transition-all duration-500 overflow-hidden">
                        @if($product->primaryImage)
                            <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover grayscale brightness-90 group-hover:grayscale-0 group-hover:scale-110 transition-all duration-1000">
                        @endif
                    </a>
                    <div class="space-y-4">
                        <p class="font-mono text-[10px] text-white/40 tracking-widest uppercase font-bold">{{ $product->brand->name ?? 'CHROME' }}</p>
                        <h3 class="font-sans font-black text-base text-white tracking-tight uppercase leading-tight">{{ $product->name }}</h3>
                        <p class="font-sans font-black text-xl text-white tracking-tighter">${{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Collections (Stark Minimal) -->
<section class="py-48 px-6 bg-white text-black">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-32 gap-10">
            <h2 class="font-display text-6xl md:text-8xl tracking-tighter font-bold uppercase">ARCHIVES</h2>
            <a href="{{ route('collections.index') }}" class="font-sans font-black text-sm tracking-widest uppercase border-b-4 border-black pb-2">View Archive</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            @foreach($collections as $collection)
                <div class="group relative bg-black aspect-video overflow-hidden">
@if($collection->image)
                        <img src="{{ asset('storage/' . $collection->image) }}" alt="{{ $collection->name }}" class="w-full h-full object-cover grayscale opacity-60 group-hover:opacity-100 group-hover:scale-105 transition-all duration-1000">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80"></div>
                    <div class="absolute bottom-0 left-0 p-12 w-full">
                        <h3 class="font-display text-5xl text-white tracking-tighter font-bold uppercase mb-8">{{ $collection->name }}</h3>
                        <a href="{{ route('collections.show', $collection->slug) }}" class="inline-block font-sans font-black text-xs tracking-widest text-white uppercase border-b-2 border-white pb-2 opacity-0 group-hover:opacity-100 transition-all duration-500">Explore</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
