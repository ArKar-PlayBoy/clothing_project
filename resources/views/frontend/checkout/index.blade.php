@extends('frontend.layouts.main')

@section('content')
<div class="bg-black min-h-screen py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="mb-32">
            <h1 class="font-display text-7xl text-white font-bold tracking-tighter uppercase italic">The Vault</h1>
            <p class="font-sans font-black text-xs text-white/40 tracking-[0.5em] uppercase mt-8 italic underline underline-offset-8">Authorization Pending</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-20">
            @csrf

            <div class="lg:col-span-8 space-y-12">
                <div class="bg-neutral-900 border-2 border-white/10 p-12">
                    <h2 class="font-display text-4xl text-white font-bold tracking-tighter uppercase mb-12 italic border-b-4 border-white/5 pb-8">Dispatch</h2>
                    <div class="space-y-12">
                        <div>
                            <label class="block font-sans font-black text-xs text-white/40 tracking-widest uppercase mb-6 italic">Artifact Destination</label>
                            <textarea name="shipping_address" rows="4" required
                                      class="w-full bg-black border-2 border-white/10 px-8 py-6 text-white font-sans font-black text-sm tracking-widest focus:outline-none focus:border-white transition-all"
                                      placeholder="ENTER ADDRESS">{{ Auth::user()->address }}</textarea>
                        </div>
                        <div>
                            <label class="block font-sans font-black text-xs text-white/40 tracking-widest uppercase mb-6 italic">Archival Notes</label>
                            <textarea name="notes" rows="2"
                                      class="w-full bg-black border-2 border-white/10 px-8 py-6 text-white font-sans font-black text-sm tracking-widest focus:outline-none focus:border-white transition-all"
                                      placeholder="SPECIAL INSTRUCTIONS"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="bg-neutral-900 border-4 border-white/5 p-12 sticky top-32">
                    <h2 class="font-display text-4xl text-white font-bold tracking-tighter mb-12 uppercase italic">ARTIFACTS</h2>

                    <div class="space-y-8 mb-12 max-h-[40vh] overflow-y-auto pr-4">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between items-start gap-6 border-b border-white/5 pb-6">
                                <div class="font-sans font-black text-xs tracking-widest uppercase">
                                    <p class="text-white mb-2 leading-tight">{{ $item->product->name }}</p>
                                    <p class="text-white/40 text-[10px]">{{ $item->quantity }} UNIT(S)</p>
                                </div>
                                <span class="font-sans font-black text-sm text-white tracking-tighter">
                                    ${{ number_format($item->subtotal(), 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-6 mb-12 font-sans font-black text-xs tracking-widest uppercase opacity-40">
                        <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
                        <div class="flex justify-between"><span>Shipping</span><span>$15.00</span></div>
                    </div>

                    <div class="flex justify-between items-center mb-12 border-t-4 border-white/5 pt-12">
                        <span class="font-sans font-black text-2xl text-white tracking-tighter">${{ number_format($subtotal + 15, 2) }}</span>
                    </div>

                    <button type="submit" class="w-full bg-white text-black py-8 font-display font-bold text-sm tracking-[0.6em] uppercase hover:bg-neutral-200 transition-all">
                        CONFIRM
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
