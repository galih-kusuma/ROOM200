@extends('layouts.app')

@section('title', $product->name . ' - ROOM200')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-12 lg:items-start">
            
            <!-- Left: Image Gallery -->
            <div class="flex flex-col gap-4">
                <div class="w-full aspect-w-4 aspect-h-5 bg-gray-100 border-2 border-black overflow-hidden relative group">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover grayscale group-hover:grayscale-0 transition duration-500">
                    @if($product->sale_price)
                        <div class="absolute top-4 left-4 bg-red-600 text-white text-sm font-bold px-4 py-2 uppercase tracking-widest border-2 border-black shadow-[4px_4px_0_0_#000]">
                            SALE {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                        </div>
                    @endif
                </div>
                
                <!-- Thumbnails (Visual Only for now) -->
                <div class="grid grid-cols-4 gap-4">
                    <div class="aspect-w-1 aspect-h-1 border-2 border-black overflow-hidden cursor-pointer hover:opacity-75">
                         <img src="{{ $product->image_url }}" class="w-full h-full object-cover grayscale">
                    </div>
                    <div class="aspect-w-1 aspect-h-1 border-2 border-black overflow-hidden cursor-pointer hover:opacity-75">
                         <img src="{{ $product->image_url }}" class="w-full h-full object-cover grayscale opacity-50"> <!-- Simulated different angle -->
                    </div>
                    <div class="aspect-w-1 aspect-h-1 border-2 border-black overflow-hidden cursor-pointer hover:opacity-75">
                         <img src="{{ $product->image_url }}" class="w-full h-full object-cover grayscale opacity-50">
                    </div>
                </div>
            </div>

            <!-- Right: Product Info -->
            <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0 font-mono">
                <!-- Title -->
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tighter text-black uppercase brand-font italic mb-2">
                    {{ $product->name }}
                </h1>
                
                @if($product->category && strtolower($product->category->name) === 'unisex')
                    <div class="mb-4">
                        <span class="inline-block bg-black text-white text-xs font-bold px-3 py-1 uppercase tracking-widest border border-black shadow-[2px_2px_0_0_#aaa]">
                            UNISEX / FOR EVERYONE
                        </span>
                    </div>
                @endif
                
                <!-- Price -->
                <div class="mb-8">
                    @if($product->sale_price)
                        <span class="text-3xl font-bold text-red-600 brand-font">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                        <span class="text-xl text-gray-400 line-through ml-3">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @else
                        <span class="text-3xl font-bold text-black brand-font">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                </div>

                <!-- Form -->
                <form action="{{ route('cart.add', $product->id) }}" method="GET"> 
                    <!-- Note: Using GET for cart.add as currently implemented, ideally should be POST -->
                    
                    <!-- Colour -->
                    <div class="mb-8">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-black mb-3">Colour</h3>
                        <div class="inline-block p-1 border-2 border-black cursor-pointer hover:bg-gray-100">
                            <img src="{{ $product->image_url }}" class="w-16 h-16 object-cover grayscale">
                        </div>
                    </div>

                    <!-- Size -->
                    <div class="mb-8">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-black mb-3">Size</h3>
                        <div class="grid grid-cols-5 gap-3 max-w-md">
                            @if($product->category && strtolower($product->category->name) === 'accessories')
                                @if($product->stock > 0)
                                    <label class="cursor-pointer col-span-2">
                                        <input type="radio" name="size" value="All Size" class="peer sr-only" checked required>
                                        <div class="w-full h-12 flex items-center justify-center border-2 border-black bg-black text-white font-bold transition-all shadow-none translate-x-[1px] translate-y-[1px]">
                                            ALL SIZE
                                        </div>
                                    </label>
                                @else
                                    <label class="cursor-not-allowed opacity-50 relative col-span-2">
                                        <input type="radio" name="size" value="All Size" class="peer sr-only" disabled>
                                        <div class="w-full h-12 flex items-center justify-center border-2 border-gray-300 text-gray-300 font-bold bg-gray-50">
                                            ALL SIZE
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                 <div class="w-full h-[1px] bg-gray-400 rotate-45 transform scale-x-125"></div>
                                            </div>
                                        </div>
                                    </label>
                                @endif
                            @else
                                @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                    @php
                                        $sizeStock = $product->sizes->where('size', $size)->first()->stock ?? 0;
                                        $isAvailable = $product->stock > 0 && $sizeStock > 0;
                                    @endphp
                                    @if($isAvailable)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="size" value="{{ $size }}" class="peer sr-only" required>
                                            <div class="w-full h-12 flex items-center justify-center border-2 border-black text-black font-bold hover:bg-black hover:text-white peer-checked:bg-black peer-checked:text-white transition-all shadow-[2px_2px_0_0_#000] peer-checked:shadow-none peer-checked:translate-x-[1px] peer-checked:translate-y-[1px]">
                                                {{ $size }}
                                            </div>
                                        </label>
                                    @else
                                        <label class="cursor-not-allowed opacity-50 relative">
                                            <input type="radio" name="size" value="{{ $size }}" class="peer sr-only" disabled>
                                            <div class="w-full h-12 flex items-center justify-center border-2 border-gray-300 text-gray-300 font-bold bg-gray-50">
                                                {{ $size }}
                                                <div class="absolute inset-0 flex items-center justify-center">
                                                     <div class="w-full h-[1px] bg-gray-400 rotate-45 transform scale-x-125"></div>
                                                </div>
                                            </div>
                                        </label>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <!-- Add to Cart Button -->
                    <button type="submit" id="addToCartBtn" disabled class="w-full max-w-md bg-transparent border-2 border-red-600 text-red-600 font-bold text-xl uppercase tracking-widest py-4 hover:bg-red-600 hover:text-white transition-colors duration-300 shadow-[4px_4px_0_0_#da0000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400 disabled:border-gray-300 disabled:shadow-none disabled:transform-none">
                        {{ $product->stock > 0 ? 'Select Size' : 'SOLD OUT' }}
                    </button>
                    
                    <p class="mt-4 text-xs text-gray-500 uppercase tracking-widest">
                        {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                    </p>
                </form>

                <!-- Description & Details -->
                <div class="mt-12 space-y-4 text-sm uppercase tracking-wide leading-relaxed border-t-2 border-black pt-8">
                    <ul class="list-disc list-inside space-y-2 text-gray-800 font-bold">
                        <li>{{ $product->description ?? 'Premium quality construction.' }}</li>
                        @if($product->category && strtolower($product->category->name) === 'unisex')
                            <li>Unisex fit - Suitable for everyone.</li>
                        @endif
                        <li>Premium material build.</li>
                        <li>True to size fit.</li>
                        <li>Signature ROOM200 branding.</li>
                    </ul>
                </div>

                <!-- Footer Links -->
                <div class="mt-8 flex flex-col space-y-2">
                    <a href="{{ route('size_guide') }}" target="_blank" class="text-sm font-bold uppercase underline hover:text-red-600">Size Guide</a>
                    <a href="{{ route('shipping') }}" class="text-sm font-bold uppercase underline hover:text-red-600">Shipping Policy</a>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sizeInputs = document.querySelectorAll('input[name="size"]');
        const addToCartBtn = document.getElementById('addToCartBtn');

        function updateAddToCartButton() {
            const checkedInput = document.querySelector('input[name="size"]:checked');
            if (checkedInput) {
                addToCartBtn.disabled = false;
                addToCartBtn.textContent = 'Add To Cart';
            }
        }

        // Check on load (for pre-checked inputs like All Size)
        updateAddToCartButton();

        sizeInputs.forEach(input => {
            input.addEventListener('change', function() {
                updateAddToCartButton();
            });
        });
    });
</script>
@endsection
