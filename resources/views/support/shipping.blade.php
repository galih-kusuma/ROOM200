@extends('layouts.app')

@section('title', 'Shipping & Returns - ROOM200')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="border-b-4 border-black pb-8 mb-12">
        <h1 class="text-6xl font-extrabold text-black uppercase tracking-tighter brand-font italic">SHIPPING & RETURNS</h1>
        <p class="mt-4 text-xl text-gray-500 font-mono">POLICIES AND PROCEDURES</p>
    </div>

    <!-- Shipping Section -->
    <div class="mb-16">
        <div class="flex items-center mb-6">
            <span class="bg-black text-white text-2xl px-4 py-2 font-bold brand-font mr-4">01</span>
            <h2 class="text-4xl font-bold uppercase tracking-tighter brand-font">SHIPPING POLICY</h2>
        </div>
        
        <div class="border-l-4 border-black pl-8 space-y-6">
            <div>
                <h3 class="text-xl font-bold uppercase tracking-wide mb-2 brand-font">Processing Time</h3>
                <p class="font-mono text-gray-700">Orders are processed within 1-2 business days. Orders placed on weekends or holidays will be processed on the next business day.</p>
            </div>
            
            <div>
                <h3 class="text-xl font-bold uppercase tracking-wide mb-2 brand-font">Shipping Rates</h3>
                <p class="font-mono text-gray-700">
                    - **Standard Handling**: Flat rate Rp 20.000 (Java)<br>
                    - **Free Shipping**: On orders over Rp 1.200.000
                </p>
            </div>
            
            <div>
                <h3 class="text-xl font-bold uppercase tracking-wide mb-2 brand-font">Delivery Estimates</h3>
                <p class="font-mono text-gray-700">
                    - **Jabodetabek**: 1-3 Business Days<br>
                    - **Java Island**: 2-4 Business Days<br>
                    - **Outside Java**: 3-7 Business Days
                </p>
            </div>
        </div>
    </div>

    <!-- Returns Section -->
    <div>
         <div class="flex items-center mb-6">
            <span class="bg-red-600 text-white text-2xl px-4 py-2 font-bold brand-font mr-4">02</span>
            <h2 class="text-4xl font-bold uppercase tracking-tighter brand-font">RETURN POLICY</h2>
        </div>

        <div class="border-l-4 border-red-600 pl-8 space-y-6">
            <div class="bg-gray-50 p-6 border-2 border-gray-200">
                <p class="font-mono text-black font-bold uppercase tracking-wide mb-2">IMPORTANT:</p>
                <p class="font-mono text-gray-600 text-sm">Sale items and Accessories (masks, socks, underwear) are FINAL SALE and cannot be returned.</p>
            </div>

            <div>
                <h3 class="text-xl font-bold uppercase tracking-wide mb-2 brand-font">Conditions</h3>
                <ul class="list-disc list-inside font-mono text-gray-700 space-y-2">
                    <li>Returns must be initiated within 7 days of delivery.</li>
                    <li><strong>Unboxing video is MANDATORY.</strong> Returns without video evidence will be rejected.</li>
                    <li>Items must be new, unworn, unwashed, and unaltered.</li>
                    <li>Original tags must be attached.</li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl font-bold uppercase tracking-wide mb-2 brand-font">How to Return</h3>
                <p class="font-mono text-gray-700 leading-relaxed mb-4">
                    1. Contact us via WhatsApp to initiate a return.<br>
                    2. Pack your items securely.<br>
                    3. Ship the package to the address provided by our support team.
                </p>
                <a href="https://wa.me/6285759071245" target="_blank" class="inline-block text-red-600 font-bold uppercase tracking-widest border-b-2 border-red-600 hover:bg-red-600 hover:text-white transition-colors">Start a Return</a>
            </div>
        </div>
    </div>
</div>
@endsection
