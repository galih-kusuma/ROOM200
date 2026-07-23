@extends('layouts.app')

@section('title', 'Your Cart - ROOM200')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold tracking-tighter text-black uppercase brand-font italic border-b-4 border-black pb-4 mb-12">
            Your Cart
        </h1>

        @if(session('success'))
            <div class="bg-black text-white px-4 py-3 border-l-4 border-red-600 mb-8 font-mono uppercase text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(count($cart) > 0)
            <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
                <section class="lg:col-span-8">
                    <ul role="list" class="border-t-2 border-black divide-y-2 divide-black">
                        @foreach($cart as $id => $details)
                            <li class="flex py-6">
                                <div class="flex-shrink-0 w-24 h-32 border-2 border-black overflow-hidden relative">
                                    <img src="{{ $details['image'] }}" alt="{{ $details['name'] }}" class="w-full h-full object-center object-cover grayscale">
                                    <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-10 transition"></div>
                                </div>

                                <div class="ml-6 flex-1 flex flex-col justify-between">
                                    <div class="flex justify-between">
                                        <div>
                                            <h3 class="text-lg font-bold text-black uppercase brand-font">
                                                <a href="{{ route('products.show', $details['product_id'] ?? 0) }}">{{ $details['name'] }}</a>
                                            </h3>
                                            <p class="mt-1 text-sm text-gray-500 font-mono uppercase">Size: <span class="text-black font-bold">{{ $details['size'] ?? 'M' }}</span></p>
                                        </div>
                                        <p class="text-lg font-bold text-black font-mono">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex justify-between items-end">
                                        <div class="flex items-center border-2 border-black p-1">
                                            <span class="px-2 font-mono text-sm uppercase">Qty: {{ $details['quantity'] }}</span>
                                        </div>

                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="text-sm font-bold text-red-600 uppercase underline hover:text-black hover:no-underline">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <section class="lg:col-span-4 mt-16 lg:mt-0">
                    <div class="bg-gray-50 border-2 border-black p-6 sticky top-24">
                        <h2 class="text-xl font-bold uppercase brand-font mb-6 border-b-2 border-black pb-2">Order Summary</h2>
                        <div class="flex justify-between mb-4 font-mono text-sm">
                            <span class="text-gray-600 uppercase">Subtotal</span>
                            <span class="font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between mb-4 font-mono text-sm">
                            <span class="text-gray-600 uppercase">Shipping</span>
                            <span class="font-bold">Calculated at checkout</span>
                        </div>
                        <div class="border-t-2 border-black pt-4 flex justify-between mb-6 font-mono text-lg">
                            <span class="font-bold uppercase">Total</span>
                            <span class="font-bold text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="w-full block text-center bg-black border-2 border-black text-white font-bold text-lg uppercase tracking-widest py-4 hover:bg-white hover:text-black transition-colors duration-300 shadow-[4px_4px_0_0_#da0000] hover:shadow-none hover:translate-x-1 hover:translate-y-1">
                            Checkout Now
                        </a>
                        <div class="mt-6 text-center">
                             <a href="{{ route('home') }}" class="text-sm font-bold uppercase underline hover:text-red-600">Continue Shopping</a>
                        </div>
                    </div>
                </section>
            </div>
        @else
            <div class="text-center py-20 border-2 border-dashed border-gray-300">
                <p class="text-xl text-gray-400 font-mono uppercase mb-6">Your cart is empty.</p>
                <a href="{{ route('home') }}" class="inline-block bg-black text-white px-8 py-3 uppercase font-bold hover:bg-red-600 transition tracking-widest">Start Shopping</a>
            </div>
        @endif
    </div>
</div>
@endsection
