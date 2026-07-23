@extends('layouts.app')

@section('title', $title ?? (isset($category) ? (app()->getLocale() == 'id' ? ($category->slug == 'men' ? 'Pria' : ($category->slug == 'women' ? 'Wanita' : ($category->slug == 'accessories' ? 'Aksesoris' : $category->name))) : $category->name) . ' - ROOM200' : __('messages.home_title')))

@section('content')
<div class="bg-white">
    <!-- Header -->
    <div class="border-b-4 border-black text-center py-12 bg-gray-50">
        <h2 class="text-6xl font-extrabold tracking-tighter text-black uppercase brand-font italic">
            {{ $title ?? (isset($category) ? (app()->getLocale() == 'id' ? ($category->slug == 'men' ? __('messages.men') : ($category->slug == 'women' ? __('messages.women') : ($category->slug == 'accessories' ? __('messages.accessories') : $category->name))) : $category->name) : __('messages.all_collections')) }}
        </h2>
        <p class="mt-2 text-gray-500 font-mono text-sm tracking-widest uppercase">
            {{ $products->total() }} {{ __('messages.results_found') }}
        </p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-x-12">
            <!-- Sidebar -->
            <div class="hidden lg:block col-span-1 border-r-2 border-black pr-8">
               <div class="sticky top-24">
                   <div class="mb-12">
                       <h3 class="text-xl font-bold uppercase brand-font mb-6 border-b-2 border-black pb-2">{{ __('messages.collections') }}</h3>
                       <ul class="space-y-4 font-mono text-sm">
                           <li>
                               <a href="{{ route('products.new_arrivals') }}" class="block transition-transform duration-300 uppercase tracking-widest font-bold {{ request()->routeIs('products.new_arrivals') ? 'text-black border-l-4 border-black pl-2' : 'text-gray-500 hover:text-black hover:translate-x-2' }}">
                                   {{ __('messages.new') }}
                               </a>
                           </li>
                           <li><a href="#" class="block text-gray-500 hover:text-black hover:translate-x-2 transition-transform duration-300 uppercase tracking-widest font-bold text-red-600">{{ __('messages.combos') }}</a></li>
                       </ul>
                   </div>

                   <div>
                       <h3 class="text-xl font-bold uppercase brand-font mb-6 border-b-2 border-black pb-2">{{ __('messages.categories') }}</h3>
                       <ul class="space-y-4 font-mono text-sm">
                           @if(isset($category))
                               <li>
                                   <a href="{{ route('products.category', $category->slug) }}" class="block transition-transform duration-300 uppercase tracking-widest font-bold {{ !request('type') ? 'text-black border-l-4 border-black pl-2' : 'text-gray-500 hover:text-black hover:translate-x-2' }}">
                                       {{ __('messages.all_products') }}
                                   </a>
                               </li>
                               @php
                                   $clothingFilters = [
                                       'T-Shirt' => 't_shirts', 
                                       'Top' => 'tops_jerseys', 
                                       'Sweatshirt' => 'sweatshirts', 
                                       'Jacket' => 'jackets', 
                                       'Knit' => 'knitwear', 
                                       'Pant' => 'bottoms', 
                                       'Short' => 'shorts', 
                                       'Denim' => 'denim'
                                    ];
                                   
                                   $accessoryFilters = [
                                       'Hat' => 'hats', 
                                       'Bag' => 'bags', 
                                       'Accessory' => 'accessories_list'
                                    ];
                                   
                                   // Determine which filters to show
                                   if ($category->slug == 'accessories') {
                                       $filters = $accessoryFilters;
                                   } else {
                                       // For Men/Women/Unisex, show ONLY Clothing
                                       $filters = $clothingFilters;
                                   }
                               @endphp

                               @foreach($filters as $typeKey => $langKey)
                                   <li>
                                       <a href="{{ route('products.category', ['slug' => $category->slug, 'type' => $typeKey]) }}" class="block transition-transform duration-300 uppercase tracking-widest font-bold {{ request('type') == $typeKey ? 'text-black border-l-4 border-black pl-2' : 'text-gray-500 hover:text-black hover:translate-x-2' }}">
                                           {{ __('messages.'.$langKey) }}
                                       </a>
                                   </li>
                               @endforeach
                           @elseif(request()->has('q'))
                                <!-- Search Mode Sidebar -->
                                <li>
                                    <h4 class="font-bold text-black mb-2">{{ __('messages.categories') }}</h4>
                                    <ul class="space-y-2 pl-2 border-l-2 border-gray-200">
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['category' => null])) }}" class="{{ !request('category') ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">All</a></li>
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['category' => 'men'])) }}" class="{{ request('category') == 'men' ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">{{ __('messages.men') }}</a></li>
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['category' => 'women'])) }}" class="{{ request('category') == 'women' ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">{{ __('messages.women') }}</a></li>
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['category' => 'accessories'])) }}" class="{{ request('category') == 'accessories' ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">{{ __('messages.accessories') }}</a></li>
                                    </ul>
                                </li>
                                <li class="pt-4">
                                    <h4 class="font-bold text-black mb-2">Types</h4>
                                    <ul class="space-y-2 pl-2 border-l-2 border-gray-200">
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['type' => null])) }}" class="{{ !request('type') ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">All</a></li>
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['type' => 'T-Shirt'])) }}" class="{{ request('type') == 'T-Shirt' ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">{{ __('messages.t_shirts') }}</a></li>
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['type' => 'Sweatshirt'])) }}" class="{{ request('type') == 'Sweatshirt' ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">{{ __('messages.sweatshirts') }}</a></li>
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['type' => 'Jacket'])) }}" class="{{ request('type') == 'Jacket' ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">{{ __('messages.jackets') }}</a></li>
                                        <li><a href="{{ route('products.search', array_merge(request()->query(), ['type' => 'Pant'])) }}" class="{{ request('type') == 'Pant' ? 'text-black font-bold' : 'text-gray-500' }} hover:text-black text-xs uppercase tracking-widest">{{ __('messages.bottoms') }}</a></li>
                                    </ul>
                                </li>
                           @else
                                <!-- Default Main Categories -->
                               <li><a href="{{ route('products.category', 'men') }}" class="block text-gray-500 hover:text-black hover:translate-x-2 transition-transform duration-300 uppercase tracking-widest font-bold">{{ __('messages.men') }}</a></li>
                               <li><a href="{{ route('products.category', 'women') }}" class="block text-gray-500 hover:text-black hover:translate-x-2 transition-transform duration-300 uppercase tracking-widest font-bold">{{ __('messages.women') }}</a></li>
                               <li><a href="{{ route('products.category', 'accessories') }}" class="block text-gray-500 hover:text-black hover:translate-x-2 transition-transform duration-300 uppercase tracking-widest font-bold">{{ __('messages.accessories') }}</a></li>
                           @endif
                       </ul>
                   </div>
               </div>
            </div>

            <!-- Product Grid -->
            <div class="col-span-1 lg:col-span-3">
                <!-- Sorting Bar -->
                <div class="flex justify-between items-center mb-8 border-b-2 border-black pb-4">
                    <span class="font-mono text-sm text-gray-500 uppercase">{{ __('messages.showing') }} {{ $products->count() }} {{ __('messages.of') }} {{ $products->total() }} {{ __('messages.products') }}</span>
                    
                    <form id="sortForm" method="GET" action="{{ url()->current() }}" class="flex items-center">
                        @foreach(request()->except('sort', 'page') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        
                        <select name="sort" onchange="document.getElementById('sortForm').submit()" class="border-2 border-black bg-white text-sm font-bold uppercase tracking-widest focus:ring-0 focus:outline-none py-2 px-4 shadow-[4px_4px_0_0_#000]">
                            <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>{{ __('messages.sort_by_featured') }}</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>{{ __('messages.sort_newest') }}</option>
                            <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>{{ __('messages.sort_low_high') }}</option>
                            <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>{{ __('messages.sort_high_low') }}</option>
                        </select>
                    </form>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-12 gap-x-8">
                    @forelse($products as $product)
                        <div class="group relative border-2 border-black hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
                            <div class="aspect-w-1 aspect-h-1 w-full bg-gray-100 overflow-hidden relative">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover grayscale group-hover:grayscale-0 transition duration-500 {{ $product->stock <= 0 ? 'opacity-50' : '' }}">
                                @if($product->stock <= 0)
                                    <div class="absolute top-2 left-2 bg-gray-900 text-white text-xs font-bold px-3 py-1 uppercase tracking-widest border border-white shadow-[2px_2px_0_0_rgba(0,0,0,0.5)] z-10">
                                        SOLD
                                    </div>
                                @endif
                                <!-- Sale Badge -->
                                @if($product->sale_price && $product->sale_price < $product->price && $product->price > 0)
                                    <div class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 uppercase tracking-widest border-2 border-black shadow-[2px_2px_0_0_#000] rotate-3">
                                        SALE {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                                    </div>
                                @endif
                                @if($product->category && strtolower($product->category->name) === 'unisex')
                                    <div class="absolute bottom-2 left-2 bg-white text-black text-xs font-bold px-3 py-1 uppercase tracking-widest border border-black shadow-[2px_2px_0_0_#000] z-10">
                                        UNISEX
                                    </div>
                                @endif

                            </div>
                            <div class="p-6 border-t-2 border-black bg-white">
                                <h3 class="text-lg font-bold text-black uppercase tracking-wide brand-font truncate mb-2">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 font-mono uppercase tracking-widest mb-4">{{ $product->category->name ?? 'Category' }}</p>
                                <div class="flex justify-between items-end">
                                    @if($product->sale_price)
                                        <div class="flex flex-col">
                                            <span class="text-xs text-gray-400 line-through decoration-red-600 font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            <span class="text-xl font-bold text-red-600 font-mono">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                        </div>
                                    @else
                                        <span class="text-xl font-bold text-black font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @endif
                                    
                                    <button class="text-black hover:text-red-600 transition font-bold text-xl">+</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20 border-2 border-dashed border-gray-300">
                             <p class="text-gray-500 font-mono text-lg uppercase">{{ __('messages.no_products_found') }}</p>
                             <a href="{{ route('home') }}" class="mt-4 inline-block text-black underline font-bold uppercase tracking-widest">{{ __('messages.return_home') }}</a>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
