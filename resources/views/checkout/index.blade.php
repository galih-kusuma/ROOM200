@extends('layouts.app')

@section('title', 'Checkout - ROOM200')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold tracking-tighter text-black uppercase brand-font italic border-b-4 border-black pb-4 mb-12">
            Secure Checkout
        </h1>

        <div class="lg:grid lg:grid-cols-12 lg:gap-x-16">
            
            <!-- Order Summary (Right on Desktop, First on Mobile) -->
            <div class="lg:col-span-5 lg:col-start-8 mb-12 lg:mb-0 order-first lg:order-last">
                 <div class="bg-gray-50 border-2 border-black p-8 sticky top-24">
                    <h2 class="text-xl font-bold uppercase brand-font mb-6 border-b-2 border-black pb-2">Order Summary</h2>
                    
                    <ul class="divide-y-2 divide-black mb-8">
                        @foreach($cart as $id => $details)
                        <li class="flex py-4">
                            <div class="flex-shrink-0 w-16 h-20 border border-black overflow-hidden bg-white">
                                <img src="{{ $details['image'] ?? 'https://via.placeholder.com/150' }}" class="w-full h-full object-cover grayscale">
                            </div>
                            <div class="ml-4 flex-1">
                                <h4 class="text-sm font-bold uppercase brand-font">{{ $details['name'] }}</h4>
                                <p class="text-xs font-mono uppercase text-gray-500">Qty: {{ $details['quantity'] }} | Size: {{ $details['size'] ?? 'M' }}</p>
                                <p class="text-sm font-bold font-mono mt-1">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    
                    <div class="space-y-3 font-mono text-sm border-t-2 border-black pt-4">
                        <div class="flex justify-between">
                            <span class="uppercase text-gray-600">Subtotal</span>
                            <span class="font-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="uppercase text-gray-600">Shipping</span>
                            @if($shipping == 0)
                                <span class="font-bold text-green-600 uppercase">Free</span>
                            @else
                                <span class="font-bold">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div class="flex justify-between text-lg border-t-2 border-black pt-4 mt-4">
                             <span class="font-bold uppercase brand-font">Total</span>
                             <span class="font-bold text-red-600 font-mono">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        @if($shipping > 0)
                            <p class="text-xs text-gray-500 mt-2">* Free shipping on orders over Rp 1.200.000</p>
                        @endif
                    </div>
                 </div>
            </div>

            <!-- Checkout Form -->
            <div class="lg:col-span-7 lg:col-start-1">
                <form action="{{ route('checkout.place') }}" method="POST">
                    @csrf
                    <div class="space-y-12">
                        <!-- Shipping Details -->
                        <div>
                            <h3 class="text-2xl font-bold uppercase brand-font mb-6">Shipping Details</h3>
                            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-bold uppercase font-mono mb-2">First Name</label>
                                    <input type="text" name="first_name" class="block w-full border-2 border-black shadow-sm focus:ring-0 focus:border-red-600 py-3 px-4 sm:text-sm font-mono" required>
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-bold uppercase font-mono mb-2">Last Name</label>
                                    <input type="text" name="last_name" class="block w-full border-2 border-black shadow-sm focus:ring-0 focus:border-red-600 py-3 px-4 sm:text-sm font-mono" required>
                                </div>
                                
                                <div class="sm:col-span-6">
                                    <label class="block text-sm font-bold uppercase font-mono mb-2">Street Address</label>
                                    <input type="text" name="address" class="block w-full border-2 border-black shadow-sm focus:ring-0 focus:border-red-600 py-3 px-4 sm:text-sm font-mono" required>
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold uppercase font-mono mb-2">City</label>
                                    <input type="text" name="city" class="block w-full border-2 border-black shadow-sm focus:ring-0 focus:border-red-600 py-3 px-4 sm:text-sm font-mono" required>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold uppercase font-mono mb-2">State</label>
                                    <input type="text" name="state" class="block w-full border-2 border-black shadow-sm focus:ring-0 focus:border-red-600 py-3 px-4 sm:text-sm font-mono" required>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold uppercase font-mono mb-2">Postal Code</label>
                                    <input type="text" name="postal_code" class="block w-full border-2 border-black shadow-sm focus:ring-0 focus:border-red-600 py-3 px-4 sm:text-sm font-mono" required>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <h3 class="text-2xl font-bold uppercase brand-font mb-6">Payment Method</h3>
                             <div class="space-y-4">
                                <div class="flex items-center p-4 border-2 border-black cursor-pointer hover:bg-gray-50">
                                    <input id="payment_cod" name="payment_method" type="radio" value="cod" checked class="h-5 w-5 text-black border-2 border-black focus:ring-0">
                                    <label for="payment_cod" class="ml-3 block text-sm font-bold uppercase font-mono text-gray-900 cursor-pointer">
                                        Cash on Delivery (COD)
                                    </label>
                                </div>
                                <div class="flex items-center p-4 border-2 border-black cursor-pointer hover:bg-gray-50">
                                    <input id="payment_transfer" name="payment_method" type="radio" value="bank_transfer" class="h-5 w-5 text-black border-2 border-black focus:ring-0">
                                    <label for="payment_transfer" class="ml-3 block text-sm font-bold uppercase font-mono text-gray-900 cursor-pointer">
                                        Bank Transfer (Manual)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12">
                        <button type="submit" class="w-full bg-black text-white py-4 px-6 text-xl font-bold uppercase tracking-widest hover:bg-red-600 transition shadow-[4px_4px_0_0_#da0000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 border-2 border-transparent hover:border-black">
                            Place Order & Pay Rp {{ number_format($total, 0, ',', '.') }}
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>
@endsection
