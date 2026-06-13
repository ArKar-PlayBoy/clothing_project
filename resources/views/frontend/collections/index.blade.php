@extends('frontend.layouts.main')

@section('content')
<div class="bg-black min-h-screen py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="mb-32 text-center">
            <h1 class="font-display text-7xl md:text-9xl text-white font-bold tracking-tighter uppercase">ARCHIVES</h1>
            <div class="w-40 h-2 bg-white mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @forelse($collections as $collection)
                <a href="{{ route('collections.show', $collection->slug) }}" class="group relative bg-neutral-900 aspect-[4/5] overflow-hidden border-2 border-white/5 hover:border-white transition-all duration-700">
@if($collection->image)
                        <img src="{{ asset('storage/' . $collection->image) }}" alt="{{ $collection->name }}" class="absolute inset-0 w-full h-full object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-1000">
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-90"></div>
                    
                    <div class="absolute bottom-0 left-0 p-12 w-full">
                        <p class="font-mono text-[10px] text-white/40 tracking-widest uppercase mb-4 font-bold">{{ $collection->release_date ? $collection->release_date->format('M Y') : 'ETERNAL' }}</p>
                        <h3 class="font-display text-4xl text-white font-bold tracking-tighter uppercase mb-8">{{ $collection->name }}</h3>
                        <div class="inline-block font-sans font-black text-xs tracking-widest text-white uppercase border-b-4 border-white pb-2 opacity-0 group-hover:opacity-100 transition-all duration-500">Explore</div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-40 text-center font-display text-white/5 text-4xl uppercase tracking-widest">Archive Empty</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
