@extends('layouts.app')

@section('title', 'FAQs - ROOM200')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="border-b-4 border-black pb-8 mb-12">
        <h1 class="text-6xl font-extrabold text-black uppercase tracking-tighter brand-font italic">FAQs</h1>
        <p class="mt-4 text-xl text-gray-500 font-mono">FREQUENTLY ASKED QUESTIONS</p>
    </div>

    <div class="space-y-8">
        <!-- FAQ Item 1 -->
        <div class="border-2 border-black p-6 bg-white hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <h3 class="text-2xl font-bold uppercase tracking-wide brand-font mb-4">How long does shipping take?</h3>
            <p class="font-mono text-gray-700 leading-relaxed">
                Standard shipping takes 3-5 business days within the Jabodetabek area. For other regions, it may take 5-7 business days. We ship everything from our Jakarta warehouse.
            </p>
        </div>

        <!-- FAQ Item 2 -->
        <div class="border-2 border-black p-6 bg-white hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <h3 class="text-2xl font-bold uppercase tracking-wide brand-font mb-4">What is your return policy?</h3>
            <p class="font-mono text-gray-700 leading-relaxed">
                We accept returns within 7 days of delivery. Items must be unworn, unwashed, and with original tags attached. Sale items are final sale and cannot be returned.
            </p>
        </div>

        <!-- FAQ Item 3 -->
        <div class="border-2 border-black p-6 bg-white hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <h3 class="text-2xl font-bold uppercase tracking-wide brand-font mb-4">Do you ship internationally?</h3>
            <p class="font-mono text-gray-700 leading-relaxed">
                Currently, we only ship within Indonesia. We are working on expanding our shipping to international destinations soon.
            </p>
        </div>

        <!-- FAQ Item 4 -->
        <div class="border-2 border-black p-6 bg-white hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <h3 class="text-2xl font-bold uppercase tracking-wide brand-font mb-4">How can I track my order?</h3>
            <p class="font-mono text-gray-700 leading-relaxed">
                Once your order ships, you will receive an email (or WhatsApp message) with a tracking number and a link to track your package.
            </p>
        </div>

        <!-- FAQ Item 5 -->
        <div class="border-2 border-black p-6 bg-white hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <h3 class="text-2xl font-bold uppercase tracking-wide brand-font mb-4">Is my payment secure?</h3>
            <p class="font-mono text-gray-700 leading-relaxed">
                Yes, we use industry-standard encryption to protect your data. We do not store your credit card information on our servers.
            </p>
        </div>
    </div>
    
    <div class="mt-12 text-center border-t-2 border-black pt-12">
        <h2 class="text-3xl font-bold uppercase tracking-tighter brand-font mb-4">STILL HAVE QUESTIONS?</h2>
        <a href="https://wa.me/6285759071245" target="_blank" class="inline-block bg-black text-white px-8 py-4 text-lg font-bold uppercase tracking-widest hover:bg-red-600 transition-colors duration-300">
            Chat with us on WhatsApp
        </a>
    </div>
</div>
@endsection
