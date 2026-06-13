@extends('frontend.layouts.main')

@section('content')
<div class="bg-chrome-void min-h-screen py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-20">
            <h1 class="font-gothic text-6xl text-white mb-6 tracking-widest uppercase italic text-center">The Vault</h1>
            <p class="font-mono text-[10px] text-chrome-steel tracking-[0.4em] uppercase italic text-center">Archival record for {{ Auth::user()->name }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <!-- Sidebar Navigation -->
            <div class="lg:col-span-3">
                <div class="bg-chrome-black border border-chrome-border p-8 space-y-8">
                    <div class="text-center pb-8 border-b border-chrome-border/30">
                        <div class="w-20 h-20 bg-chrome-void border border-chrome-border mx-auto mb-6 flex items-center justify-center font-gothic text-4xl text-white select-none">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <h3 class="font-mono text-[11px] text-white tracking-widest uppercase mb-1">{{ Auth::user()->name }}</h3>
                        <p class="font-mono text-[9px] text-chrome-steel tracking-widest uppercase italic">Member since {{ Auth::user()->created_at->format('Y') }}</p>
                    </div>

                    <nav class="flex flex-col space-y-4 font-mono text-[10px] tracking-widest uppercase">
                        <a href="{{ route('dashboard') }}" class="text-white border-l-2 border-white pl-4">Dashboard</a>
                        <a href="{{ route('orders.index') }}" class="text-chrome-steel hover:text-white transition-colors pl-4">Acquisitions</a>
                        <a href="{{ route('profile.edit') }}" class="text-chrome-steel hover:text-white transition-colors pl-4">Security</a>
                        
                        <form method="POST" action="{{ route('logout') }}" class="pt-8">
                            @csrf
                            <button type="submit" class="text-red-900 hover:text-red-500 transition-colors pl-4 text-left w-full">Terminate Session</button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-9 space-y-12">
                <!-- Recent Acquisitions -->
                <div class="bg-chrome-black border border-chrome-border p-12">
                    <div class="flex justify-between items-end mb-12">
                        <h2 class="font-gothic text-3xl text-white tracking-widest uppercase italic">Recent Acquisitions</h2>
                        <a href="{{ route('orders.index') }}" class="font-mono text-[9px] text-chrome-steel hover:text-white border-b border-chrome-border pb-1 uppercase tracking-widest transition-all">View Archive</a>
                    </div>

                    @if($orders->count() > 0)
                        <div class="space-y-px bg-chrome-border border border-chrome-border overflow-hidden">
                            @foreach($orders as $order)
                                <div class="bg-chrome-void p-8 flex flex-col md:flex-row justify-between items-start md:items-center group hover:bg-chrome-black transition-colors">
                                    <div class="mb-4 md:mb-0">
                                        <p class="font-mono text-[11px] text-white tracking-widest uppercase mb-2 group-hover:text-chrome-accent transition-colors">
                                            {{ $order->order_number }}
                                        </p>
                                        <p class="font-mono text-[9px] text-chrome-steel tracking-widest uppercase italic">
                                            {{ $order->created_at->format('M d, Y') }} — {{ $order->items->count() }} Artifact(s)
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-12 w-full md:w-auto justify-between md:justify-end">
                                        <div class="text-right">
                                            <p class="font-mono text-[11px] text-white tracking-widest uppercase mb-2">
                                                ${{ number_format($order->total, 2) }}
                                            </p>
                                            <span class="font-mono text-[8px] tracking-[0.3em] uppercase px-3 py-1 border 
                                                @if($order->status === 'completed') border-white text-white 
                                                @elseif($order->status === 'cancelled') border-red-900 text-red-900
                                                @else border-chrome-steel text-chrome-steel @endif">
                                                {{ $order->status }}
                                            </span>
                                        </div>
                                        <a href="{{ route('orders.show', $order->order_number) }}" class="p-2 border border-chrome-border hover:border-white transition-colors">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-20 text-center border border-dashed border-chrome-border">
                            <p class="font-mono text-[10px] text-chrome-steel tracking-widest uppercase italic">No transactions recorded.</p>
                        </div>
                    @endif
                </div>

                <!-- Personal Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-chrome-black border border-chrome-border p-10">
                        <h3 class="font-gothic text-2xl text-white mb-6 tracking-widest uppercase italic">Nexus Info</h3>
                        <div class="space-y-4 font-mono text-[10px] tracking-widest uppercase">
                            <p class="text-chrome-steel">Email: <span class="text-white">{{ Auth::user()->email }}</span></p>
                            <p class="text-chrome-steel">Phone: <span class="text-white">{{ Auth::user()->phone ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                    <div class="bg-chrome-black border border-chrome-border p-10">
                        <h3 class="font-gothic text-2xl text-white mb-6 tracking-widest uppercase italic">Archive Destination</h3>
                        <div class="font-mono text-[10px] tracking-widest uppercase leading-loose text-chrome-steel">
                            @if(Auth::user()->address)
                                <p class="text-white">{{ Auth::user()->address }}</p>
                            @else
                                <p class="italic">No address registered in the nexus.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
