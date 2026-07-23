<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ROOM200</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Roboto+Mono:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Roboto Mono', monospace; }
        h1, h2, h3, h4, h5, h6, .brand-font { font-family: 'Anton', sans-serif; letter-spacing: 0.05em; text-transform: uppercase; }
        .sharp-edge { border-radius: 0 !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #000; }
        ::-webkit-scrollbar-thumb:hover { background: #333; }
    </style>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <div class="w-64 bg-black flex-shrink-0 flex flex-col border-r-4 border-gray-800">
        <div class="h-20 flex items-center justify-center border-b-2 border-gray-800 bg-black">
            <span class="text-white text-3xl tracking-tighter brand-font italic">ROOM200<span class="text-red-600">.</span></span>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <p class="px-2 text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Management</p>
            
            <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 text-sm font-bold uppercase tracking-widest transition-all duration-200 border-2 {{ request()->routeIs('admin.dashboard') ? 'bg-white text-black border-white shadow-[4px_4px_0_0_#444]' : 'text-gray-400 border-transparent hover:border-gray-600 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}" class="group flex items-center px-4 py-3 text-sm font-bold uppercase tracking-widest transition-all duration-200 border-2 {{ request()->routeIs('admin.products.*') ? 'bg-white text-black border-white shadow-[4px_4px_0_0_#444]' : 'text-gray-400 border-transparent hover:border-gray-600 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Products
            </a>

            <a href="{{ route('admin.categories.index') }}" class="group flex items-center px-4 py-3 text-sm font-bold uppercase tracking-widest transition-all duration-200 border-2 {{ request()->routeIs('admin.categories.*') ? 'bg-white text-black border-white shadow-[4px_4px_0_0_#444]' : 'text-gray-400 border-transparent hover:border-gray-600 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Categories
            </a>

            <a href="{{ route('admin.orders.index') }}" class="group flex items-center px-4 py-3 text-sm font-bold uppercase tracking-widest transition-all duration-200 border-2 {{ request()->routeIs('admin.orders.*') ? 'bg-white text-black border-white shadow-[4px_4px_0_0_#444]' : 'text-gray-400 border-transparent hover:border-gray-600 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                Orders
            </a>

            <a href="{{ route('admin.users.index') }}" class="group flex items-center px-4 py-3 text-sm font-bold uppercase tracking-widest transition-all duration-200 border-2 {{ request()->routeIs('admin.users.*') ? 'bg-white text-black border-white shadow-[4px_4px_0_0_#444]' : 'text-gray-400 border-transparent hover:border-gray-600 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Users
            </a>
        </nav>
        
        <div class="border-t-2 border-gray-800 p-4 bg-black">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center w-full px-4 py-3 text-sm font-bold uppercase tracking-widest text-red-500 hover:bg-red-600 hover:text-white transition-all border-2 border-transparent hover:border-red-600">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Sign Out
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden bg-gray-50 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
        <!-- Top Header -->
        <header class="h-20 bg-white border-b-4 border-black flex items-center justify-between px-8">
            <div class="flex items-center">
                <h1 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font italic">
                    @yield('title', 'Dashboard')
                </h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="text-right hidden md:block">
                    <p class="text-xs text-gray-400 font-mono uppercase tracking-widest">Admin Access</p>
                    <p class="text-sm font-bold text-black uppercase tracking-wide">{{ Auth::user()->name }}</p>
                </div>
                <div class="h-10 w-10 border-2 border-black bg-black text-white flex items-center justify-center font-bold text-lg brand-font">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Content Body -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-8">
            @if(session('success'))
                <div class="mb-8 bg-black text-white px-6 py-4 border-l-8 border-green-500 shadow-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-mono text-sm uppercase tracking-widest font-bold">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
