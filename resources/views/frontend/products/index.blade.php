@extends('frontend.layouts.main')

@section('content')
<div class="bg-black min-h-screen py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <!-- Ultra Bold Header -->
        <div class="mb-32">
            <h1 class="font-display text-7xl md:text-9xl text-white font-bold tracking-tighter uppercase text-center">THE ARCHIVE</h1>
            <div class="w-40 h-2 bg-white mx-auto mt-8"></div>
        </div>

        <!-- Filters -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-24 gap-12 border-y-4 border-white/5 py-12">
            <form action="{{ route('products.index') }}" method="GET" class="w-full md:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="SEARCH..." 
                       class="bg-transparent border-b-4 border-white/20 focus:border-white focus:ring-0 text-white font-display font-bold text-2xl tracking-widest uppercase placeholder:text-white/10 w-full md:w-96 px-0 py-4 transition-all">
            </form>

            <div class="flex items-center gap-16 font-sans font-black text-xs text-white tracking-[0.4em] uppercase">
                <div class="group cursor-pointer relative">
                    <span class="hover:opacity-50 transition-opacity">BRANDS</span>
                    <div class="absolute top-full right-0 mt-8 bg-neutral-900 border-2 border-white/10 p-8 hidden group-hover:block z-50 min-w-[280px] shadow-2xl">
                        @foreach($brands as $brand)
                            <a href="{{ route('products.index', ['brand' => $brand->id]) }}" class="block py-4 hover:pl-4 transition-all border-b border-white/5 last:border-none text-white font-black uppercase">{{ $brand->name }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="group cursor-pointer relative">
                    <span class="hover:opacity-50 transition-opacity">COLLECTIONS</span>
                    <div class="absolute top-full right-0 mt-8 bg-neutral-900 border-2 border-white/10 p-8 hidden group-hover:block z-50 min-w-[280px] shadow-2xl">
                        @foreach($collections as $collection)
                            <a href="{{ route('products.index', ['collection' => $collection->id]) }}" class="block py-4 hover:pl-4 transition-all border-b border-white/5 last:border-none text-white font-black uppercase">{{ $collection->name }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-12 gap-y-32">
            @forelse($products as $product)
                <div class="group flex flex-col h-full">
                    <a href="{{ route('products.show', $product->slug) }}" class="block mb-10 relative aspect-[4/5] bg-neutral-900 border-2 border-white/5 group-hover:border-white transition-all duration-500 overflow-hidden">
                        @if($product->primaryImage)
                            <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover grayscale brightness-90 group-hover:grayscale-0 group-hover:scale-105 transition-all duration-1000">
                        @endif
                    </a>

                    <div class="flex flex-col flex-grow space-y-4">
                        <p class="font-mono text-[10px] text-white/40 tracking-widest uppercase font-bold">{{ $product->brand->name ?? 'VOID' }}</p>
                        <h3 class="font-sans font-black text-base text-white tracking-tight uppercase group-hover:text-white/70 transition-colors leading-tight">
                            {{ $product->name }}
                        </h3>
                        <div class="mt-auto pt-8 border-t-2 border-white/5 flex items-center justify-between">
                            <span class="font-sans font-black text-xl text-white tracking-tighter">${{ number_format($product->price, 2) }}</span>
                            <a href="{{ route('products.show', $product->slug) }}" class="font-sans font-black text-[10px] text-white tracking-widest uppercase border-b-4 border-white pb-1 hover:opacity-50 transition-opacity">Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-60 text-center font-display font-bold text-white/5 tracking-[1em] text-4xl">
                    NOT FOUND
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-40 flex justify-center">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
