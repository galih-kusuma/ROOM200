<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ROOM200')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Roboto+Mono:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Roboto Mono', monospace; }
        h1, h2, h3, h4, h5, h6, .brand-font { font-family: 'Anton', sans-serif; letter-spacing: 0.05em; text-transform: uppercase; }
        .sharp-edge { border-radius: 0 !important; }
    </style>
</head>
<body class="bg-white text-black flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b-2 border-black sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-4xl text-black tracking-tighter brand-font">
                        ROOM200<span class="text-red-600">.</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8 items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center px-3 py-1 border-b-2 text-sm font-bold uppercase tracking-widest transition-colors duration-300 {{ request()->routeIs('home') ? 'border-black bg-black text-white' : 'border-transparent text-black hover:bg-black hover:text-white' }}">
                        {{ __('messages.home') }}
                    </a>
                    <a href="{{ route('products.category', 'men') }}" class="inline-flex items-center px-3 py-1 border-b-2 text-sm font-bold uppercase tracking-widest transition-colors duration-300 {{ (request()->routeIs('products.category') && request()->route('slug') == 'men') ? 'border-black bg-black text-white' : 'border-transparent text-gray-500 hover:text-black hover:bg-gray-100' }}">
                        {{ __('messages.men') }}
                    </a>
                    <a href="{{ route('products.category', 'women') }}" class="inline-flex items-center px-3 py-1 border-b-2 text-sm font-bold uppercase tracking-widest transition-colors duration-300 {{ (request()->routeIs('products.category') && request()->route('slug') == 'women') ? 'border-black bg-black text-white' : 'border-transparent text-gray-500 hover:text-black hover:bg-gray-100' }}">
                        {{ __('messages.women') }}
                    </a>
                    <a href="{{ route('products.category', 'accessories') }}" class="inline-flex items-center px-3 py-1 border-b-2 text-sm font-bold uppercase tracking-widest transition-colors duration-300 {{ (request()->routeIs('products.category') && request()->route('slug') == 'accessories') ? 'border-black bg-black text-white' : 'border-transparent text-gray-500 hover:text-black hover:bg-gray-100' }}">
                        {{ __('messages.accessories') }}
                    </a>
                    <a href="{{ route('products.sale') }}" class="text-red-600 hover:text-white hover:bg-red-600 inline-flex items-center px-3 py-1 border-2 border-red-600 {{ request()->routeIs('products.sale') ? 'bg-red-600 text-white' : '' }} text-sm font-bold uppercase tracking-widest transition-colors duration-300 transform -skew-x-6">
                        SALE
                    </a>
                </div>

                <!-- Right Actions -->
                <div class="hidden sm:ml-6 sm:flex sm:items-center space-x-6">
                    <!-- Search Bar -->
                    <form action="{{ route('products.search') }}" method="GET" class="relative group">
                        <div class="flex items-center">
                            <input type="text" name="q" placeholder="{{ __('messages.search_placeholder') }}" class="w-0 transition-all duration-300 ease-in-out group-hover:w-48 group-focus-within:w-48 border-b-2 border-transparent focus:border-black focus:outline-none bg-transparent text-sm font-mono placeholder-gray-400 pl-8" autocomplete="off" value="{{ request('q') }}">
                            <button type="submit" class="absolute left-0 text-gray-500 hover:text-black">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                    </form>

                     <!-- Language Switcher -->
                    <div class="flex items-center space-x-2 text-sm font-bold font-mono">
                        <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-black border-b-2 border-black' : 'text-gray-400 hover:text-black' }}">EN</a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() == 'id' ? 'text-black border-b-2 border-black' : 'text-gray-400 hover:text-black' }}">ID</a>
                    </div>

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="text-black hover:text-gray-600 relative">
                        <span class="sr-only">View cart</span>
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @php
                            $cartCount = 0;
                            if(session('cart')) {
                                foreach(session('cart') as $id => $details) {
                                    $cartCount += $details['quantity'];
                                }
                            }
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-black text-white text-xs font-bold w-5 h-5 flex items-center justify-center border border-white">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <!-- User Dropdown (Hover) -->
                        <div class="relative group">
                            <button type="button" class="flex text-sm border-2 border-black focus:outline-none transition hover:bg-black hover:text-white" id="user-menu-button">
                                <span class="sr-only">Open user menu</span>
                                <span class="h-8 w-8 flex items-center justify-center font-bold text-lg brand-font">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                            </button>
                            
                            <!-- Dropdown Menu -->
                             <div class="origin-top-right absolute right-0 mt-0 w-48 border-2 border-black bg-white ring-0 hidden group-hover:block z-50">
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-black hover:bg-black hover:text-white uppercase font-bold tracking-wider">{{ __('messages.admin_dashboard') }}</a>
                                @endif
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-black hover:bg-black hover:text-white uppercase font-bold tracking-wider">Edit Profile</a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-black hover:bg-black hover:text-white uppercase font-bold tracking-wider">{{ __('messages.my_orders') }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-black hover:bg-red-600 hover:text-white uppercase font-bold tracking-wider border-t border-black">{{ __('messages.logout') }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('login') }}" class="text-sm font-bold uppercase tracking-widest text-black hover:text-gray-600 border-b-2 border-transparent hover:border-black transition-all">{{ __('messages.login') }}</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 border-2 border-black text-sm font-bold uppercase tracking-widest text-black hover:bg-black hover:text-white transition-all">{{ __('messages.register') }}</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-black text-white border-t-4 border-gray-800">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="col-span-1 md:col-span-2">
                    <span class="text-5xl font-bold tracking-tighter brand-font">ROOM200<span class="text-red-500">.</span></span>
                    <p class="mt-6 text-gray-400 text-sm max-w-sm">
                        PREMIUM STREETWEAR. NO COMPROMISE.
                        <br>EST. 2025
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white tracking-widest uppercase mb-6 border-b border-gray-700 pb-2 inline-block">Shop</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white hover:underline uppercase tracking-wider">Men</a></li>
                        <li><a href="{{ route('products.category', 'women') }}" class="text-sm text-gray-400 hover:text-white hover:underline uppercase tracking-wider">Women</a></li>
                        <li><a href="{{ route('products.new_arrivals') }}" class="text-sm text-gray-400 hover:text-white hover:underline uppercase tracking-wider">New Arrivals</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white tracking-widest uppercase mb-6 border-b border-gray-700 pb-2 inline-block">Support</h3>
                    <ul class="space-y-3">
                        <li><a href="https://wa.me/6285759071245" target="_blank" class="text-sm text-gray-400 hover:text-white hover:underline uppercase tracking-wider">Contact Us</a></li>
                        <li><a href="{{ route('faqs') }}" class="text-sm text-gray-400 hover:text-white hover:underline uppercase tracking-wider">FAQs</a></li>
                        <li><a href="{{ route('shipping') }}" class="text-sm text-gray-400 hover:text-white hover:underline uppercase tracking-wider">Shipping & Returns</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 border-t border-gray-800 pt-8 flex justify-between items-center text-xs text-gray-500 uppercase tracking-widest">
                <span>&copy; {{ date('Y') }} ROOM200. All rights reserved.</span>
                <span>Designed for the streets.</span>
            </div>
        </div>
    </footer>

</body>
</html>
