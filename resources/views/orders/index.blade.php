@extends('layouts.app')

@section('title', 'My Orders - ROOM200')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold tracking-tighter text-black uppercase brand-font italic border-b-4 border-black pb-4 mb-12">
            Order History
        </h1>

        @if(session('success'))
            <div class="bg-black text-white px-4 py-3 border-l-4 border-green-400 mb-8 font-mono uppercase text-sm">
                {{ session('success') }}
            </div>
        @endif

        @forelse($orders as $order)
            <div class="border-2 border-black mb-12 shadow-[8px_8px_0_0_#000]">
                <!-- Order Header -->
                <div class="bg-gray-100 border-b-2 border-black px-6 py-4 flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h3 class="text-xl font-bold uppercase brand-font text-black">Order #{{ $order->id }}</h3>
                        <p class="text-sm font-mono text-gray-500 uppercase">{{ $order->created_at->format('M d, Y') }} • {{ $order->items->count() }} Items</p>
                    </div>
                    <div class="mt-4 md:mt-0 text-right">
                         @php
                            $statusColor = 'bg-gray-200 text-gray-800';
                            $statusLabel = $order->status;
                            
                            switch($order->status) {
                                case 'pending':
                                    $statusColor = 'bg-yellow-400 text-black border border-black';
                                    $statusLabel = 'Awaiting Payment';
                                    if($order->payment_method == 'bank_transfer' && $order->payment_proof) {
                                         $statusLabel = 'Verifying Payment';
                                         $statusColor = 'bg-blue-200 text-blue-900 border border-black';
                                    }
                                    break;
                                case 'processing':
                                    $statusColor = 'bg-blue-600 text-white border border-black';
                                    $statusLabel = 'Packing';
                                    break;
                                case 'shipped':
                                    $statusColor = 'bg-green-500 text-black border border-black';
                                    $statusLabel = 'On Delivery';
                                    break;
                                case 'completed':
                                    $statusColor = 'bg-black text-white';
                                    $statusLabel = 'Delivered';
                                    break;
                                case 'cancelled':
                                    $statusColor = 'bg-red-600 text-white border border-black';
                                    $statusLabel = 'Cancelled';
                                    break;
                            }
                        @endphp
                        <span class="inline-block px-3 py-1 text-xs font-bold uppercase tracking-widest {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                        <p class="mt-2 text-xl font-bold font-mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="p-6 bg-white">
                    <ul class="space-y-6">
                        @foreach($order->items as $item)
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-20 h-24 border border-black overflow-hidden relative">
                                <img class="w-full h-full object-cover grayscale" src="{{ $item->product->image ?? 'https://via.placeholder.com/150' }}" alt="{{ $item->product->name }}">
                            </div>
                            <div class="ml-6 flex-1">
                                <div class="flex justify-between">
                                     <h4 class="text-lg font-bold uppercase brand-font text-black">{{ $item->product->name }}</h4>
                                     <span class="font-mono font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="mt-1 flex items-center space-x-4 text-sm font-mono text-gray-600 uppercase">
                                    <span>Size: <b class="text-black">{{ $item->size ?? 'N/A' }}</b></span>
                                    <span>|</span>
                                    <span>Qty: <b class="text-black">{{ $item->quantity }}</b></span>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Shipping Footer -->
                <div class="bg-gray-50 border-t-2 border-black px-6 py-4">
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-1">Shipping To:</p>
                    <p class="text-sm font-mono text-black uppercase">{{ $order->shipping_address }}</p>
                </div>
            </div>
        @empty
            <div class="text-center py-20 border-2 border-dashed border-gray-300">
                <p class="text-xl text-gray-400 font-mono uppercase mb-6">No orders found.</p>
                <a href="{{ route('home') }}" class="inline-block bg-black text-white px-8 py-3 uppercase font-bold hover:bg-red-600 transition tracking-widest">Start Shopping</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
