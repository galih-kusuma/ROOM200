@extends('layouts.app')

@section('title', 'New Arrivals - ROOM200')

@section('content')
<div class="bg-white">
    <!-- Header -->
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 text-center border-b-4 border-black">
        <h1 class="text-6xl font-extrabold tracking-tighter text-black uppercase brand-font italic">
            FRESH DROPS
        </h1>
        <p class="mt-4 text-xl text-gray-500 font-mono tracking-widest">
            THE LATEST COLLECTIONS. JUST LANDED.
        </p>
    </div>

    <!-- Product Grid -->
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-y-12 gap-x-8">
            @foreach($products as $product)
            <div class="group relative border-2 border-black hover:shadow-[10px_10px_0_0_#000] transition-all duration-300">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover group-hover:opacity-75 grayscale group-hover:grayscale-0 transition duration-500">
                    <!-- New Badge -->
                    <div class="absolute top-2 left-2 bg-black text-white text-xs font-bold px-3 py-1 uppercase tracking-widest border border-white">
                        NEW
                    </div>
                    <!-- Sale Badge -->
                    @if($product->sale_price && $product->sale_price < $product->price)
                        <div class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 uppercase tracking-widest border-2 border-black shadow-[2px_2px_0_0_#000] rotate-3">
                             SALE {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                        </div>
                    @endif
                </div>
                <div class="p-6 border-t-2 border-black bg-white">
                    <h3 class="text-lg font-bold text-black uppercase tracking-wide brand-font truncate">
                        <a href="{{ route('products.show', $product->id) }}">
                            <span aria-hidden="true" class="absolute inset-0"></span>
                            {{ $product->name }}
                        </a>
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 font-mono uppercase">{{ $product->category->name }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        @if($product->sale_price)
                            <div>
                                <span class="text-xs text-gray-400 line-through mr-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="text-lg font-bold text-red-600 font-mono">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <span class="text-lg font-bold text-black font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @endif
                        <span class="text-black font-bold text-xl">&rarr;</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        @if(count($products) == 0)
            <div class="text-center py-20 font-mono text-gray-500">
                No new drops yet. Check back soon.
            </div>
        @endif
    </div>
</div>
@endsection
