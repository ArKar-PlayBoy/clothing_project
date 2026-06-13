@extends('frontend.layouts.main')

@section('content')
<div class="bg-chrome-void min-h-screen py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-20 text-center">
            <h1 class="font-gothic text-6xl text-white mb-6 tracking-widest uppercase italic">Acquisitions</h1>
            <p class="font-mono text-[10px] text-chrome-steel tracking-[0.4em] uppercase italic">Complete archival transaction history.</p>
        </div>

        @if($orders->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                <!-- Sidebar (Simplified) -->
                <div class="lg:col-span-3">
                    <nav class="flex flex-col space-y-4 font-mono text-[10px] tracking-widest uppercase border border-chrome-border p-8 bg-chrome-black">
                        <a href="{{ route('dashboard') }}" class="text-chrome-steel hover:text-white transition-colors">Dashboard</a>
                        <a href="{{ route('orders.index') }}" class="text-white border-l-2 border-white pl-4">Acquisitions</a>
                        <a href="{{ route('profile.edit') }}" class="text-chrome-steel hover:text-white transition-colors">Security</a>
                    </nav>
                </div>

                <!-- Orders Archive List -->
                <div class="lg:col-span-9 space-y-px bg-chrome-border border border-chrome-border overflow-hidden">
                    @foreach($orders as $order)
                        <div class="bg-chrome-void p-12 flex flex-col md:flex-row justify-between items-start md:items-center group hover:bg-chrome-black transition-all duration-500">
                            <div class="space-y-4 mb-8 md:mb-0">
                                <div class="flex items-center gap-4">
                                    <h3 class="font-mono text-xs text-white tracking-[0.3em] uppercase group-hover:text-chrome-accent transition-colors">{{ $order->order_number }}</h3>
                                    <span class="font-mono text-[8px] tracking-[0.3em] uppercase px-3 py-1 border 
                                        @if($order->status === 'completed') border-white text-white 
                                        @elseif($order->status === 'cancelled') border-red-900 text-red-900
                                        @else border-chrome-steel text-chrome-steel @endif">
                                        {{ $order->status }}
                                    </span>
                                </div>
                                <p class="font-mono text-[10px] text-chrome-steel tracking-widest uppercase italic">{{ $order->created_at->format('F d, Y - h:i A') }}</p>
                            </div>

                            <div class="flex items-center gap-12 w-full md:w-auto justify-between md:justify-end">
                                <div class="text-right">
                                    <p class="font-mono text-xl text-white tracking-widest mb-1">${{ number_format($order->total, 2) }}</p>
                                    <p class="font-mono text-[9px] text-chrome-steel tracking-widest uppercase">{{ $order->items->count() }} Artifact(s)</p>
                                </div>
                                <a href="{{ route('orders.show', $order->order_number) }}" class="group/btn relative px-8 py-3 overflow-hidden border border-chrome-border transition-all hover:border-white">
                                    <span class="relative z-10 font-mono text-[9px] tracking-widest text-white uppercase italic">Details</span>
                                    <div class="absolute inset-0 bg-white translate-y-full group-hover/btn translate-y-0 transition-transform duration-300"></div>
                                    <span class="absolute inset-0 z-20 flex items-center justify-center font-mono text-[9px] tracking-widest text-black uppercase opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300 italic">Details</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="py-40 text-center border border-dashed border-chrome-border max-w-2xl mx-auto">
                <p class="font-mono text-[10px] text-chrome-steel tracking-[0.5em] uppercase mb-12 italic">The archive holds no records of past acquisitions.</p>
                <a href="{{ route('products.index') }}" class="inline-block border border-white px-12 py-4 font-mono text-[10px] tracking-widest text-white uppercase hover:bg-white hover:text-black transition-all">
                    Initialize Acquisition
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
