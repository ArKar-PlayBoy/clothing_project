@extends('frontend.layouts.main')

@section('content')
<div class="bg-black min-h-screen py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">
            <!-- Left Gallery -->
            <div class="lg:col-span-7 space-y-12">
                <div class="aspect-[4/5] bg-neutral-900 overflow-hidden border-2 border-white/5 relative">
                    @if($product->primaryImage)
                        <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-12">
                    @foreach($product->images->where('is_primary', false) as $image)
                        <div class="aspect-square bg-neutral-900 border-2 border-white/5 overflow-hidden">
                            <img src="{{ $image->url }}" alt="detail" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Info -->
            <div class="lg:col-span-5 lg:sticky lg:top-32 self-start">
                <div class="space-y-12">
                    <div>
                        <p class="font-mono text-xs text-white/40 tracking-[0.8em] uppercase mb-6 font-bold">{{ $product->brand->name ?? 'CHROME' }}</p>
                        <h1 class="font-display text-6xl text-white font-bold tracking-tighter uppercase leading-tight">{{ $product->name }}</h1>
                        <p class="font-sans font-black text-3xl text-white tracking-tighter mt-8">${{ number_format($product->price, 2) }}</p>
                    </div>

                    <div class="prose prose-invert max-w-none border-t-2 border-white/5 pt-12">
                        <p class="font-sans text-base text-white/60 leading-relaxed uppercase font-bold tracking-tight">
                            {{ $product->description }}
                        </p>
                    </div>

                    <form action="{{ route('cart.add') }}" method="POST" class="space-y-12">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        @if($product->variants->count() > 0)
                            <div class="space-y-6">
                                <label class="block font-sans font-black text-xs text-white tracking-widest uppercase opacity-40">Select Artifact Variant</label>
                                <div class="grid grid-cols-3 gap-4">
                                    @foreach($product->variants as $variant)
                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="variant_id" value="{{ $variant->id }}" class="peer hidden" {{ $variant->inventory?->availableQuantity() <= 0 ? 'disabled' : '' }}>
                                            <div class="border-2 border-white/5 p-6 text-center font-sans font-black text-xs tracking-widest uppercase transition-all
                                                        peer-checked:bg-white peer-checked:text-black peer-checked:border-white
                                                        {{ $variant->inventory?->availableQuantity() <= 0 ? 'opacity-10 cursor-not-allowed' : 'hover:border-white' }}">
                                                {{ $variant->size ?? $variant->color }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <button type="submit" class="w-full bg-white text-black py-8 font-display font-bold text-sm tracking-[0.5em] uppercase hover:bg-neutral-200 transition-all">
                            Acquire Artifact
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
