@extends('frontend.layouts.main')

@section('content')
<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-gray-200 to-gray-100 dark:from-luxury-charcoal dark:to-luxury-black"></div>
    <div class="relative z-10 text-center px-6">
        <p class="text-gray-600 dark:text-luxury-silver tracking-[0.3em] mb-4 uppercase text-sm">New Collection</p>
        <h1 class="font-display text-6xl md:text-hero mb-6 text-gray-900 dark:text-white">ELEGANCE<br>REDEFINED</h1>
        <a href="{{ route('products.index') }}" class="inline-block border border-gray-900 dark:border-white px-8 py-3 text-sm tracking-widest hover:bg-gray-900 hover:text-white dark:hover:bg-white dark:hover:text-gray-900 transition-all text-gray-900 dark:text-white">
            SHOP NOW
        </a>
    </div>
</section>

<!-- Featured Products -->
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="font-display text-4xl mb-2 text-gray-900 dark:text-white">FEATURED</h2>
            <div class="w-20 h-px bg-luxury-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredProducts as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="group">
                    <div class="aspect-[3/4] bg-gray-200 dark:bg-luxury-charcoal mb-4 overflow-hidden">
                        @if($product->primaryImage)
                            <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-luxury-silver">
                                <span class="text-4xl">✦</span>
                            </div>
                        @endif
                    </div>
                    <h3 class="text-lg mb-1 text-gray-900 dark:text-white">{{ $product->name }}</h3>
                    <p class="text-gray-600 dark:text-luxury-silver">{{ $product->brand->name ?? '' }}</p>
                    <p class="text-luxury-gold mt-1">${{ number_format($product->price, 2) }}</p>
                </a>
            @empty
                <p class="text-center text-gray-600 dark:text-luxury-silver col-span-3">No featured products yet.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Collections -->
@if($collections->count() > 0)
<section class="py-20 px-6 bg-gray-50 dark:bg-luxury-charcoal">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="font-display text-4xl mb-2 text-gray-900 dark:text-white">COLLECTIONS</h2>
            <div class="w-20 h-px bg-luxury-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($collections as $collection)
                <a href="{{ route('collections.show', $collection->slug) }}" class="group relative aspect-square overflow-hidden">
                    <div class="absolute inset-0 bg-gray-900/40 dark:bg-luxury-black/40 group-hover:bg-gray-900/20 dark:group-hover:bg-luxury-black/20 transition-colors"></div>
                    @if($collection->image)
                        <img src="{{ asset('storage/' . $collection->image) }}" 
                             alt="{{ $collection->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                    <div class="absolute inset-0 flex items-center justify-center">
                        <h3 class="font-display text-2xl text-center text-white">{{ $collection->name }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Products -->
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="font-display text-4xl mb-2 text-gray-900 dark:text-white">LATEST</h2>
            <div class="w-20 h-px bg-luxury-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($latestProducts as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="group">
                    <div class="aspect-[3/4] bg-gray-200 dark:bg-luxury-charcoal mb-4 overflow-hidden">
                        @if($product->primaryImage)
                            <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-luxury-silver">
                                <span class="text-4xl">✦</span>
                            </div>
                        @endif
                    </div>
                    <h3 class="text-lg mb-1 text-gray-900 dark:text-white">{{ $product->name }}</h3>
                    <p class="text-gray-600 dark:text-luxury-silver">{{ $product->brand->name ?? '' }}</p>
                    <p class="text-luxury-gold mt-1">${{ number_format($product->price, 2) }}</p>
                </a>
            @empty
                <p class="text-center text-gray-600 dark:text-luxury-silver col-span-3">No products available yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
