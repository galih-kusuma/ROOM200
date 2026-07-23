@extends('layouts.app')

@section('content')

    <!-- Flash Sale Banner (Hero) -->
    <div class="relative bg-black overflow-hidden border-b-2 border-black h-[900px]"> <!-- Set height to fix layout shift or ensure coverage -->
        <div class="absolute inset-0">
            <video autoplay muted loop playsinline class="w-full h-full object-cover opacity-80">
                <source src="{{ asset('videos/SKATE.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="absolute inset-0 bg-black mix-blend-multiply opacity-50"></div>
        </div>
        <div class="relative max-w-7xl mx-auto py-32 px-4 sm:py-48 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-extrabold tracking-tight text-white sm:text-7xl lg:text-9xl mb-8 brand-font uppercase italic transform -skew-x-6">
                {!! __('messages.end_of_season') !!}
            </h1>
            <p class="mt-6 text-xl text-gray-300 max-w-2xl mx-auto font-mono tracking-wide bg-black inline-block px-4 py-2 transform skew-x-6 border border-white">
                {{ __('messages.limited_stock') }}
            </p>
            <div class="mt-12">
                <a href="{{ route('products.sale') }}" class="inline-block bg-red-600 border-2 border-red-600 py-4 px-12 text-2xl font-bold text-white uppercase tracking-widest hover:bg-white hover:text-black hover:border-white transition duration-300 transform -skew-x-12 shadow-[8px_8px_0_0_rgba(255,255,255,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1">
                    {{ __('messages.shop_sale_now') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-white border-b-2 border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 divide-y-2 md:divide-y-0 md:divide-x-2 divide-black text-center">
                <div class="p-12 hover:bg-gray-50 transition">
                    <div class="text-5xl mb-6 text-black">
                        <i class="fa-solid fa-rocket"></i>
                    </div>
                    <h3 class="text-2xl font-bold uppercase tracking-widest mb-2 brand-font">{{ __('messages.fast_shipping') }}</h3>
                    <p class="text-sm text-gray-600 font-mono">{{ __('messages.fast_shipping_desc') }}</p>
                </div>
                <div class="p-12 hover:bg-gray-50 transition">
                    <div class="text-5xl mb-6 text-black">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <h3 class="text-2xl font-bold uppercase tracking-widest mb-2 brand-font">{{ __('messages.premium_quality') }}</h3>
                    <p class="text-sm text-gray-600 font-mono">{{ __('messages.premium_quality_desc') }}</p>
                </div>
                <div class="p-12 hover:bg-gray-50 transition">
                    <div class="text-5xl mb-6 text-black">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-2xl font-bold uppercase tracking-widest mb-2 brand-font">{{ __('messages.secure_checkout') }}</h3>
                    <p class="text-sm text-gray-600 font-mono">{{ __('messages.secure_checkout_desc') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Sale Items Section -->
    <div class="bg-white py-24 border-b-2 border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-16 border-b-4 border-black pb-4">
                <h2 class="text-5xl font-extrabold text-black uppercase tracking-tighter brand-font italic">{{ __('messages.flash_sale_items') }}</h2>
                <a href="{{ route('products.sale') }}" class="text-lg font-bold uppercase tracking-widest text-red-600 hover:text-black hover:underline underline-offset-4 border-2 border-transparent hover:border-black px-4 py-2 transition">{{ __('messages.view_all') }} &rarr;</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @foreach($saleProducts as $product)
                <div class="group relative border-2 border-black hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
                    <div class="aspect-w-1 aspect-h-1 w-full bg-gray-100 overflow-hidden relative">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover grayscale group-hover:grayscale-0 transition duration-500 {{ $product->stock <= 0 ? 'opacity-50' : '' }}">
                        <!-- Sale Badge -->
                        <div class="absolute top-4 right-4 bg-red-600 text-white text-sm font-bold px-4 py-2 uppercase tracking-widest transform rotate-3 border-2 border-black shadow-[4px_4px_0_0_#000]">
                            SALE {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                        </div>
                        @if($product->stock <= 0)
                            <!-- Sold Out Badge -->
                            <div class="absolute top-4 left-4 bg-gray-900 text-white text-sm font-bold px-4 py-2 uppercase tracking-widest border-2 border-white shadow-[4px_4px_0_0_rgba(0,0,0,0.5)] z-10">
                                SOLD
                            </div>
                        @endif
                    </div>
                    <div class="p-6 bg-white border-t-2 border-black">
                        <h3 class="text-xl font-bold text-black uppercase tracking-wide brand-font truncate mb-2">
                            <a href="{{ route('products.show', $product->id) }}">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                {{ $product->name }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-500 uppercase tracking-widest font-mono mb-4">{{ $product->category->name }}</p>
                        <div class="flex justify-between items-end">
                            <span class="text-xs text-gray-400 line-through decoration-red-600 decoration-2 font-mono text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="text-2xl font-bold text-red-600 font-mono">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- New Arrivals Section -->
    <div class="bg-white py-24 border-b-2 border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-16 border-b-4 border-black pb-4">
                <h2 class="text-5xl font-extrabold text-black uppercase tracking-tighter brand-font italic">{{ __('messages.new_arrivals') }}</h2>
                <a href="{{ route('products.new_arrivals') }}" class="text-lg font-bold uppercase tracking-widest text-black hover:text-red-600 hover:underline underline-offset-4 border-2 border-transparent hover:border-black px-4 py-2 transition">{{ __('messages.view_all') }} &rarr;</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @foreach($newArrivals as $product)
                <div class="group relative border-2 border-black hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
                    <div class="aspect-w-1 aspect-h-1 w-full bg-gray-100 overflow-hidden relative">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover grayscale group-hover:grayscale-0 transition duration-500 {{ $product->stock <= 0 ? 'opacity-50' : '' }}">
                        <!-- New Badge -->
                        <div class="absolute top-4 right-4 bg-black text-white text-sm font-bold px-4 py-2 uppercase tracking-widest transform -rotate-3 border-2 border-white shadow-[4px_4px_0_0_rgba(0,0,0,0.5)]">
                            {{ __('messages.new_badge') }}
                        </div>
                        @if($product->stock <= 0)
                            <!-- Sold Out Badge -->
                            <div class="absolute top-4 left-4 bg-gray-900 text-white text-sm font-bold px-4 py-2 uppercase tracking-widest border-2 border-white shadow-[4px_4px_0_0_rgba(0,0,0,0.5)] z-10">
                                SOLD
                            </div>
                        @endif
                    </div>
                    <div class="p-6 bg-white border-t-2 border-black">
                        <h3 class="text-xl font-bold text-black uppercase tracking-wide brand-font truncate mb-2">
                            <a href="{{ route('products.show', $product->id) }}">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                {{ $product->name }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-500 uppercase tracking-widest font-mono mb-4">{{ $product->category->name }}</p>
                        <div class="flex justify-between items-end">
                            <span class="text-2xl font-bold text-black font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <h2 class="text-5xl font-extrabold text-black uppercase tracking-tighter mb-16 text-center brand-font italic relative inline-block left-1/2 transform -translate-x-1/2 border-b-4 border-red-600 pb-2">
            {{ __('messages.find_your_style') }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <a href="{{ route('products.category', 'men') }}" class="group relative block h-[500px] border-2 border-black overflow-hidden hover:shadow-[12px_12px_0_0_#000] transition-all duration-300">
                <img src="{{ asset('product_images/men.jfif') }}" alt="Men" class="absolute inset-0 w-full h-full object-cover grayscale transition-all duration-700 group-hover:scale-110 group-hover:grayscale-0">
                <div class="absolute inset-0 bg-black opacity-30 group-hover:opacity-10 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 w-full bg-white border-t-2 border-black p-6 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                    <span class="text-4xl font-bold uppercase tracking-tighter brand-font text-black group-hover:text-red-600 transition-colors">{{ __('messages.men') }}</span>
                    <span class="block text-sm font-mono text-gray-500 mt-1 uppercase tracking-widest">{{ __('messages.shop_collection') }} &rarr;</span>
                </div>
            </a>
            
            <a href="{{ route('products.category', 'women') }}" class="group relative block h-[500px] border-2 border-black overflow-hidden hover:shadow-[12px_12px_0_0_#000] transition-all duration-300">
                <img src="{{ asset('product_images/women.jfif') }}" alt="Women" class="absolute inset-0 w-full h-full object-cover grayscale transition-all duration-700 group-hover:scale-110 group-hover:grayscale-0">
                <div class="absolute inset-0 bg-black opacity-30 group-hover:opacity-10 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 w-full bg-white border-t-2 border-black p-6 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                    <span class="text-4xl font-bold uppercase tracking-tighter brand-font text-black group-hover:text-red-600 transition-colors">{{ __('messages.women') }}</span>
                    <span class="block text-sm font-mono text-gray-500 mt-1 uppercase tracking-widest">{{ __('messages.shop_collection') }} &rarr;</span>
                </div>
            </a>
            
            <a href="{{ route('products.category', 'accessories') }}" class="group relative block h-[500px] border-2 border-black overflow-hidden hover:shadow-[12px_12px_0_0_#000] transition-all duration-300">
                <img src="{{ asset('product_images/skateboard.jfif') }}" alt="Accessories" class="absolute inset-0 w-full h-full object-cover grayscale transition-all duration-700 group-hover:scale-110 group-hover:grayscale-0">
                <div class="absolute inset-0 bg-black opacity-30 group-hover:opacity-10 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 w-full bg-white border-t-2 border-black p-6 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                    <span class="text-4xl font-bold uppercase tracking-tighter brand-font text-black group-hover:text-red-600 transition-colors">{{ __('messages.accessories') }}</span>
                    <span class="block text-sm font-mono text-gray-500 mt-1 uppercase tracking-widest">{{ __('messages.shop_collection') }} &rarr;</span>
                </div>
            </a>
        </div>
    </div>
@endsection
